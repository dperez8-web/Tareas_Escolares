<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;
use App\Models\GradoModel;

class Users extends BaseController
{
    protected $usuarioModel;
    protected $gradoModel;
    protected $session;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->gradoModel = new GradoModel();
        $this->session = session();
        helper(['form', 'url']);
    }

    /**
     * Listar todos los usuarios (solo admin/maestro)
     */
    public function index()
    {
        // Solo maestros pueden gestionar usuarios
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login')
                ->with('error', 'Acceso no autorizado');
        }

        // Paginación
        $perPage = 10;
        $page = $this->request->getGet('page') ?? 1;
        
        $usuarios = $this->usuarioModel
            ->select('usuarios.*, grados.nombre as grado_nombre')
            ->join('grados', 'grados.id = usuarios.grado_id', 'left')
            ->orderBy('usuarios.fecha_creacion', 'DESC')
            ->paginate($perPage);

        $data = [
            'title' => 'Gestión de Usuarios',
            'usuarios' => $usuarios,
            'pager' => $this->usuarioModel->pager,
            'currentPage' => $page
        ];

        return view('users/index', $data);
    }

    /**
     * Ver información de un usuario específico
     */
    public function show($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $usuario = $this->usuarioModel->getUsuarioConGrado($id);

        if (!$usuario) {
            return redirect()->to('/users')
                ->with('error', 'Usuario no encontrado');
        }

        $data = [
            'title' => 'Información del Usuario',
            'usuario' => $usuario
        ];

        return view('users/show', $data);
    }

    /**
     * Formulario para crear nuevo usuario
     */
    public function create()
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Crear Nuevo Usuario',
            'grados' => $this->gradoModel->getGradosActivos(),
            'validation' => \Config\Services::validation()
        ];

        return view('users/create', $data);
    }

    /**
     * Guardar nuevo usuario
     */
    public function store()
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        // Validación
        $rules = [
            'nombre_completo' => 'required|min_length[3]|max_length[150]',
            'correo' => 'permit_empty|valid_email|is_unique[usuarios.correo]',
            'usuario' => 'required|min_length[3]|is_unique[usuarios.usuario]',
            'password' => 'required|min_length[6]',
            'rol' => 'required|in_list[maestro,estudiante]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Preparar datos
        $data = [
            'nombre_completo' => $this->request->getPost('nombre_completo'),
            'correo' => $this->request->getPost('correo'),
            'usuario' => $this->request->getPost('usuario'),
            'password' => $this->request->getPost('password'),
            'rol' => $this->request->getPost('rol'),
            'estado' => $this->request->getPost('activo') ? 'activo' : 'inactivo'
        ];

        // Si es estudiante, agregar grado y sección
        if ($data['rol'] == 'estudiante') {
            $data['grado_id'] = $this->request->getPost('grado_id');
            $data['seccion'] = $this->request->getPost('seccion');
        }

        if ($this->usuarioModel->insert($data)) {
            return redirect()->to('/users')
                ->with('success', 'Usuario creado exitosamente');
        }

        return redirect()->back()->withInput()
            ->with('error', 'Error al crear usuario');
    }

    /**
     * Formulario para editar usuario
     */
    public function edit($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $usuario = $this->usuarioModel->find($id);

        if (!$usuario) {
            return redirect()->to('/users')
                ->with('error', 'Usuario no encontrado');
        }

        $data = [
            'title' => 'Editar Usuario',
            'usuario' => $usuario,
            'grados' => $this->gradoModel->getGradosActivos(),
            'validation' => \Config\Services::validation()
        ];

        return view('users/edit', $data);
    }

    /**
     * Actualizar usuario
     */
    public function update($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $usuario = $this->usuarioModel->find($id);

        if (!$usuario) {
            return redirect()->to('/users')
                ->with('error', 'Usuario no encontrado');
        }

        // Validación
        $rules = [
            'nombre_completo' => 'required|min_length[3]',
            'correo' => "permit_empty|valid_email|is_unique[usuarios.correo,id,{$id}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Preparar datos
        $data = [
            'nombre_completo' => $this->request->getPost('nombre_completo'),
            'correo' => $this->request->getPost('correo'),
            'estado' => $this->request->getPost('activo') ? 'activo' : 'inactivo'
        ];

        // Actualizar contraseña solo si se proporciona
        $newPassword = $this->request->getPost('password');
        if (!empty($newPassword)) {
            $data['password'] = $newPassword;
        }

        // Si es estudiante, actualizar grado y sección
        if ($usuario['rol'] == 'estudiante') {
            $data['grado_id'] = $this->request->getPost('grado_id');
            $data['seccion'] = $this->request->getPost('seccion');
        }

        if ($this->usuarioModel->update($id, $data)) {
            return redirect()->to('/users')
                ->with('success', 'Usuario actualizado exitosamente');
        }

        return redirect()->back()->withInput()
            ->with('error', 'Error al actualizar usuario');
    }

    /**
     * Eliminar usuario
     */
    public function delete($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        // No permitir eliminar el usuario actual
        if ($id == $this->session->get('usuario_id')) {
            return redirect()->to('/users')
                ->with('error', 'No puedes eliminar tu propia cuenta');
        }

        if ($this->usuarioModel->delete($id)) {
            return redirect()->to('/users')
                ->with('success', 'Usuario eliminado exitosamente');
        }

        return redirect()->to('/users')
            ->with('error', 'Error al eliminar usuario');
    }
}
?>
