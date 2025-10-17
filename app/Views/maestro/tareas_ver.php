<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Detalle de Tarea' ?></title>
    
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
            max-width: 1200px;
            margin: 0 auto;
        }

        .task-detail-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 2rem;
        }

        .task-header {
            padding-bottom: 1rem;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 2rem;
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

        .entregas-table {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('maestro/dashboard') ?>">
                <i class="fas fa-graduation-cap me-2"></i>Sistema de Tareas
            </a>
        </div>
    </nav>

    <div class="main-container">
        <!-- Header con botón de regreso -->
        <div class="mb-3">
            <a href="<?= base_url('maestro/tareas') ?>" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to index
            </a>
        </div>

        <!-- Detalle de la Tarea -->
        <div class="task-detail-card">
            <div class="task-header">
                <h2><i class="fas fa-tasks me-2"></i><?= esc($tarea['titulo']) ?></h2>
                <div class="d-flex gap-2 mt-3">
                    <a href="<?= base_url('maestro/tareas/editar/' . $tarea['id']) ?>" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit
                    </a>
                    <button onclick="confirmarEliminar()" class="btn btn-danger">
                        <i class="fas fa-trash me-2"></i>Delete
                    </button>
                </div>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-hashtag me-2"></i>Id:
                </span>
                <span><?= $tarea['id'] ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-align-left me-2"></i>Description:
                </span>
                <span><?= esc($tarea['descripcion']) ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-book me-2"></i>Materia:
                </span>
                <span style="background: <?= $tarea['materia_color'] ?>; color: white; padding: 0.3rem 1rem; border-radius: 20px;">
                    <?= esc($tarea['materia_nombre']) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-users me-2"></i>Grado y Sección:
                </span>
                <span><?= esc($tarea['grado_nombre']) ?> - Sección <?= esc($tarea['seccion']) ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-calendar me-2"></i>Fecha de Entrega:
                </span>
                <span><?= date('d/m/Y', strtotime($tarea['fecha_entrega'])) ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-exclamation-circle me-2"></i>Prioridad:
                </span>
                <span class="badge bg-<?= $tarea['prioridad'] == 'alta' ? 'danger' : ($tarea['prioridad'] == 'media' ? 'warning' : 'info') ?>">
                    <?= ucfirst($tarea['prioridad']) ?>
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-star me-2"></i>Puntos:
                </span>
                <span><?= $tarea['puntos'] ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-clock me-2"></i>Created at:
                </span>
                <span><?= date('Y-m-d H:i:s', strtotime($tarea['fecha_creacion'])) ?></span>
            </div>

            <div class="info-row">
                <span class="info-label">
                    <i class="fas fa-calendar-check me-2"></i>Updated at:
                </span>
                <span><?= date('Y-m-d H:i:s', strtotime($tarea['fecha_actualizacion'])) ?></span>
            </div>
        </div>

        <!-- Lista de Entregas -->
        <div class="entregas-table">
            <h4 class="mb-3">
                <i class="fas fa-clipboard-check me-2"></i>
                Entregas de Estudiantes (<?= count($entregas) ?>)
            </h4>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Estudiante</th>
                            <th>Estado</th>
                            <th>Fecha Completada</th>
                            <th>Calificación</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($entregas as $entrega): ?>
                            <tr>
                                <td><?= esc($entrega['estudiante_nombre']) ?></td>
                                <td>
                                    <?php
                                    $badges = [
                                        'no_iniciada' => 'secondary',
                                        'en_progreso' => 'warning',
                                        'completada' => 'success',
                                        'calificada' => 'primary'
                                    ];
                                    $color = $badges[$entrega['estado']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?= $color ?>">
                                        <?= ucfirst(str_replace('_', ' ', $entrega['estado'])) ?>
                                    </span>
                                </td>
                                <td>
                                    <?= $entrega['fecha_marcado_completada'] ? date('d/m/Y H:i', strtotime($entrega['fecha_marcado_completada'])) : '-' ?>
                                </td>
                                <td>
                                    <?= $entrega['calificacion'] ? $entrega['calificacion'] . '/100' : '-' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar() {
            if (confirm('¿Estás seguro de eliminar esta tarea? Se eliminarán todas las entregas asociadas.')) {
                window.location.href = '<?= base_url('maestro/tareas/eliminar/' . $tarea['id']) ?>';
            }
        }
    </script>
</body>
</html>
