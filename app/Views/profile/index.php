<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mi Perfil' ?></title>
    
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
            max-width: 900px;
            margin: 0 auto;
        }

        .profile-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .profile-header {
            text-align: center;
            padding: 2rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .profile-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 4rem;
            font-weight: 600;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
        }

        .info-row {
            padding: 1rem;
            border-bottom: 1px solid #f0f0f0;
            display: flex;
            justify-content: space-between;
        }

        .info-label {
            font-weight: 600;
            color: #666;
        }

        .info-value {
            color: #333;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-action {
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-edit {
            background: #3498db;
            color: white;
        }

        .btn-password {
            background: #f39c12;
            color: white;
        }

        .btn-image {
            background: #2ecc71;
            color: white;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-action:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url(session()->get('rol') . '/dashboard') ?>">
                <i class="fas fa-graduation-cap me-2"></i>Sistema de Tareas
            </a>
        </div>
    </nav>

    <div class="main-container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <?php if ($usuario['foto_perfil']): ?>
                        <img src="<?= base_url('uploads/perfiles/' . $usuario['foto_perfil']) ?>" alt="Perfil">
                    <?php else: ?>
                        <?= strtoupper(substr($usuario['nombre_completo'], 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <h2><?= esc($usuario['nombre_completo']) ?></h2>
                <p class="text-muted">
                    <i class="fas fa-<?= $usuario['rol'] == 'maestro' ? 'chalkboard-teacher' : 'user-graduate' ?> me-2"></i>
                    <?= ucfirst($usuario['rol']) ?>
                </p>
            </div>

            <div class="profile-body mt-4">
                <h4 class="mb-3">Información Personal</h4>
                
                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-user me-2"></i>Nombre:
                    </span>
                    <span class="info-value"><?= esc($usuario['nombre_completo']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-at me-2"></i>Usuario:
                    </span>
                    <span class="info-value"><?= esc($usuario['usuario']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-envelope me-2"></i>Correo:
                    </span>
                    <span class="info-value"><?= esc($usuario['correo'] ?? 'No registrado') ?></span>
                </div>

                <?php if ($usuario['rol'] == 'estudiante'): ?>
                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-school me-2"></i>Grado:
                        </span>
                        <span class="info-value"><?= esc($usuario['grado_nombre'] ?? 'No asignado') ?></span>
                    </div>

                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-layer-group me-2"></i>Sección:
                        </span>
                        <span class="info-value"><?= esc($usuario['seccion'] ?? 'No asignada') ?></span>
                    </div>
                <?php endif; ?>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-calendar me-2"></i>Miembro desde:
                    </span>
                    <span class="info-value"><?= date('d/m/Y', strtotime($usuario['fecha_creacion'])) ?></span>
                </div>
            </div>

            <div class="action-buttons">
                <a href="<?= base_url('profile/edit') ?>" class="btn-action btn-edit">
                    <i class="fas fa-edit fa-2x mb-2 d-block"></i>
                    Editar Perfil
                </a>

                <a href="<?= base_url('profile/change-password') ?>" class="btn-action btn-password">
                    <i class="fas fa-key fa-2x mb-2 d-block"></i>
                    Cambiar Contraseña
                </a>

                <label for="foto_perfil" class="btn-action btn-image mb-0" style="cursor: pointer;">
                    <i class="fas fa-camera fa-2x mb-2 d-block"></i>
                    Cambiar Foto
                    <form action="<?= base_url('profile/change-image') ?>" method="POST" enctype="multipart/form-data" id="formFoto">
                        <?= csrf_field() ?>
                        <input type="file" id="foto_perfil" name="foto_perfil" style="display: none;" accept="image/*" onchange="document.getElementById('formFoto').submit()">
                    </form>
                </label>

                <?php if ($usuario['foto_perfil']): ?>
                    <a href="<?= base_url('profile/delete-image') ?>" class="btn-action btn-delete" 
                       onclick="return confirm('¿Eliminar imagen de perfil?')">
                        <i class="fas fa-trash fa-2x mb-2 d-block"></i>
                        Eliminar Foto
                    </a>
                <?php endif; ?>
            </div>

            <div class="text-center mt-4">
                <a href="<?= base_url(session()->get('rol') . '/dashboard') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Volver al Dashboard
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
