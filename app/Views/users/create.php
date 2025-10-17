<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Crear Usuario' ?></title>
    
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
            max-width: 800px;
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

        .form-control, .form-select {
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            padding: 0.75rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 10px;
            font-weight: 500;
            width: 100%;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="<?= base_url('users') ?>">
                <i class="fas fa-users me-2"></i>Gestión de Usuarios
            </a>
		<a href="<?= base_url('maestro/dashboard') ?>" class="btn btn-sm btn-light">
                <i class="fas fa-home me-2"></i>Inicio
            </a>
        </div>
    </nav>
        

    <div class="main-container">
        <div class="form-card">
            <h2><i class="fas fa-user-plus me-2"></i>Crear Nuevo Usuario</h2>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('users/store') ?>" method="POST">
                <?= csrf_field() ?>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nombre_completo" class="form-label">
                            <i class="fas fa-user me-2"></i>Nombre Completo *
                        </label>
                        <input type="text" class="form-control" id="nombre_completo" name="nombre_completo" 
                               value="<?= old('nombre_completo') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="correo" class="form-label">
                            <i class="fas fa-envelope me-2"></i>Correo Electrónico
                        </label>
                        <input type="email" class="form-control" id="correo" name="correo" 
                               value="<?= old('correo') ?>">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="usuario" class="form-label">
                            <i class="fas fa-user-circle me-2"></i>Usuario *
                        </label>
                        <input type="text" class="form-control" id="usuario" name="usuario" 
                               value="<?= old('usuario') ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock me-2"></i>Contraseña *
                        </label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="rol" class="form-label">
                            <i class="fas fa-user-tag me-2"></i>Rol *
                        </label>
                        <select class="form-select" id="rol" name="rol" required onchange="toggleEstudianteFields()">
                            <option value="">Seleccionar...</option>
                            <option value="maestro" <?= old('rol') == 'maestro' ? 'selected' : '' ?>>Maestro</option>
                            <option value="estudiante" <?= old('rol') == 'estudiante' ? 'selected' : '' ?>>Estudiante</option>
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="activo" class="form-label">
                            <i class="fas fa-check-circle me-2"></i>Estado
                        </label>
                        <div class="form-check form-switch mt-2">
                            <input class="form-check-input" type="checkbox" id="activo" name="activo" 
                                   value="1" <?= old('activo', 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="activo">
                                Activo
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Campos adicionales para estudiantes -->
                <div id="estudiante-fields" style="display: none;">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="grado_id" class="form-label">
                                <i class="fas fa-school me-2"></i>Grado
                            </label>
                            <select class="form-select" id="grado_id" name="grado_id">
                                <option value="">Seleccionar...</option>
                                <?php foreach ($grados as $grado): ?>
                                    <option value="<?= $grado['id'] ?>" <?= old('grado_id') == $grado['id'] ? 'selected' : '' ?>>
                                        <?= esc($grado['nombre']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="seccion" class="form-label">
                                <i class="fas fa-layer-group me-2"></i>Sección
                            </label>
                            <select class="form-select" id="seccion" name="seccion">
                                <option value="">Seleccionar...</option>
                                <option value="A" <?= old('seccion') == 'A' ? 'selected' : '' ?>>A</option>
                                <option value="B" <?= old('seccion') == 'B' ? 'selected' : '' ?>>B</option>
                                <option value="C" <?= old('seccion') == 'C' ? 'selected' : '' ?>>C</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6 mb-2">
                        <a href="<?= base_url('users') ?>" class="btn btn-secondary w-100">
                            <i class="fas fa-times me-2"></i>Cancelar
                        </a>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-save">
                            <i class="fas fa-save me-2"></i>Crear Usuario
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleEstudianteFields() {
            const rol = document.getElementById('rol').value;
            const estudianteFields = document.getElementById('estudiante-fields');
            
            if (rol === 'estudiante') {
                estudianteFields.style.display = 'block';
            } else {
                estudianteFields.style.display = 'none';
            }
        }

        // Ejecutar al cargar si ya hay un rol seleccionado
        document.addEventListener('DOMContentLoaded', function() {
            toggleEstudianteFields();
        });
    </script>
</body>
</html>
