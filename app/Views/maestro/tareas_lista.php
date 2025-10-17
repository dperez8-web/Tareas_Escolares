<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Gestión de Tareas' ?></title>
    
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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

        .btn-crear {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
            transition: transform 0.3s;
        }

        .btn-crear:hover {
            transform: translateY(-2px);
            color: white;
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
            border-left: 5px solid #667eea;
        }

        .task-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .task-card.prioridad-alta {
            border-left-color: #e74c3c;
        }

        .task-card.prioridad-media {
            border-left-color: #f39c12;
        }

        .task-card.prioridad-baja {
            border-left-color: #3498db;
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

        .task-actions {
            display: flex;
            gap: 0.5rem;
        }

        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.3s;
        }

        .btn-view {
            background: #3498db;
            color: white;
        }

        .btn-edit {
            background: #f39c12;
            color: white;
        }

        .btn-delete {
            background: #e74c3c;
            color: white;
        }

        .btn-action:hover {
            transform: scale(1.1);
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

        .task-stats {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.9rem;
        }

        .progress-mini {
            width: 80px;
            height: 8px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-mini .progress-bar {
            height: 100%;
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
        }

        .badge-estado {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('maestro/dashboard') ?>">
                <i class="fas fa-graduation-cap me-2"></i>Sistema de Tareas
            </a>
            <div class="d-flex gap-3">
                <a href="<?= base_url('maestro/dashboard') ?>" class="nav-link">
                    <i class="fas fa-home"></i> Inicio
                </a>
                <a href="<?= base_url('maestro/tareas') ?>" class="nav-link">
                    <i class="fas fa-tasks"></i> Tareas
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
            <div>
                <h2><i class="fas fa-tasks me-2"></i><?= $title ?></h2>
                <p class="mb-0 text-muted">Administra todas tus tareas asignadas</p>
            </div>
            <a href="<?= base_url('maestro/tareas/crear') ?>" class="btn btn-crear">
                <i class="fas fa-plus me-2"></i>Nueva Tarea
            </a>
        </div>

        <!-- Mensajes -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

	<!-- Búsqueda -->
        <div class="search-section mb-3">
            <form method="GET" action="<?= base_url('maestro/tareas') ?>" class="d-flex gap-2">
                <input type="text" name="search" class="form-control" 
                       placeholder="Search tasks..." 
                       value="<?= esc($search ?? '') ?>">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Buscar
                </button>
                <?php if (!empty($search)): ?>
                    <a href="<?= base_url('maestro/tareas') ?>" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Limpiar
                    </a>
                <?php endif; ?>
            </form>
        </div>




        <!-- Filtros -->
        <div class="filters-section">
            <form method="GET" action="<?= base_url('maestro/tareas') ?>">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Estado</label>
                        <select name="estado" class="form-select">
                            <option value="">Todos</option>
                            <option value="activa" <?= $filtroEstado == 'activa' ? 'selected' : '' ?>>Activas</option>
                            <option value="vencida" <?= $filtroEstado == 'vencida' ? 'selected' : '' ?>>Vencidas</option>
                            <option value="completada" <?= $filtroEstado == 'completada' ? 'selected' : '' ?>>Completadas</option>
                        </select>
                    </div>
                    <div class="col-md-3">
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
                    <div class="col-md-3">
                        <label class="form-label">Grado</label>
                        <select name="grado" class="form-select">
                            <option value="">Todos</option>
                            <?php foreach ($grados as $grado): ?>
                                <option value="<?= $grado['id'] ?>" <?= $filtroGrado == $grado['id'] ? 'selected' : '' ?>>
                                    <?= esc($grado['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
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
                <div class="task-card prioridad-<?= $tarea['prioridad'] ?>">
                    <div class="task-header">
                        <div>
                            <h3 class="task-title"><?= esc($tarea['titulo']) ?></h3>
                            <span class="badge-estado bg-<?= $tarea['estado'] == 'activa' ? 'success' : ($tarea['estado'] == 'vencida' ? 'danger' : 'secondary') ?>">
                                <?= ucfirst($tarea['estado']) ?>
                            </span>
                        </div>
                        <div class="task-actions">
                            <a href="<?= base_url('maestro/tareas/ver/' . $tarea['id']) ?>" class="btn-action btn-view" title="Ver detalles">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= base_url('maestro/tareas/editar/' . $tarea['id']) ?>" class="btn-action btn-edit" title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="confirmarEliminar(<?= $tarea['id'] ?>)" class="btn-action btn-delete" title="Eliminar">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>

                    <p class="text-muted"><?= esc(substr($tarea['descripcion'], 0, 150)) ?>...</p>

                    <div class="task-meta">
                        <span>
                            <i class="fas fa-calendar"></i>
                            <?= date('d/m/Y', strtotime($tarea['fecha_entrega'])) ?>
                        </span>
                        <span>
                            <i class="fas fa-book"></i>
                            <?= esc($tarea['materia']) ?>
                        </span>
                        <span>
                            <i class="fas fa-users"></i>
                            <?= esc($tarea['grado']) ?> - <?= esc($tarea['seccion']) ?>
                        </span>
                        <span>

                            <i class="fas fa-star"></i>
                            <?= $tarea['puntos'] ?> puntos
                        </span>
                    </div>

                    <div class="task-stats">
                        <div class="stat-item">
                            <span>Completadas:</span>
                            <strong><?= $tarea['completadas'] ?>/<?= $tarea['total_estudiantes'] ?></strong>
                            <div class="progress-mini">
                                <div class="progress-bar" style="width: <?= $tarea['total_estudiantes'] > 0 ? ($tarea['completadas']/$tarea['total_estudiantes']*100) : 0 ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No se encontraron tareas. ¡Crea tu primera tarea!
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmarEliminar(id) {
            if (confirm('¿Estás segura de eliminar esta tarea? Esta acción no se puede deshacer.')) {
                window.location.href = '<?= base_url('maestro/tareas/eliminar/') ?>' + id;
            }
        }
    </script>
</body>
</html>
