<!DOCTYPE html>
<html lang="<?= session()->get('idioma') ?? 'es' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Iniciar Sesión' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .lang-selector {
            position: absolute;
            top: 20px;
            right: 20px;
            z-index: 1000;
        }

        .lang-btn {
            background: rgba(255,255,255,0.2);
            color: white !important;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 8px 20px;
            border-radius: 20px;
            margin: 0 5px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .lang-btn:hover, .lang-btn.active {
            background: rgba(255,255,255,0.4);
        }

        .login-container {
            max-width: 450px;
            width: 100%;
        }

        .login-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px 30px;
            text-align: center;
        }

        .login-header i {
            font-size: 60px;
            margin-bottom: 15px;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .login-header h2 {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .login-header p {
            font-size: 14px;
            opacity: 0.9;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-floating {
            margin-bottom: 20px;
        }

        .form-floating input {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-floating input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .form-floating label {
            color: #757575;
        }

        .input-group-text {
            background: #f5f5f5;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .input-group-text:hover {
            background: #e0e0e0;
        }

        .form-check {
            margin-bottom: 20px;
        }

        .form-check-input:checked {
            background-color: #667eea;
            border-color: #667eea;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
            color: white;
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 15px;
            margin-bottom: 20px;
            animation: slideDown 0.3s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .extra-links {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 14px;
        }

        .extra-links a {
            color: #667eea;
            text-decoration: none;
            transition: all 0.3s;
        }

        .extra-links a:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e0e0e0;
        }

        .register-link a {
            color: #667eea;
            font-weight: 600;
            text-decoration: none;
        }

        .credentials-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }

        .credentials-info strong {
            color: #333;
            display: block;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <!-- Selector de idioma -->
    <div class="lang-selector">
        <a href="<?= base_url('auth/change-language/en') ?>" class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'en' ? 'active' : '' ?>">English</a>
        <a href="<?= base_url('auth/change-language/es') ?>" class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'es' ? 'active' : '' ?>">Español</a>
    </div>

    <div class="login-container">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">
                <i class="fas fa-graduation-cap"></i>
                <h2><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Task System' : 'Sistema de Tareas' ?></h2>
                <p><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Basic Education Center' : 'Centro Educativo Nivel Básico' ?></p>
            </div>

            <!-- Body -->
            <div class="login-body">
                <!-- Mensajes de Alerta -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <?= session()->getFlashdata('success') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('info')): ?>
                    <div class="alert alert-info alert-dismissible fade show" role="alert">
                        <i class="fas fa-info-circle me-2"></i>
                        <?= session()->getFlashdata('info') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <!-- Errores de Validación -->
                <?php if (isset($validation)): ?>
                    <?php $errors = $validation->getErrors(); ?>
                    <?php if (!empty($errors)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <ul class="mb-0 ps-3">
                                <?php foreach ($errors as $error): ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Formulario de Login -->
                <form action="<?= base_url('auth/authenticate') ?>" method="POST" id="loginForm">
                    <?= csrf_field() ?>

                    <!-- Usuario -->
                    <div class="form-floating mb-3">
                        <input 
                            type="text" 
                            class="form-control" 
                            id="usuario" 
                            name="usuario" 
                            placeholder="Usuario"
                            value="<?= old('usuario') ?>"
                            required
                            autofocus
                        >
                        <label for="usuario">
                            <i class="fas fa-user me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Username' : 'Usuario' ?>
                        </label>
                    </div>

                    <!-- Contraseña -->
                    <div class="input-group mb-3">
                        <div class="form-floating flex-grow-1">
                            <input 
                                type="password" 
                                class="form-control" 
                                id="password" 
                                name="password" 
                                placeholder="Contraseña"
                                required
                            >
                            <label for="password">
                                <i class="fas fa-lock me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Password' : 'Contraseña' ?>
                            </label>
                        </div>
                        <span class="input-group-text" onclick="togglePassword()" id="togglePasswordBtn">
                            <i class="fas fa-eye" id="togglePasswordIcon"></i>
                        </span>
                    </div>

                    <!-- Remember me -->
                    <div class="form-check mb-3">
                        <input 
                            class="form-check-input" 
                            type="checkbox" 
                            id="recordar" 
                            name="recordar"
                            value="1"
                        >
                        <label class="form-check-label" for="recordar">
                            <?= (session()->get('idioma') ?? 'es') == 'en' ? 'Remember me' : 'Recordar mi sesión' ?>
                        </label>
                    </div>

                    <!-- Botón de Login -->
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Log In' : 'Iniciar Sesión' ?>
                    </button>
                </form>

                <!-- Enlaces Adicionales -->
                <div class="extra-links">
                    <a href="<?= base_url('auth/forgot-password') ?>">
                        <i class="fas fa-question-circle me-1"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Forgot password?' : '¿Olvidaste tu contraseña?' ?>
                    </a>
                    <a href="#" data-bs-toggle="modal" data-bs-target="#helpModal">
                        <i class="fas fa-life-ring me-1"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Help' : 'Ayuda' ?>
                    </a>
                </div>

                <!-- Enlace de Registro -->
                <div class="register-link">
                    <p class="mb-0">
                        <?= (session()->get('idioma') ?? 'es') == 'en' ? "Don't have an account?" : '¿No tienes cuenta?' ?> 
                        <a href="<?= base_url('auth/register') ?>">
                            <i class="fas fa-user-plus me-1"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Sign up' : 'Regístrate' ?>
                        </a>
                    </p>
                </div>

                <!-- Información de Credenciales (solo para desarrollo) -->
                <?php if (ENVIRONMENT === 'development'): ?>
                    <div class="credentials-info">
                        <strong><i class="fas fa-info-circle me-1"></i>Credenciales de Prueba:</strong>
                        <div class="mt-2">
                            <strong>Maestra:</strong> maestra_margarita / maestra123<br>
                            <strong>Estudiante:</strong> juan_perez / estudiante123
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-4 text-white">
            <p class="mb-0">
                <small>
                    &copy; <?= date('Y') ?> Sistema de Tareas Escolares
                    <br>Desarrollado para Centro Educativo Nivel Básico
                </small>
            </p>
        </div>
    </div>

    <!-- Modal de Ayuda -->
    <div class="modal fade" id="helpModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-question-circle me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Help' : 'Ayuda' ?>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <h6><strong><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Forgot your password?' : '¿Olvidaste tu contraseña?' ?></strong></h6>
                    <p><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Click on "Forgot password?" and follow the instructions.' : 'Haz clic en "¿Olvidaste tu contraseña?" y sigue las instrucciones.' ?></p>
                    
                    <h6 class="mt-3"><strong><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Login problems?' : '¿Problemas para iniciar sesión?' ?></strong></h6>
                    <ul>
                        <li><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Verify your username and password are correct' : 'Verifica que tu usuario y contraseña sean correctos' ?></li>
                        <li><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Make sure your account is active' : 'Asegúrate de que tu cuenta esté activa' ?></li>
                        <li><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Contact the administrator if the problem persists' : 'Contacta al administrador si persiste el problema' ?></li>
                    </ul>

                    <h6 class="mt-3"><strong><?= (session()->get('idioma') ?? 'es') == 'en' ? "Don't have an account?" : '¿No tienes cuenta?' ?></strong></h6>
                    <p><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Click on "Sign up" to register in the system.' : 'Haz clic en "Regístrate" para registrarte en el sistema.' ?></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Close' : 'Cerrar' ?></button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle mostrar/ocultar contraseña
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('togglePasswordIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }

        // Validación del formulario
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const usuario = document.getElementById('usuario').value.trim();
            const password = document.getElementById('password').value;

            if (usuario === '' || password === '') {
                e.preventDefault();
                alert('Por favor, completa todos los campos');
                return false;
            }

            // Deshabilitar botón para evitar doble submit
            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Iniciando...';
        });

        // Auto-cerrar alertas después de 5 segundos
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>
