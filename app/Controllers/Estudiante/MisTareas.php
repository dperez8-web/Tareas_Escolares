<?php

namespace App\Controllers\Estudiante;

use App\Controllers\BaseController;
use App\Models\TareaModel;
use App\Models\EntregaModel;

class MisTareas extends BaseController
{
    protected $tareaModel;
    protected $entregaModel;
    protected $session;

    public function __construct()
    {
        $this->tareaModel = new TareaModel();
        $this->entregaModel = new EntregaModel();
        $this->session = session();
        helper(['form', 'url']);
    }

    /**
     * Listar todas las tareas del estudiante
     */
    public function index()
    {
        if ($this->session->get('rol') !== 'estudiante') {
            return redirect()->to('/auth/login');
        }

        $estudianteId = $this->session->get('usuario_id');

        // Obtener filtros
        $estado = $this->request->getGet('estado');
        $materia = $this->request->getGet('materia');

        $filtros = [];
        if ($estado) $filtros['estado_entrega'] = $estado;
        if ($materia) $filtros['materia_id'] = $materia;

        // Obtener tareas
        $tareas = $this->tareaModel->getTareasEstudiante($estudianteId, $filtros);

        // Obtener materias para filtro
        $db = \Config\Database::connect();
        $query = $db->query("
            SELECT DISTINCT m.id, m.nombre, m.color
            FROM materias m
            INNER JOIN tareas t ON t.materia_id = m.id
            INNER JOIN entregas e ON e.tarea_id = t.id
            WHERE e.estudiante_id = ?
            ORDER BY m.nombre
        ", [$estudianteId]);
        $materias = $query->getResultArray();

        $data = [
            'title' => 'Mis Tareas',
            'tareas' => $tareas,
            'materias' => $materias,
            'filtroEstado' => $estado,
            'filtroMateria' => $materia,
            'estudianteNombre' => $this->session->get('nombre_completo')
        ];

        return view('estudiante/mis_tareas', $data);
    }

    /**
     * Ver detalle de una tarea
     */
    public function ver($id)
    {
        if ($this->session->get('rol') !== 'estudiante') {
            return redirect()->to('/auth/login');
        }

        $estudianteId = $this->session->get('usuario_id');

        // Obtener tarea
        $tarea = $this->tareaModel->getTareaDetalle($id);

        if (!$tarea) {
            return redirect()->to('/estudiante/mis-tareas')
                ->with('error', 'Tarea no encontrada');
        }

        // Obtener entrega del estudiante
        $entrega = $this->entregaModel->where([
            'tarea_id' => $id,
            'estudiante_id' => $estudianteId
        ])->first();

        $data = [
            'title' => 'Detalle de Tarea',
            'tarea' => $tarea,
            'entrega' => $entrega,
            'estudianteNombre' => $this->session->get('nombre_completo')
        ];

        return view('estudiante/tarea_detalle', $data);
    }

    /**
     * Marcar tarea como completada
     */
    public function marcarCompletada($tareaId)
    {
        if ($this->session->get('rol') !== 'estudiante') {
            return redirect()->to('/auth/login');
        }

        $estudianteId = $this->session->get('usuario_id');

        // Verificar que la tarea existe
        $tarea = $this->tareaModel->find($tareaId);
        if (!$tarea) {
            return redirect()->back()->with('error', 'Tarea no encontrada');
        }

        // Obtener entrega
        $entrega = $this->entregaModel->where([
            'tarea_id' => $tareaId,
            'estudiante_id' => $estudianteId
        ])->first();

        if (!$entrega) {
            return redirect()->back()->with('error', 'No tienes asignada esta tarea');
        }

        // Marcar como completada
        $observaciones = $this->request->getPost('observaciones');
        
        $resultado = $this->entregaModel->marcarCompletada(
            $tareaId,
            $estudianteId,
            $observaciones
        );

        if ($resultado) {
            return redirect()->to('/estudiante/dashboard')
                ->with('success', '¡Tarea marcada como completada!');
        }

        return redirect()->back()
            ->with('error', 'Error al marcar la tarea como completada');
    }
}
