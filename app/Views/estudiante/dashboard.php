<!DOCTYPE html>
<html lang="<?= session()->get('idioma') ?? 'es' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Estudiante' ?></title>
    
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

        .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .user-info {
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            color: #3498db;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            overflow: hidden;
            flex-shrink: 0;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .btn-logout {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            padding: 8px 20px;
        }

        .btn-logout:hover {
            background: rgba(255,255,255,0.3);
            color: white;
        }

        .lang-btn {
            background: rgba(255,255,255,0.2);
            color: white !important;
            border: 1px solid rgba(255,255,255,0.3);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            text-decoration: none;
            transition: all 0.3s;
        }

        .lang-btn:hover, .lang-btn.active {
            background: rgba(255,255,255,0.4);
        }

        .main-container {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        .welcome-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }

        .stat-card.primary .icon {
            background: linear-gradient(135deg, #3498db 0%, #2980b9 100%);
            color: white;
        }

        .stat-card.success .icon {
            background: linear-gradient(135deg, #2ecc71 0%, #27ae60 100%);
            color: white;
        }

        .stat-card.warning .icon {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
        }

        .stat-card.danger .icon {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .task-section {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .task-section h4 {
            color: #333;
            margin-bottom: 1.5rem;
        }

        .task-item {
            padding: 1.5rem;
            border-left: 4px solid #3498db;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .task-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .task-item.vencida {
            border-left-color: #e74c3c;
            background: #fee;
        }

        .task-item.proxima {
            border-left-color: #f39c12;
            background: #fff5e6;
        }

        .task-item h5 {
            margin: 0 0 0.5rem 0;
            color: #333;
        }

        .task-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: #666;
        }

        .btn-completar {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 8px;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .btn-completar:hover {
            background: #27ae60;
            color: white;
        }

        .badge-materia {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
        }

        .nav-link {
            color: white !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('estudiante/dashboard') ?>">
                <i class="fas fa-book-reader me-2"></i>
                <?= trans('my_tasks') ?>
            </a>
            <div class="d-flex gap-3 align-items-center">
                <a href="<?= base_url('auth/change-language/en') ?>" 
                   class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'en' ? 'active' : '' ?>">English</a>
                <a href="<?= base_url('auth/change-language/es') ?>" 
                   class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'es' ? 'active' : '' ?>">Español</a>
                
                <a href="<?= base_url('estudiante/mis-tareas') ?>" class="nav-link">
                    <i class="fas fa-list"></i> <?= trans('view_all') ?>
                </a>
                <a href="<?= base_url('profile') ?>" class="nav-link">
                    <i class="fas fa-user"></i> <?= trans('profile') ?>
                </a>
                <div class="user-info">
                    <div class="avatar">
                        <?php
                        $usuarioId = session()->get('usuario_id');
                        $usuarioModel = new \App\Models\UsuarioModel();
                        $usuarioActual = $usuarioModel->find($usuarioId);
                        
                        if ($usuarioActual && $usuarioActual['foto_perfil'] && file_exists(FCPATH . 'uploads/perfiles/' . $usuarioActual['foto_perfil'])): ?>
                            <img src="<?= base_url('uploads/perfiles/' . $usuarioActual['foto_perfil']) ?>" alt="Perfil">
                        <?php else: ?>
                            <?= strtoupper(substr($estudianteNombre ?? 'E', 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <div>
                        <div style="font-weight: 600;"><?= esc($estudianteNombre ?? 'Estudiante') ?></div>
                        <small style="opacity: 0.8;"><?= trans('student') ?></small>
                    </div>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt me-2"></i><?= trans('logout') ?>
                    </a>
                </div>
            </div>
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

        <div class="welcome-section">
            <h2><i class="fas fa-home me-2"></i><?= trans('welcome') ?>, <?= esc(explode(' ', $estudianteNombre ?? 'Estudiante')[0]) ?>!</h2>
            <p><?= trans('tasks_summary') ?>. <?= trans('no_pending') ?></p>
        </div>

        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3><?= count($tareasPendientes) ?></h3>
                <p><?= trans('pending_tasks') ?></p>
            </div>

            <div class="stat-card success">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3><?= count($tareasCompletadas) ?></h3>
                <p><?= trans('completed_tasks') ?></p>
            </div>

            <div class="stat-card warning">
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3><?= count($tareasProximas) ?></h3>
                <p><?= trans('upcoming_tasks') ?></p>
            </div>

            <div class="stat-card danger">
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3><?= count($tareasVencidas) ?></h3>
                <p><?= trans('overdue_tasks') ?></p>
            </div>
        </div>

        <?php if (!empty($tareasProximas)): ?>
        <div class="task-section">
            <h4><i class="fas fa-exclamation-circle me-2 text-warning"></i><?= trans('attention') ?></h4>
            <?php foreach ($tareasProximas as $tarea): ?>
                <div class="task-item proxima">
                    <h5><?= esc($tarea['titulo']) ?></h5>
                    <p class="mb-2"><?= esc(substr($tarea['descripcion'], 0, 100)) ?>...</p>
                    <div class="task-meta">
                        <span><i class="fas fa-calendar me-1"></i><?= date('d/m/Y', strtotime($tarea['fecha_entrega'])) ?></span>
                        <span><i class="fas fa-book me-1"></i><?= esc($tarea['materia_nombre']) ?></span>
                        <span class="badge-materia" style="background: <?= $tarea['materia_color'] ?>; color: white;">
                            <?= ucfirst($tarea['prioridad']) ?>
                        </span>
                    </div>
                    <?php if ($tarea['estado_entrega'] != 'completada'): ?>
                        <form action="<?= base_url('estudiante/tarea/marcar-completada/' . $tarea['id']) ?>" method="POST" style="display: inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-completar" onclick="return confirm('¿Marcar esta tarea como completada?')">
                                <i class="fas fa-check me-2"></i><?= trans('mark_completed') ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($tareasVencidas)): ?>
        <div class="task-section">
            <h4><i class="fas fa-times-circle me-2 text-danger"></i><?= trans('overdue_tasks') ?></h4>
            <?php foreach ($tareasVencidas as $tarea): ?>
                <div class="task-item vencida">
                    <h5><?= esc($tarea['titulo']) ?></h5>
                    <p class="mb-2"><?= esc(substr($tarea['descripcion'], 0, 100)) ?>...</p>
                    <div class="task-meta">
                        <span><i class="fas fa-calendar me-1"></i><?= date('d/m/Y', strtotime($tarea['fecha_entrega'])) ?></span>
                        <span><i class="fas fa-book me-1"></i><?= esc($tarea['materia_nombre']) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($tareasPendientes)): ?>
        <div class="task-section">
            <h4><i class="fas fa-list me-2"></i><?= trans('pending_tasks') ?></h4>
            <?php foreach (array_slice($tareasPendientes, 0, 5) as $tarea): ?>
                <div class="task-item">
                    <h5><?= esc($tarea['titulo']) ?></h5>
                    <p class="mb-2"><?= esc(substr($tarea['descripcion'], 0, 100)) ?>...</p>
                    <div class="task-meta">
                        <span><i class="fas fa-calendar me-1"></i><?= date('d/m/Y', strtotime($tarea['fecha_entrega'])) ?></span>
                        <span><i class="fas fa-book me-1"></i><?= esc($tarea['materia_nombre']) ?></span>
                    </div>
                    <?php if ($tarea['estado_entrega'] != 'completada'): ?>
                        <form action="<?= base_url('estudiante/tarea/marcar-completada/' . $tarea['id']) ?>" method="POST" style="display: inline;">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-completar" onclick="return confirm('¿Marcar esta tarea como completada?')">
                                <i class="fas fa-check me-2"></i><?= trans('mark_completed') ?>
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            
            <?php if (count($tareasPendientes) > 5): ?>
                <div class="text-center mt-3">
                    <a href="<?= base_url('estudiante/mis-tareas') ?>" class="btn btn-primary">
                        <?= trans('view_all_tasks') ?> (<?= count($tareasPendientes) ?>)
                    </a>
                </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($tareasPendientes) && empty($tareasVencidas) && empty($tareasProximas)): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle me-2"></i>
                <?= trans('no_pending') ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
