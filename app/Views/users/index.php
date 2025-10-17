<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Gestión de Usuarios' ?></title>
    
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

        .navbar-brand, .nav-link {
            color: white !important;
        }

        .main-container {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-header {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-new {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
        }

        .table-container {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #dee2e6;
            color: #333;
            font-weight: 600;
        }

        .badge-role {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .btn-action {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.9rem;
            margin: 0 0.2rem;
        }

        .pagination {
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('maestro/dashboard') ?>">
                <i class="fas fa-graduation-cap me-2"></i>Sistema de Tareas
            </a>
            <div class="d-flex gap-3">
                <a href="<?= base_url('maestro/dashboard') ?>" class="nav-link">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <a href="<?= base_url('users') ?>" class="nav-link">
                    <i class="fas fa-users"></i> Usuarios
                </a>
                <a href="<?= base_url('auth/logout') ?>" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <div class="page-header">
            <div>
                <h2><i class="fas fa-users me-2"></i><?= $title ?></h2>
                <p class="mb-0 text-muted">Administra todos los usuarios del sistema</p>
            </div>
            <a href="<?= base_url('users/create') ?>" class="btn btn-new">
                <i class="fas fa-user-plus me-2"></i>Nuevo Usuario
            </a>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Active</th>
                            <th>Administrator</th>
                            <th>Created at</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($usuarios)): ?>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td>
                                        <strong><?= esc($usuario['nombre_completo']) ?></strong><br>
                                        <small class="text-muted">@<?= esc($usuario['usuario']) ?></small>
                                    </td>
                                    <td><?= esc($usuario['correo'] ?? 'No registrado') ?></td>
                                    <td>
                                        <?php if ($usuario['estado'] == 'activo'): ?>
                                            <span class="badge bg-success">Sí</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($usuario['rol'] == 'maestro'): ?>
                                            <span class="badge badge-role bg-primary">Sí</span>
                                        <?php else: ?>
                                            <span class="badge badge-role bg-secondary">No</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= date('Y-m-d H:i:s', strtotime($usuario['fecha_creacion'])) ?></td>
                                    <td>
                                        <a href="<?= base_url('users/show/' . $usuario['id']) ?>" 
                                           class="btn btn-info btn-action" title="Ver">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= base_url('users/edit/' . $usuario['id']) ?>" 
                                           class="btn btn-warning btn-action" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <?php if ($usuario['id'] != session()->get('usuario_id')): ?>
                                            <button onclick="confirmarEliminar(<?= $usuario['id'] ?>)" 
                                                    class="btn btn-danger btn-action" title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-users fa-3x text-muted mb-3 d-block"></i>
                                    <p class="text-muted">No hay usuarios registrados</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            
            <!-- Paginación -->
            <!-- Paginación -->
            <?php if ($pager && $pager->getPageCount() > 1): ?>
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div>
                        Mostrando <?= count($usuarios) ?> usuarios
                    </div>
                    <div class="d-flex gap-2">
                        <?php if ($pager->getPreviousPage()): ?>
                            <a href="<?= $pager->getPreviousPage() ?>" class="btn btn-outline-primary">
                                <i class="fas fa-arrow-left me-2"></i>Newer
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($pager->getNextPage()): ?>
                            <a href="<?= $pager->getNextPage() ?>" class="btn btn-outline-primary">
                                Older<i class="fas fa-arrow-right ms-2"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
         </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar(id) {
            if (confirm('¿Estás seguro de eliminar este usuario? Esta acción no se puede deshacer.')) {
                window.location.href = '<?= base_url('users/delete/') ?>' + id;
            }
        }
    </script>
</body>
</html>
