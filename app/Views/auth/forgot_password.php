<!DOCTYPE html>
<html lang="<?= session()->get('idioma') ?? 'es' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Recuperar Contraseña' ?></title>
    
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

        .forgot-container {
            max-width: 450px;
            width: 100%;
        }

        .forgot-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .forgot-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .forgot-body {
            padding: 30px;
        }

        .form-floating input {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
        }

        .form-floating input:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-recover {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            color: white;
            font-weight: 600;
        }

        .btn-recover:hover {
            transform: translateY(-2px);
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

    <div class="forgot-container">
        <div class="forgot-card">
            <div class="forgot-header">
                <i class="fas fa-key fa-3x mb-3"></i>
                <h2><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Forgot Password?' : '¿Olvidaste tu Contraseña?' ?></h2>
                <p><?= (session()->get('idioma') ?? 'es') == 'en' ? 'Enter your email' : 'Ingresa tu correo electrónico' ?></p>
            </div>

            <div class="forgot-body">
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?= base_url('auth/forgotPassword') ?>">
    <?= csrf_field() ?>
    
    <div class="mb-3">
        <label for="email" class="form-label">Correo Electrónico</label>
        <!-- Puede ser 'email' o 'correo', el código acepta ambos -->
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    
    <button type="submit" class="btn btn-primary w-100 mb-3">
        Enviar Instrucciones
    </button>
</form>


            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
