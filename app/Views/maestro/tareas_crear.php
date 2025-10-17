<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Crear Tarea' ?></title>
    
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
            max-width: 1000px;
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

        .form-label {
            font-weight: 500;
            color: #555;
            margin-bottom: 0.5rem;
        }

        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.75rem;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-guardar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            width: 100%;
            transition: transform 0.3s;
        }

        .btn-guardar:hover {
            transform: translateY(-2px);
            color: white;
        }

        .btn-cancelar {
            background: #e0e0e0;
            color: #666;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            width: 100%;
        }

        .priority-selector {
            display: flex;
            gap: 1rem;
        }

        .priority-option {
            flex: 1;
            text-align: center;
        }

        .priority-option input[type="radio"] {
            display: none;
        }

        .priority-option label {
            display: block;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
        }

        .priority-option input[type="radio"]:checked + label {
            border-color: #667eea;
            background: #f8f9ff;
        }

        .priority-option.alta label {
            border-color: #e74c3c;
        }

        .priority-option.alta input[type="radio"]:checked + label {
            border-color: #e74c3c;
            background: #fee;
        }

        .priority-option.media label {
            border-color: #f39c12;
        }

        .priority-option.media input[type="radio"]:checked + label {
            border-color: #f39c12;
            background: #fff5e6;
        }

        .priority-option.baja label {
            border-color: #3498db;
        }

        .priority-option.baja input[type="radio"]:checked + label {
            border-color: #3498db;
            background: #e6f2ff;
        }

        .section-divider {
            margin: 2rem 0;
            border-top: 1px solid #e0e0e0;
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
        </div>
    </nav>

    <div class="main-container">
        <div class="form-card">
            <h2>
                <i class="fas fa-<?= isset($tarea) ? 'edit' : 'plus-circle' ?> me-2"></i>
                <?= isset($tarea) ? 'Editar Tarea' : 'Crear Nueva Tarea' ?>
            </h2>

            <!-- Mensajes de Error -->
            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Formulario -->
            <form action="<?= isset($tarea) ? base_url('maestro/tareas/actualizar/' . $tarea['id']) : base_url('maestro/tareas/guardar') ?>" method="POST">
                <?= csrf_field() ?>

                <!-- Título -->
                <div class="mb-3">
                    <label for="titulo" class="form-label">
                        <i class="fas fa-heading me-1"></i>Título de la Tarea *
                    </label>
                    <input 
                        type="text" 
                        class="form-control" 
                        id="titulo" 
                        name="titulo" 
                        value="<?= old('titulo', $tarea['titulo'] ?? '') ?>"
                        required
                        placeholder="Ej: Resolver ejercicios de matemáticas"
                    >
                </div>

                <!-- Descripción -->
                <div class="mb-3">
                    <label for="descripcion" class="form-label">
                        <i class="fas fa-align-left me-1"></i>Descripción *
                    </label>
                    <textarea 
                        class="form-control" 
                        id="descripcion" 
                        name="descripcion" 
                        rows="4"
                        required
                        placeholder="Describe detalladamente la tarea..."
                    ><?= old('descripcion', $tarea['descripcion'] ?? '') ?></textarea>
                </div>

                <div class="row">
                    <!-- Materia -->
                    <div class="col-md-6 mb-3">
                        <label for="materia_id" class="form-label">
                            <i class="fas fa-book me-1"></i>Materia *
                        </label>
                        <select class="form-select" id="materia_id" name="materia_id" required>
                            <option value="">Seleccionar materia</option>
                            <?php foreach ($materias as $materia): ?>
                                <option value="<?= $materia['id'] ?>" 
                                    <?= old('materia_id', $tarea['materia_id'] ?? '') == $materia['id'] ? 'selected' : '' ?>>
                                    <?= esc($materia['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Grado -->
                    <div class="col-md-6 mb-3">
                        <label for="grado_id" class="form-label">
                            <i class="fas fa-users me-1"></i>Grado *
                        </label>
                        <select class="form-select" id="grado_id" name="grado_id" required>
                            <option value="">Seleccionar grado</option>
                            <?php foreach ($grados as $grado): ?>
                                <option value="<?= $grado['id'] ?>" 
                                    <?= old('grado_id', $tarea['grado_id'] ?? '') == $grado['id'] ? 'selected' : '' ?>>
                                    <?= esc($grado['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <!-- Sección -->
                    <div class="col-md-4 mb-3">
                        <label for="seccion" class="form-label">
                            <i class="fas fa-layer-group me-1"></i>Sección *
                        </label>
                        <select class="form-select" id="seccion" name="seccion" required>
                            <option value="">Seleccionar</option>
                            <option value="A" <?= old('seccion', $tarea['seccion'] ?? '') == 'A' ? 'selected' : '' ?>>A</option>
                            <option value="B" <?= old('seccion', $tarea['seccion'] ?? '') == 'B' ? 'selected' : '' ?>>B</option>
                            <option value="C" <?= old('seccion', $tarea['seccion'] ?? '') == 'C' ? 'selected' : '' ?>>C</option>
                        </select>
                    </div>

                    <!-- Fecha de Entrega -->
                    <div class="col-md-4 mb-3">
                        <label for="fecha_entrega" class="form-label">
                            <i class="fas fa-calendar me-1"></i>Fecha de Entrega *
                        </label>
                        <input 
                            type="date" 
                            class="form-control" 
                            id="fecha_entrega" 
                            name="fecha_entrega" 
                            value="<?= old('fecha_entrega', $tarea['fecha_entrega'] ?? '') ?>"
                            min="<?= date('Y-m-d') ?>"
                            required
                        >
                    </div>

                    <!-- Puntos -->
                    <div class="col-md-4 mb-3">
                        <label for="puntos" class="form-label">
                            <i class="fas fa-star me-1"></i>Puntos
                        </label>
                        <input 
                            type="number" 
                            class="form-control" 
                            id="puntos" 
                            name="puntos" 
                            value="<?= old('puntos', $tarea['puntos'] ?? '100') ?>"
                            min="0"
                            max="100"
                        >
                    </div>
                </div>

                <!-- Prioridad -->
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-exclamation-circle me-1"></i>Prioridad *
                    </label>
                    <div class="priority-selector">
                        <div class="priority-option baja">
                            <input type="radio" id="prioridad_baja" name="prioridad" value="baja" 
                                <?= old('prioridad', $tarea['prioridad'] ?? 'media') == 'baja' ? 'checked' : '' ?>>
                            <label for="prioridad_baja">
                                <i class="fas fa-info-circle fa-2x mb-2"></i>
                                <div>Baja</div>
                            </label>
                        </div>
                        <div class="priority-option media">
                            <input type="radio" id="prioridad_media" name="prioridad" value="media" 
                                <?= old('prioridad', $tarea['prioridad'] ?? 'media') == 'media' ? 'checked' : '' ?>>
                            <label for="prioridad_media">
                                <i class="fas fa-exclamation-circle fa-2x mb-2"></i>
                                <div>Media</div>
                            </label>
                        </div>
                        <div class="priority-option alta">
                            <input type="radio" id="prioridad_alta" name="prioridad" value="alta" 
                                <?= old('prioridad', $tarea['prioridad'] ?? 'media') == 'alta' ? 'checked' : '' ?>>
                            <label for="prioridad_alta">
                                <i class="fas fa-exclamation-triangle fa-2x mb-2"></i>
                                <div>Alta</div>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Instrucciones Especiales -->
                <div class="mb-4">
                    <label for="instrucciones_especiales" class="form-label">
                        <i class="fas fa-info-circle me-1"></i>Instrucciones Especiales (Opcional)
                    </label>
                    <textarea 
                        class="form-control" 
                        id="instrucciones_especiales" 
                        name="instrucciones_especiales" 
                        rows="3"
                        placeholder="Agrega instrucciones adicionales si es necesario..."
                    ><?= old('instrucciones_especiales', $tarea['instrucciones_especiales'] ?? '') ?></textarea>
                </div>

                <div class="section-divider"></div>

                <!-- Botones -->
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <a href="<?= base_url('maestro/tareas') ?>" class="btn btn-cancelar">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-guardar">
                            <i class="fas fa-save me-2"></i>
                            <?= isset($tarea) ? 'Actualizar Tarea' : 'Crear Tarea' ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
