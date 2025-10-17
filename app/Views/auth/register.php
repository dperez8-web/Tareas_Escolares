<!DOCTYPE html>
<html lang="<?= session()->get('idioma') ?? 'es' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Registro' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            max-width: 500px;
            width: 100%;
        }

        .register-card {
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

        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .register-header i {
            font-size: 50px;
            margin-bottom: 15px;
        }

        .register-body {
            padding: 30px;
        }

        .form-floating {
            margin-bottom: 15px;
        }

        .form-floating input {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            transition: all 0.3s;
        }

        .form-floating input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-size: 16px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.5);
        }

        .back-to-login {
            text-align: center;
            margin-top: 20px;
        }

        .back-to-login a {
            color: #667eea;
            text-decoration: none;
        }

        .lang-selector {
            position: absolute;
            top: 20px;
            right: 20px;
        }

        .lang-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 5px 15px;
            border-radius: 20px;
            margin: 0 5px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .lang-btn:hover, .lang-btn.active {
            background: rgba(255,255,255,0.4);
        }
    </style>
</head>
<body>
    <!-- Selector de idioma -->
    <div class="lang-selector">
        <a href="<?= base_url('auth/change-language/en') ?>" class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'en' ? 'active' : '' ?>">English</a>
        <a href="<?= base_url('auth/change-language/es') ?>" class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'es' ? 'active' : '' ?>">Español</a>
    </div>

    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <i class="fas fa-user-plus"></i>
                <h2><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Sign Up' : 'Registrarse' ?></h2>
                <p><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Create your account' : 'Crea tu cuenta' ?></p>
            </div>

            <div class="register-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('auth/process-register') ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="form-floating">
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                               value="<?= old('nombre_completo') ?>" placeholder="Nombre completo" required>
                        <label for="nombre_completo">
                            <i class="fas fa-user me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Full Name' : 'Nombre Completo' ?>
                        </label>
                    </div>

                    <div class="form-floating">
                        <input type="email" class="form-control" id="correo" name="correo" 
                               value="<?= old('correo') ?>" placeholder="Correo" required>
                        <label for="correo">
                            <i class="fas fa-envelope me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Email' : 'Correo Electrónico' ?>
                        </label>
                    </div>

                    <div class="form-floating">
                        <input type="text" class="form-control" id="usuario" name="usuario" 
                               value="<?= old('usuario') ?>" placeholder="Usuario" required>
                        <label for="usuario">
                            <i class="fas fa-user-circle me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Username' : 'Usuario' ?>
                        </label>
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Contraseña" required>
                        <label for="password">
                            <i class="fas fa-lock me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Password' : 'Contraseña' ?>
                        </label>
                    </div>

                    <div class="form-floating">
                        <input type="password" class="form-control" id="password_confirm" name="password_confirm" 
                               placeholder="Confirmar contraseña" required>
                        <label for="password_confirm">
                            <i class="fas fa-lock me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Confirm Password' : 'Confirmar Contraseña' ?>
                        </label>
                    </div>

                    <button type="submit" class="btn btn-register">
                        <i class="fas fa-user-plus me-2"></i><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Sign Up' : 'Registrarse' ?>
                    </button>
                </form>

                <div class="back-to-login">
                    <p><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Already have an account?' : '¿Ya tienes cuenta?' ?> 
                        <a href="<?= base_url('auth/login') ?>">
                            <?= (session()->get('idioma') ?? 'es') == 'en' ? 'Log in here' : 'Inicia sesión aquí' ?>
                        </a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
