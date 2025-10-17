<!DOCTYPE html>
<html lang="<?= session()->get('idioma') ?? 'es' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard Maestro' ?></title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
        }

        .navbar-custom {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 600;
            font-size: 1.5rem;
        }

        .navbar-brand i {
            margin-right: 10px;
        }

        .user-info {
            color: white;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-info .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            color: #667eea;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            overflow: hidden;
            flex-shrink: 0;
        }

        .user-info .avatar img {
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
            transition: all 0.3s;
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

        .welcome-section h2 {
            color: #333;
            margin-bottom: 0.5rem;
        }

        .welcome-section p {
            color: #666;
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
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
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

        .stat-card p {
            color: #666;
            margin: 0;
        }

        .quick-actions {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .quick-actions h4 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        .action-buttons {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .action-btn {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            background: white;
            color: #333;
            text-decoration: none;
            transition: all 0.3s;
        }

        .action-btn:hover {
            border-color: #667eea;
            background: #f8f9ff;
            color: #667eea;
            transform: translateX(5px);
        }

        .action-btn i {
            font-size: 1.5rem;
        }

        .recent-tasks {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .recent-tasks h4 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        .task-item {
            padding: 1rem;
            border-left: 4px solid #667eea;
            background: #f8f9fa;
            border-radius: 8px;
            margin-bottom: 1rem;
            transition: all 0.3s;
        }

        .task-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }

        .task-item h5 {
            margin: 0 0 0.5rem 0;
            color: #333;
            font-size: 1rem;
        }

        .task-item p {
            margin: 0;
            color: #666;
            font-size: 0.9rem;
        }

        .task-meta {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
            font-size: 0.85rem;
        }

        .badge-custom {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 1rem 1.5rem;
        }

        @media (max-width: 768px) {
            .main-container {
                padding: 1rem;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('maestro/dashboard') ?>">
                <i class="fas fa-graduation-cap"></i>
                <?= trans('home') ?>
            </a>
            <div class="user-info">
                <a href="<?= base_url('auth/change-language/en') ?>" 
                   class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'en' ? 'active' : '' ?>">English</a>
                <a href="<?= base_url('auth/change-language/es') ?>" 
                   class="lang-btn <?= (session()->get('idioma') ?? 'es') == 'es' ? 'active' : '' ?>">Español</a>
                
                <div class="avatar">
                    <?php
                    $usuarioId = session()->get('usuario_id');
                    $usuarioModel = new \App\Models\UsuarioModel();
                    $usuarioActual = $usuarioModel->find($usuarioId);
                    
                    if ($usuarioActual && $usuarioActual['foto_perfil'] && file_exists(FCPATH . 'uploads/perfiles/' . $usuarioActual['foto_perfil'])): ?>
                        <img src="<?= base_url('uploads/perfiles/' . $usuarioActual['foto_perfil']) ?>" alt="Perfil">
                    <?php else: ?>
                        <?= strtoupper(substr($maestroNombre ?? 'M', 0, 1)) ?>
                    <?php endif; ?>
                </div>
                <div>
                    <div style="font-weight: 600;"><?= esc($maestroNombre ?? 'Maestro') ?></div>
                    <small style="opacity: 0.8;"><?= trans('teacher') ?></small>
                </div>
                
                <div class="d-flex gap-2">
                    <a href="<?= base_url('profile') ?>" class="btn btn-sm btn-light" title="<?= trans('profile') ?>">
                        <i class="fas fa-user"></i> <?= trans('profile') ?>
                    </a>
                    <a href="<?= base_url('users') ?>" class="btn btn-sm btn-light" title="<?= trans('users') ?>">
                        <i class="fas fa-users"></i> <?= trans('users') ?>
                    </a>
                    <a href="<?= base_url('auth/logout') ?>" class="btn btn-logout">
                        <i class="fas fa-sign-out-alt me-2"></i><?= trans('logout') ?>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="welcome-section">
            <h2><i class="fas fa-home me-2"></i><?= trans('welcome') ?>, <?= esc($maestroNombre ?? 'Maestra') ?>!</h2>
            <p><?= trans('today_is') ?> <?= date('l, d \d\e F \d\e Y') ?>. <?= trans('tasks_summary') ?>.</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card primary">
                <div class="icon">
                    <i class="fas fa-tasks"></i>
                </div>
                <h3><?= $estadisticas['tareas']['activas'] ?? 0 ?></h3>
                <p><?= trans('active_tasks') ?></p>
            </div>

            <div class="stat-card success">
                <div class="icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3><?= $estadisticas['tasa_cumplimiento'] ?? 0 ?>%</h3>
                <p><?= trans('completion_rate') ?></p>
            </div>

            <div class="stat-card warning">
                <div class="icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3><?= $estadisticas['tareas_hoy'] ?? 0 ?></h3>
                <p><?= trans('tasks_today') ?></p>
            </div>

            <div class="stat-card danger">
                <div class="icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <h3><?= $estadisticas['tareas']['vencidas'] ?? 0 ?></h3>
                <p><?= trans('overdue_tasks') ?></p>
            </div>
        </div>

        <div class="quick-actions">
            <h4><i class="fas fa-bolt me-2"></i><?= trans('quick_actions') ?></h4>
            <div class="action-buttons">
                <a href="<?= base_url('maestro/tareas/crear') ?>" class="action-btn">
                    <i class="fas fa-plus-circle"></i>
                    <span><?= trans('new_task') ?></span>
                </a>
                <a href="<?= base_url('maestro/tareas') ?>" class="action-btn">
                    <i class="fas fa-list"></i>
                    <span><?= trans('view_all_tasks') ?></span>
                </a>
                <a href="<?= base_url('maestro/reportes') ?>" class="action-btn">
                    <i class="fas fa-chart-bar"></i>
                    <span><?= trans('reports') ?></span>
                </a>
            </div>
        </div>

        <div class="recent-tasks">
            <h4><i class="fas fa-history me-2"></i><?= trans('recent_tasks') ?></h4>
            
            <?php if (!empty($tareasRecientes)): ?>
                <?php foreach ($tareasRecientes as $tarea): ?>
                    <div class="task-item">
                        <h5><?= esc($tarea['titulo']) ?></h5>
                        <p><?= esc(substr($tarea['descripcion'], 0, 100)) ?>...</p>
                        <div class="task-meta">
                            <span><i class="fas fa-calendar me-1"></i><?= date('d/m/Y', strtotime($tarea['fecha_entrega'])) ?></span>
                            <span><i class="fas fa-book me-1"></i><?= esc($tarea['materia_nombre'] ?? $tarea['materia'] ?? 'Sin materia') ?></span>
                            <span><i class="fas fa-users me-1"></i><?= esc($tarea['grado_nombre'] ?? $tarea['grado'] ?? 'Sin grado') ?> - <?= esc($tarea['seccion']) ?></span>
                            <span class="badge-custom bg-<?= $tarea['prioridad'] == 'alta' ? 'danger' : ($tarea['prioridad'] == 'media' ? 'warning' : 'info') ?>">
                                <?= ucfirst($tarea['prioridad']) ?>
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <?= trans('no_recent_tasks') ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
