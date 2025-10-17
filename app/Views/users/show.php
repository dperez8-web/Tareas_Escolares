<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Información del Usuario' ?></title>
    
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

        .user-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .user-header {
            text-align: center;
            padding: 2rem;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 2rem;
        }

        .user-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            font-weight: 600;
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
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .action-buttons .btn {
            flex: 1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('users') ?>">
                <i class="fas fa-users me-2"></i>Gestión de Usuarios
            </a>
        </div>
    </nav>

    <div class="main-container">
        <div class="user-card">
            <div class="user-header">
                <div class="user-avatar">
                    <?= strtoupper(substr($usuario['nombre_completo'], 0, 1)) ?>
                </div>
                <h2><?= esc($usuario['nombre_completo']) ?></h2>
                <p class="text-muted">
                    <i class="fas fa-<?= $usuario['rol'] == 'maestro' ? 'chalkboard-teacher' : 'user-graduate' ?> me-2"></i>
                    <?= ucfirst($usuario['rol']) ?>
                </p>
            </div>

            <div>
                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-user me-2"></i>Name:
                    </span>
                    <span class="info-value"><?= esc($usuario['nombre_completo']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-at me-2"></i>Email:
                    </span>
                    <span class="info-value"><?= esc($usuario['correo'] ?? 'No registrado') ?></span>
</div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-user-circle me-2"></i>Usuario:
                    </span>
                    <span class="info-value"><?= esc($usuario['usuario']) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-check-circle me-2"></i>Active:
                    </span>
                    <span class="info-value">
                        <?php if ($usuario['estado'] == 'activo'): ?>
                            <span class="badge bg-success">Sí</span>
                        <?php else: ?>
                            <span class="badge bg-danger">No</span>
                        <?php endif; ?>
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-user-shield me-2"></i>Administrator:
                    </span>
                    <span class="info-value">
                        <?php if ($usuario['rol'] == 'maestro'): ?>
                            <span class="badge bg-primary">Sí</span>
                        <?php else: ?>
                            <span class="badge bg-secondary">No</span>
                        <?php endif; ?>
                    </span>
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
                        <i class="fas fa-calendar-plus me-2"></i>Created at:
                    </span>
                    <span class="info-value"><?= date('Y-m-d H:i:s', strtotime($usuario['fecha_creacion'])) ?></span>
                </div>

                <div class="info-row">
                    <span class="info-label">
                        <i class="fas fa-calendar-check me-2"></i>Updated at:
                    </span>
                    <span class="info-value"><?= date('Y-m-d H:i:s', strtotime($usuario['fecha_actualizacion'])) ?></span>
                </div>

                <?php if ($usuario['ultimo_acceso']): ?>
                    <div class="info-row">
                        <span class="info-label">
                            <i class="fas fa-sign-in-alt me-2"></i>Último acceso:
                        </span>
                        <span class="info-value"><?= date('Y-m-d H:i:s', strtotime($usuario['ultimo_acceso'])) ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="action-buttons">
                <a href="<?= base_url('users') ?>" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to index
                </a>
                <a href="<?= base_url('users/edit/' . $usuario['id']) ?>" class="btn btn-warning">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
                <?php if ($usuario['id'] != session()->get('usuario_id')): ?>
                    <button onclick="confirmarEliminar()" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar() {
            if (confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')) {
                window.location.href = '<?= base_url('users/delete/' . $usuario['id']) ?>';
            }
        }
    </script>
</body>
</html>
