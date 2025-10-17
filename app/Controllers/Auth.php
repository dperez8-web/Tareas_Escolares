<?php

namespace App\Controllers;

use App\Models\UsuarioModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    protected $session;
    protected $usuarioModel;

    public function __construct()
    {
        $this->session = \Config\Services::session();
        $this->usuarioModel = new UsuarioModel();
        helper(['form', 'url']);
    }

    /**
     * Muestra el formulario de login
     */
    public function login()
    {
        // Si ya está logueado, redirigir según el rol
        if ($this->session->has('usuario_id')) {
            return $this->redirectByRole();
        }

        $data = [
            'title' => 'Iniciar Sesión - Sistema de Tareas',
            'validation' => \Config\Services::validation()
        ];

        return view('auth/login', $data);
    }

    /**
     * Procesa el login
     */
    public function authenticate()
    {
        // Validar datos del formulario
        $rules = [
            'usuario' => [
                'rules' => 'required|min_length[3]',
                'errors' => [
                    'required' => 'El usuario es obligatorio',
                    'min_length' => 'El usuario debe tener al menos 3 caracteres'
                ]
            ],
            'password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'La contraseña es obligatoria',
                    'min_length' => 'La contraseña debe tener al menos 6 caracteres'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Obtener datos del formulario
        $usuario = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');
        $recordar = $this->request->getPost('recordar');

        // Buscar usuario
        $user = $this->usuarioModel->where('usuario', $usuario)->first();

        if (!$user) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Usuario o contraseña incorrectos');
        }

        // Verificar contraseña
        if (!password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Usuario o contraseña incorrectos');
        }

        // Verificar que el usuario esté activo
        if ($user['estado'] != 'activo') {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tu cuenta está inactiva. Contacta al administrador');
        }

        // Crear sesión
        $sessionData = [
            'usuario_id' => $user['id'],
            'nombre_completo' => $user['nombre_completo'],
            'usuario' => $user['usuario'],
            'rol' => $user['rol'],
            'grado_id' => $user['grado_id'],
            'seccion' => $user['seccion'],
            'foto_perfil' => $user['foto_perfil'],
            'isLoggedIn' => true,
            'idioma' => $this->session->get('idioma') ?? 'es' // Mantener idioma
        ];

        $this->session->set($sessionData);

        // Remember me (opcional - cookie por 30 días)
        if ($recordar) {
            set_cookie('remember_user', $user['usuario'], 2592000); // 30 días
        }

        // Actualizar último acceso
        $this->usuarioModel->update($user['id'], [
            'ultimo_acceso' => date('Y-m-d H:i:s')
        ]);

        // Mensaje de bienvenida
        $this->session->setFlashdata('success', '¡Bienvenido/a ' . $user['nombre_completo'] . '!');

        // Redirigir según el rol
        return $this->redirectByRole();
    }

    /**
     * Cierra la sesión
     */
    public function logout()
    {
        $idioma = $this->session->get('idioma') ?? 'es'; // Guardar idioma
        $this->session->destroy();
        
        // Restaurar idioma después del logout
        $this->session->set('idioma', $idioma);
        
        // Eliminar cookie de remember me
        // Eliminar cookie de remember me
        setcookie('remember_user', '', time() - 3600, '/');
        
        return redirect()->to('/auth/login')->with('success', 'Sesión cerrada correctamente');
    }

    /**
     * Redirige según el rol del usuario
     */
    private function redirectByRole()
    {
        $rol = $this->session->get('rol');

        switch ($rol) {
            case 'maestro':
                return redirect()->to('/maestro/dashboard');
            case 'estudiante':
                return redirect()->to('/estudiante/dashboard');
            case 'director':
                return redirect()->to('/director/dashboard');
            default:
                return redirect()->to('/');
        }
    }

    /**
     * Mostrar formulario de registro
     */
    public function register()
    {
        $data = [
            'title' => 'Registro de Usuario',
            'validation' => \Config\Services::validation()
        ];

        return view('auth/register', $data);
    }

    /**
     * Procesar registro de nuevo usuario
     */
    public function processRegister()
    {
        // Validación
        $rules = [
            'nombre_completo' => 'required|min_length[3]|max_length[150]',
            'correo' => 'required|valid_email|is_unique[usuarios.correo]',
            'usuario' => 'required|min_length[3]|max_length[50]|is_unique[usuarios.usuario]',
            'password' => 'required|min_length[6]',
            'password_confirm' => 'required|matches[password]'
        ];

        $messages = [
            'nombre_completo' => [
                'required' => 'El nombre completo es obligatorio',
                'min_length' => 'El nombre debe tener al menos 3 caracteres'
            ],
            'correo' => [
                'required' => 'El correo es obligatorio',
                'valid_email' => 'Debe ser un correo válido',
                'is_unique' => 'Este correo ya está registrado'
            ],
            'usuario' => [
                'required' => 'El usuario es obligatorio',
                'min_length' => 'El usuario debe tener al menos 3 caracteres',
                'is_unique' => 'Este usuario ya está registrado'
            ],
            'password' => [
                'required' => 'La contraseña es obligatoria',
                'min_length' => 'La contraseña debe tener al menos 6 caracteres'
            ],
            'password_confirm' => [
                'required' => 'Debe confirmar la contraseña',
                'matches' => 'Las contraseñas no coinciden'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Crear usuario
        $data = [
            'nombre_completo' => $this->request->getPost('nombre_completo'),
            'correo' => $this->request->getPost('correo'),
            'usuario' => $this->request->getPost('usuario'),
            'password' => $this->request->getPost('password'),
            'rol' => 'estudiante', // Por defecto estudiante
            'estado' => 'activo'
        ];

        if ($this->usuarioModel->insert($data)) {
            // Enviar email de confirmación (simulado)
            $this->enviarEmailConfirmacion($data['correo'], $data['nombre_completo']);
            
            return redirect()->to('/auth/login')
                ->with('success', '¡Registro exitoso! Revisa tu correo para activar tu cuenta. Ya puedes iniciar sesión.');
        }

        return redirect()->back()->withInput()
            ->with('error', 'Error al registrar usuario');
    }

	/**
 * Mostrar formulario y procesar recuperación de contraseña
 */
public function forgotPassword()
{
    // Mostrar formulario si es GET
    if ($this->request->getMethod() !== 'post') {
        return view('auth/forgot_password');
    }
    
    // Procesar formulario si es POST
    // Aceptar tanto 'email' como 'correo' por compatibilidad
    $email = $this->request->getPost('email') ?? $this->request->getPost('correo');
    
    // Validar email
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return redirect()->back()
            ->with('error', 'Por favor ingresa un correo válido');
    }
    
    // Buscar usuario
    $usuario = $this->usuarioModel->where('correo', $email)->first();
    
    // Por seguridad, SIEMPRE mostrar mensaje de éxito
    // (para no revelar si el email existe o no)
    if (!$usuario) {
        return redirect()->to('auth/login')
            ->with('success', 'Si el correo existe, recibirás instrucciones de recuperación');
    }
    
    // Generar token único
    $token = bin2hex(random_bytes(32));
    
    // Guardar token en base de datos
    $resetModel = new \App\Models\PasswordResetModel();
    
    // Limpiar tokens antiguos de este correo
    $resetModel->where('email', $email)->delete();
    
    // Insertar nuevo token
    $resetModel->insert([
        'email' => $email,
        'token' => $token,
        'created_at' => date('Y-m-d H:i:s')
    ]);
    
    // Generar link de recuperación
    $resetLink = base_url('auth/resetPassword/' . $token);
    
    //  USAR TU MÉTODO PRIVADO que ya tiene la configuración SMTP
    $enviado = $this->enviarEmailRecuperacion($email, $usuario['nombre_completo'], $resetLink);
    
    if ($enviado) {
        log_message('info', " Correo de recuperación enviado exitosamente a: {$email}");
        return redirect()->to('auth/login')
            ->with('success', 'Se han enviado instrucciones a tu correo electrónico');
    } else {
        log_message('error', " Error al enviar correo de recuperación a: {$email}");
        return redirect()->back()
            ->with('error', 'Hubo un error al enviar el correo. Intenta nuevamente.');
    }
}

    /**
     * Procesar solicitud de recuperación
     */
 


    /**
     * Enviar email de confirmación de registro
     */
    private function enviarEmailConfirmacion($correo, $nombre)
    {
        $email = \Config\Services::email();
        
        $config['protocol'] = 'smtp';
        $config['SMTPHost'] = 'smtp.gmail.com';
        $config['SMTPPort'] = 587;
        $config['SMTPUser'] = 'confirmacion000111@gmail.com'; // CAMBIAR
        $config['SMTPPass'] = 'ctekjkcnranolqae'; // CAMBIAR - Usar App Password de Gmail
        $config['SMTPCrypto'] = 'tls';
        $config['mailType'] = 'html';
        $config['charset'] = 'utf-8';
        $config['newline'] = "\r\n";
        
        $email->initialize($config);
        
        $email->setFrom('noreply@tareas-escolares.edu.gt', 'Sistema de Tareas');
        $email->setTo($correo);
        $email->setSubject('Bienvenido al Sistema de Tareas');
        
        $mensaje = "
        <html>
        <body>
            <h2>¡Bienvenido/a {$nombre}!</h2>
            <p>Tu cuenta ha sido creada exitosamente en el Sistema de Tareas Escolares.</p>
            <p>Ya puedes iniciar sesión en: <a href='" . base_url() . "'>Sistema de Tareas</a></p>
            <p>Si no solicitaste esta cuenta, por favor ignora este mensaje.</p>
            <br>
            <p>Saludos,<br>Equipo del Sistema de Tareas</p>
        </body>
        </html>
        ";
        
        $email->setMessage($mensaje);
        
        // Intentar enviar (comentado para desarrollo)
         $email->send();
        
        // Log en desarrollo
        log_message('info', 'Email de confirmación enviado a: ' . $correo);
    }

    /**
     * Enviar email de recuperación de contraseña
     */
    private function enviarEmailRecuperacion($correo, $nombre, $resetLink)
    {
        $email = \Config\Services::email();
        
        $config['protocol'] = 'smtp';
        $config['SMTPHost'] = 'smtp.gmail.com';
        $config['SMTPPort'] = 587;
        $config['SMTPUser'] = 'confirmacion000111@gmail.com'; // CAMBIAR
        $config['SMTPPass'] = 'ctekjkcnranolqae'; // CAMBIAR
        $config['SMTPCrypto'] = 'tls';
        $config['mailType'] = 'html';
        $config['charset'] = 'utf-8';
        $config['newline'] = "\r\n";
        
        $email->initialize($config);
        
        $email->setFrom('noreply@tareas-escolares.edu.gt', 'Sistema de Tareas');
        $email->setTo($correo);
        $email->setSubject('Recuperación de Contraseña');
        
        $mensaje = "
        <html>
        <body>
            <h2>Hola {$nombre},</h2>
            <p>Recibimos una solicitud para restablecer tu contraseña.</p>
            <p>Haz clic en el siguiente enlace para crear una nueva contraseña:</p>
            <p><a href='{$resetLink}' style='background: #667eea; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Restablecer Contraseña</a></p>
            <p>Este enlace expirará en 24 horas.</p>
            <p>Si no solicitaste este cambio, ignora este correo.</p>
            <br>
            <p>Saludos,<br>Equipo del Sistema de Tareas</p>
        </body>
        </html>
        ";
        
        $email->setMessage($mensaje);
        
        // Intentar enviar (comentado para desarrollo)
        $email->send();
        
        // Log en desarrollo
        log_message('info', 'Email de recuperación enviado a: ' . $correo);
    }

    /**
     * Cambiar idioma
     */
    public function changeLanguage($lang = 'es')
    {
        // Validar idioma
        $lang = in_array($lang, ['es', 'en']) ? $lang : 'es';
        
        // Guardar en sesión
        $this->session->set('idioma', $lang);
        
        // Forzar recarga de la página
        $referer = $this->request->getServer('HTTP_REFERER');
        if ($referer) {
            return redirect()->to($referer);
        }
        
        return redirect()->back();
	}
    }
