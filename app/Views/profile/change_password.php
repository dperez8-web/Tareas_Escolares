<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Cambiar Contraseña' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 1rem 2rem;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 600;
        }

        .main-container {
            padding: 2rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .form-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .form-card h2 {
            color: #333;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .password-requirements {
            background: #e7f3ff;
            border-left: 4px solid #3498db;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }

        .password-requirements ul {
            margin-bottom: 0;
            padding-left: 1.5rem;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.75rem;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-change {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            width: 100%;
        }

        .btn-change:hover {
            transform: translateY(-2px);
            color: white;
        }

        .input-group-text {
            background: #f5f5f5;
            border: 2px solid #e0e0e0;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('profile') ?>">
                <i class="fas fa-graduation-cap me-2"></i>Sistema de Tareas
            </a>
        </div>
    </nav>

    <div class="main-container">
        <div class="form-card">
            <h2><i class="fas fa-key me-2"></i>Cambiar Contraseña</h2>

            <div class="password-requirements">
                <strong><i class="fas fa-info-circle me-2"></i>Requisitos de contraseña:</strong>
                <ul>
                    <li>Mínimo 6 caracteres</li>
                    <li>Se recomienda usar letras, números y símbolos</li>
                </ul>
            </div>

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

            <form action="<?= base_url('profile/update-password') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="mb-3">
                    <label for="password_actual" class="form-label">
                        <i class="fas fa-lock me-2"></i>Contraseña Actual
                    </label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password_actual" name="password_actual" 
                               placeholder="Tu contraseña actual" required>
                        <span class="input-group-text" onclick="togglePassword('password_actual', this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password_nueva" class="form-label">
                        <i class="fas fa-key me-2"></i>Nueva Contraseña
                    </label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password_nueva" name="password_nueva" 
                               placeholder="Tu nueva contraseña" required>
                        <span class="input-group-text" onclick="togglePassword('password_nueva', this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="password_confirmar" class="form-label">
                        <i class="fas fa-check-circle me-2"></i>Confirmar Nueva Contraseña
                    </label>
                    <div class="input-group">
                        <input type="password" class="form-control" id="password_confirmar" name="password_confirmar" 
                               placeholder="Repite la nueva contraseña" required>
                        <span class="input-group-text" onclick="togglePassword('password_confirmar', this)">
                            <i class="fas fa-eye"></i>
                        </span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-2">
                        <a href="<?= base_url('profile') ?>" class="btn btn-secondary w-100">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-change">
                            <i class="fas fa-save me-2"></i>Cambiar Contraseña
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            const iconElement = icon.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                iconElement.classList.remove('fa-eye');
                iconElement.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                iconElement.classList.remove('fa-eye-slash');
                iconElement.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
