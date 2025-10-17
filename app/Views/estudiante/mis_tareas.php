<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mis Tareas' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
        }

        .filters-section {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .task-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: all 0.3s;
            border-left: 5px solid #3498db;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .task-card.completada {
            border-left-color: #2ecc71;
            opacity: 0.8;
        }

        .task-card.vencida {
            border-left-color: #e74c3c;
        }

        .task-card.proxima {
            border-left-color: #f39c12;
        }

        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
        }

        .task-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
            margin: 0;
        }

        .task-status {
            display: flex;
            gap: 0.5rem;
        }

        .task-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
            color: #666;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .task-meta span {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .badge-estado {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-materia {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            color: white;
        }

        .btn-completar {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-top: 1rem;
            transition: all 0.3s;
        }

        .btn-completar:hover {
            background: #27ae60;
            transform: translateY(-2px);
            color: white;
        }

        .btn-ver {
            background: #3498db;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-top: 1rem;
            margin-right: 0.5rem;
            transition: all 0.3s;
        }

        .btn-ver:hover {
            background: #2980b9;
            color: white;
        }

        .dias-restantes {
            font-weight: 600;
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
        }

        .dias-restantes.urgente {
            background: #fee;
            color: #e74c3c;
        }

        .dias-restantes.proximo {
            background: #fff5e6;
            color: #f39c12;
        }

        .dias-restantes.normal {
            background: #e6f2ff;
            color: #3498db;
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .empty-state i {
            font-size: 4rem;
            color: #ddd;
            margin-bottom: 1rem;
        }

        .calificacion-badge {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('estudiante/dashboard') ?>">
                <i class="fas fa-book-reader me-2"></i>Mis Tareas
            </a>
            <div class="d-flex gap-3">
                <a href="<?= base_url('estudiante/dashboard') ?>" class="nav-link">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <a href="<?= base_url('estudiante/mis-tareas') ?>" class="nav-link">
                    <i class="fas fa-list"></i> Mis Tareas
                </a>
                <a href="<?= base_url('auth/logout') ?>" class="nav-link">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </a>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <!-- Header -->
        <div class="page-header">
            <h2><i class="fas fa-list me-2"></i><?= $title ?></h2>
            <p class="mb-0 text-muted">Todas tus tareas en un solo lugar</p>
        </div>

        <!-- Mensajes -->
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

        <!-- Filtros -->
        <div class="filters-section">
            <form method="GET" action="<?= base_url('estudiante/mis-tareas') ?>">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>
                            <option value="no_iniciada" <?= $filtroEstado == 'no_iniciada' ? 'selected' : '' ?>>Pendientes</option>
                            <option value="completada" <?= $filtroEstado == 'completada' ? 'selected' : '' ?>>Completadas</option>
                            <option value="calificada" <?= $filtroEstado == 'calificada' ? 'selected' : '' ?>>Calificadas</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Materia</label>
                        <select name="materia" class="form-select">
                            <option value="">Todas</option>
                            <?php foreach ($materias as $materia): ?>
                                <option value="<?= $materia['id'] ?>" <?= $filtroMateria == $materia['id'] ? 'selected' : '' ?>>
                                    <?= esc($materia['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-filter me-2"></i>Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Lista de Tareas -->
        <?php if (!empty($tareas)): ?>
            <?php foreach ($tareas as $tarea): ?>
                <?php
                    // Calcular días restantes
                    $hoy = new DateTime();
                    $fechaEntrega = new DateTime($tarea['fecha_entrega']);
                    $diasRestantes = $hoy->diff($fechaEntrega)->days;
                    $vencida = $fechaEntrega < $hoy;
                    
                    // Determinar clase de la tarjeta
                    $claseCard = '';
                    if ($tarea['estado_entrega'] == 'completada' || $tarea['estado_entrega'] == 'calificada') {
                        $claseCard = 'completada';
                    } elseif ($vencida) {
                        $claseCard = 'vencida';
                    } elseif ($diasRestantes <= 3) {
                        $claseCard = 'proxima';
                    }
                    
                    // Clase para días restantes
                    $claseDias = 'normal';
                    if ($diasRestantes <= 1) $claseDias = 'urgente';
                    elseif ($diasRestantes <= 3) $claseDias = 'proximo';
                ?>
                
                <div class="task-card <?= $claseCard ?>">
                    <div class="task-header">
                        <div style="flex: 1;">
                            <h3 class="task-title"><?= esc($tarea['titulo']) ?></h3>
                            <span class="badge-materia" style="background: <?= $tarea['materia_color'] ?? '#3498db' ?>">
                                <?= esc($tarea['materia_nombre']) ?>
                            </span>
                        </div>
                        <div class="task-status">
                            <?php if ($tarea['estado_entrega'] == 'completada'): ?>
                                <span class="badge-estado bg-success">
                                    <i class="fas fa-check-circle me-1"></i>Completada
                                </span>
                            <?php elseif ($tarea['estado_entrega'] == 'calificada'): ?>
                                <span class="calificacion-badge">
                                    <i class="fas fa-star me-1"></i><?= number_format($tarea['calificacion'], 1) ?>/100
                                </span>
                            <?php elseif ($vencida): ?>
                                <span class="badge-estado bg-danger">
                                    <i class="fas fa-times-circle me-1"></i>Vencida
                                </span>
                            <?php else: ?>
                                <span class="badge-estado bg-warning text-dark">
                                    <i class="fas fa-clock me-1"></i>Pendiente
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <p class="text-muted mb-2"><?= esc(substr($tarea['descripcion'], 0, 200)) ?>...</p>

                    <div class="task-meta">
                        <span>
                            <i class="fas fa-calendar"></i>
                            Entrega: <?= date('d/m/Y', strtotime($tarea['fecha_entrega'])) ?>
                        </span>
                        
                        <?php if (!$vencida && $tarea['estado_entrega'] != 'completada' && $tarea['estado_entrega'] != 'calificada'): ?>
                            <span class="dias-restantes <?= $claseDias ?>">
                                <i class="fas fa-hourglass-half me-1"></i>
                                <?= $diasRestantes == 0 ? '¡Hoy!' : ($diasRestantes == 1 ? 'Mañana' : $diasRestantes . ' días') ?>
                            </span>
                        <?php endif; ?>
                        
                        <span>
                            <i class="fas fa-star"></i>
                            <?= $tarea['puntos'] ?> puntos
                        </span>
                        
                        <span>
                            <i class="fas fa-<?= $tarea['prioridad'] == 'alta' ? 'exclamation-triangle' : ($tarea['prioridad'] == 'media' ? 'exclamation-circle' : 'info-circle') ?>"></i>
                            Prioridad: <?= ucfirst($tarea['prioridad']) ?>
                        </span>
                        
                        <?php if ($tarea['entrega_tardia']): ?>
                            <span class="text-danger">
                                <i class="fas fa-clock"></i>
                                Entregada tarde
                            </span>
                        <?php endif; ?>
                    </div>

                    <?php if ($tarea['observaciones_maestro']): ?>
                        <div class="alert alert-info mt-3 mb-0">
                            <strong><i class="fas fa-comment me-2"></i>Comentario del maestro:</strong>
                            <p class="mb-0 mt-1"><?= esc($tarea['observaciones_maestro']) ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="mt-3">
                        <?php if ($tarea['estado_entrega'] != 'completada' && $tarea['estado_entrega'] != 'calificada'): ?>
                            <form action="<?= base_url('estudiante/tarea/marcar-completada/' . $tarea['id']) ?>" method="POST" style="display: inline;">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn-completar" onclick="return confirm('¿Estás seguro de marcar esta tarea como completada?')">
                                    <i class="fas fa-check me-2"></i>Marcar como Completada
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-inbox"></i>
                <h4>No hay tareas</h4>
                <p class="text-muted">No se encontraron tareas con los filtros seleccionados.</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
