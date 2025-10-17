<?php

namespace App\Controllers\Maestro;

use App\Controllers\BaseController;
use App\Models\TareaModel;
use App\Models\EntregaModel;
use App\Models\GradoModel;
use App\Models\MateriaModel;
use App\Models\NotificacionModel;

class Tareas extends BaseController
{
    protected $tareaModel;
    protected $entregaModel;
    protected $gradoModel;
    protected $materiaModel;
    protected $notificacionModel;
    protected $session;

    public function __construct()
    {
        $this->tareaModel = new TareaModel();
        $this->entregaModel = new EntregaModel();
        $this->gradoModel = new GradoModel();
        $this->materiaModel = new MateriaModel();
        $this->notificacionModel = new NotificacionModel();
        $this->session = session();
        helper(['form', 'url']);
    }

    /**
     * Listar todas las tareas del maestro
     */
    public function index()
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $maestroId = $this->session->get('usuario_id');

	// Búsqueda
        $search = $this->request->getGet('search');
        if ($search) {
            $filtros['search'] = $search;
        }


        // Obtener filtros
        $estado = $this->request->getGet('estado');
        $materia = $this->request->getGet('materia');
        $grado = $this->request->getGet('grado');

        $filtros = ['maestro_id' => $maestroId];
        
        if ($estado) $filtros['estado'] = $estado;
        if ($materia) $filtros['materia_id'] = $materia;
        if ($grado) $filtros['grado_id'] = $grado;

        // Obtener tareas
        $tareas = $this->tareaModel->getTareasCompletas($filtros);

        // Obtener datos para filtros
        $materias = $this->materiaModel->getMateriasActivas();
        $grados = $this->gradoModel->getGradosActivos();

        $data = [
            'title' => 'Gestión de Tareas',
            'tareas' => $tareas,
            'materias' => $materias,
            'grados' => $grados,
            'filtroEstado' => $estado,
            'filtroMateria' => $materia,
            'filtroGrado' => $grado
        ];

        return view('maestro/tareas_lista', $data);
    }

    /**
     * Mostrar formulario para crear tarea
     */
    public function crear()
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Crear Nueva Tarea',
            'materias' => $this->materiaModel->getMateriasActivas(),
            'grados' => $this->gradoModel->getGradosActivos(),
            'validation' => \Config\Services::validation()
        ];

        return view('maestro/tareas_crear', $data);
    }

    /**
     * Guardar nueva tarea
     */
    public function guardar()
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        // Validación
        $rules = [
            'titulo' => 'required|min_length[3]|max_length[200]',
            'descripcion' => 'required|min_length[10]',
            'materia_id' => 'required|integer',
            'grado_id' => 'required|integer',
            'seccion' => 'required',
            'fecha_entrega' => 'required|valid_date',
            'prioridad' => 'required|in_list[baja,media,alta]',
            'puntos' => 'permit_empty|integer'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $maestroId = $this->session->get('usuario_id');

        // Preparar datos
        $data = [
            'titulo' => $this->request->getPost('titulo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'materia_id' => $this->request->getPost('materia_id'),
            'grado_id' => $this->request->getPost('grado_id'),
            'seccion' => $this->request->getPost('seccion'),
            'maestro_id' => $maestroId,
            'fecha_asignacion' => date('Y-m-d'),
            'fecha_entrega' => $this->request->getPost('fecha_entrega'),
            'prioridad' => $this->request->getPost('prioridad'),
            'puntos' => $this->request->getPost('puntos') ?: 100,
            'instrucciones_especiales' => $this->request->getPost('instrucciones_especiales'),
            'estado' => 'activa'
        ];

        // Guardar tarea
        $tareaId = $this->tareaModel->insert($data);

        if ($tareaId) {
            // Crear entregas para estudiantes
            $this->entregaModel->crearEntregasParaTarea(
                $tareaId,
                $data['grado_id'],
                $data['seccion']
            );

            // Crear notificaciones
            $this->notificacionModel->notificarNuevaTarea(
                $tareaId,
                $data['grado_id'],
                $data['seccion']
            );

            return redirect()->to('/maestro/tareas')
                ->with('success', 'Tarea creada exitosamente');
        }

        return redirect()->back()->withInput()
            ->with('error', 'Error al crear la tarea');
    }

    /**
     * Editar tarea
     */
    public function editar($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $tarea = $this->tareaModel->find($id);

        if (!$tarea || $tarea['maestro_id'] != $this->session->get('usuario_id')) {
            return redirect()->to('/maestro/tareas')
                ->with('error', 'Tarea no encontrada');
        }

        $data = [
            'title' => 'Editar Tarea',
            'tarea' => $tarea,
            'materias' => $this->materiaModel->getMateriasActivas(),
            'grados' => $this->gradoModel->getGradosActivos(),
            'validation' => \Config\Services::validation()
        ];

        return view('maestro/tareas_crear', $data);
    }

    /**
     * Actualizar tarea
     */
    public function actualizar($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $tarea = $this->tareaModel->find($id);

        if (!$tarea || $tarea['maestro_id'] != $this->session->get('usuario_id')) {
            return redirect()->to('/maestro/tareas')
                ->with('error', 'Tarea no encontrada');
        }

        // Validación
        $rules = [
            'titulo' => 'required|min_length[3]|max_length[200]',
            'descripcion' => 'required|min_length[10]',
            'fecha_entrega' => 'required|valid_date',
            'prioridad' => 'required|in_list[baja,media,alta]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Actualizar datos
        $data = [
            'titulo' => $this->request->getPost('titulo'),
            'descripcion' => $this->request->getPost('descripcion'),
            'fecha_entrega' => $this->request->getPost('fecha_entrega'),
            'prioridad' => $this->request->getPost('prioridad'),
            'puntos' => $this->request->getPost('puntos') ?: 100,
            'instrucciones_especiales' => $this->request->getPost('instrucciones_especiales')
        ];

        if ($this->tareaModel->update($id, $data)) {
            return redirect()->to('/maestro/tareas')
                ->with('success', 'Tarea actualizada exitosamente');
        }

        return redirect()->back()->withInput()
            ->with('error', 'Error al actualizar la tarea');
    }

    /**
     * Eliminar tarea
     */
    public function eliminar($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $tarea = $this->tareaModel->find($id);

        if (!$tarea || $tarea['maestro_id'] != $this->session->get('usuario_id')) {
            return redirect()->to('/maestro/tareas')
                ->with('error', 'Tarea no encontrada');
        }

        if ($this->tareaModel->delete($id)) {
            return redirect()->to('/maestro/tareas')
                ->with('success', 'Tarea eliminada exitosamente');
        }

        return redirect()->to('/maestro/tareas')
            ->with('error', 'Error al eliminar la tarea');
    }

    /**
     * Ver detalles de tarea y entregas
     */
    public function ver($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $tarea = $this->tareaModel->getTareaDetalle($id);

        if (!$tarea || $tarea['maestro_id'] != $this->session->get('usuario_id')) {
            return redirect()->to('/maestro/tareas')
                ->with('error', 'Tarea no encontrada');
        }

        $entregas = $this->entregaModel->getEntregasPorTarea($id);

        $data = [
            'title' => 'Detalles de Tarea',
            'tarea' => $tarea,
            'entregas' => $entregas
        ];

        return view('maestro/tareas_ver', $data);
    }
}

