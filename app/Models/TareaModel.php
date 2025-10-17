<?php

namespace App\Models;

use CodeIgniter\Model;

class TareaModel extends Model
{
    protected $table = 'tareas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'titulo',
        'descripcion',
        'materia_id',
        'grado_id',
        'seccion',
        'maestro_id',
        'fecha_asignacion',
        'fecha_entrega',
        'hora_entrega',
        'prioridad',
        'estado',
        'puntos',
        'archivo_adjunto',
        'instrucciones_especiales',
        'permitir_entrega_tardia'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'fecha_creacion';
    protected $updatedField = 'fecha_actualizacion';

    // Validation
    protected $validationRules = [
        'titulo' => 'required|min_length[3]|max_length[200]',
        'descripcion' => 'required|min_length[10]',
        'grado_id' => 'required|integer',
        'maestro_id' => 'required|integer',
        'fecha_asignacion' => 'required|valid_date',
        'fecha_entrega' => 'required|valid_date',
        'prioridad' => 'permit_empty|in_list[baja,media,alta]',
        'estado' => 'permit_empty|in_list[borrador,activa,vencida,completada,cancelada]',
        'puntos' => 'permit_empty|integer|greater_than[0]'
    ];

    protected $validationMessages = [
        'titulo' => [
            'required' => 'El título es obligatorio',
            'min_length' => 'El título debe tener al menos 3 caracteres',
            'max_length' => 'El título no puede exceder 200 caracteres'
        ],
        'descripcion' => [
            'required' => 'La descripción es obligatoria',
            'min_length' => 'La descripción debe tener al menos 10 caracteres'
        ],
        'grado_id' => [
            'required' => 'Debe seleccionar un grado',
            'integer' => 'El grado debe ser un número válido'
        ],
        'fecha_asignacion' => [
            'required' => 'La fecha de asignación es obligatoria',
            'valid_date' => 'Debe proporcionar una fecha válida'
        ],
        'fecha_entrega' => [
            'required' => 'La fecha de entrega es obligatoria',
            'valid_date' => 'Debe proporcionar una fecha válida'
        ]
    ];

    protected $skipValidation = false;

    /**
     * Obtener tareas con información completa
     */
    public function getTareasCompletas($filtros = [])
    {
        $builder = $this->select('
                tareas.*,
                COALESCE(materias.nombre, "Sin materia") as materia_nombre,
          	COALESCE(materias.nombre, "Sin materia") as materia,
            	COALESCE(materias.color, "#999999") as materia_color,
            	COALESCE(grados.nombre, "Sin grado") as grado_nombre,
            	COALESCE(grados.nombre, "Sin grado") as grado,
            	COALESCE(usuarios.nombre_completo, "Sin maestro") as maestro_nombre,
            	(SELECT COUNT(*) FROM entregas WHERE entregas.tarea_id = tareas.id) as total_estudiantes,
            	(SELECT COUNT(*) FROM entregas WHERE entregas.tarea_id = tareas.id AND entregas.estado = "completada") as completadas
            ')
            ->join('materias', 'materias.id = tareas.materia_id', 'left')
            ->join('grados', 'grados.id = tareas.grado_id', 'left')
            ->join('usuarios', 'usuarios.id = tareas.maestro_id', 'left');

        // Aplicar filtros
        if (isset($filtros['maestro_id'])) {
        $builder->where('tareas.maestro_id', $filtros['maestro_id']);
    }

    if (isset($filtros['grado_id'])) {
        $builder->where('tareas.grado_id', $filtros['grado_id']);
    }

    if (isset($filtros['seccion'])) {
        $builder->where('tareas.seccion', $filtros['seccion']);
    }

    if (isset($filtros['estado'])) {
        $builder->where('tareas.estado', $filtros['estado']);
    }

    if (isset($filtros['materia_id'])) {
        $builder->where('tareas.materia_id', $filtros['materia_id']);
    }

    if (isset($filtros['fecha_desde'])) {
        $builder->where('tareas.fecha_entrega >=', $filtros['fecha_desde']);
    }

    if (isset($filtros['fecha_hasta'])) {
        $builder->where('tareas.fecha_entrega <=', $filtros['fecha_hasta']);
    }

    if (isset($filtros['search']) && !empty($filtros['search'])) {
            $builder->groupStart()
                ->like('tareas.titulo', $filtros['search'])
                ->orLike('tareas.descripcion', $filtros['search'])
                ->orLike('materias.nombre', $filtros['search'])
            ->groupEnd();
    }



    return $builder->orderBy('tareas.fecha_entrega', 'DESC')
        ->findAll();
}

    /**
     * Obtener tarea con detalles completos
     */
    public function getTareaDetalle($id)
    {
        return $this->select('
                tareas.*,
                materias.nombre as materia_nombre,
                materias.color as materia_color,
                grados.nombre as grado_nombre,
                usuarios.nombre_completo as maestro_nombre,
                usuarios.correo as maestro_correo
            ')
            ->join('materias', 'materias.id = tareas.materia_id', 'left')
            ->join('grados', 'grados.id = tareas.grado_id', 'left')
            ->join('usuarios', 'usuarios.id = tareas.maestro_id', 'left')
            ->where('tareas.id', $id)
            ->first();
    }

    /**
     * Obtener tareas del estudiante
     */
    public function getTareasEstudiante($estudianteId, $filtros = [])
    {
        $db = \Config\Database::connect();
        
        $sql = "SELECT 
                    t.*,
                    m.nombre as materia_nombre,
                    m.color as materia_color,
                    g.nombre as grado_nombre,
                    u.nombre_completo as maestro_nombre,
                    e.estado as estado_entrega,
                    e.fecha_marcado_completada,
                    e.calificacion,
                    e.observaciones_maestro,
                    e.entrega_tardia
                FROM tareas t
                LEFT JOIN materias m ON m.id = t.materia_id
                LEFT JOIN grados g ON g.id = t.grado_id
                LEFT JOIN usuarios u ON u.id = t.maestro_id
                LEFT JOIN entregas e ON e.tarea_id = t.id AND e.estudiante_id = ?
                WHERE t.estado IN ('activa', 'vencida')";

        $params = [$estudianteId];

        // Filtros adicionales
        if (isset($filtros['estado_entrega'])) {
            $sql .= " AND e.estado = ?";
            $params[] = $filtros['estado_entrega'];
        }

        if (isset($filtros['materia_id'])) {
            $sql .= " AND t.materia_id = ?";
            $params[] = $filtros['materia_id'];
        }

        if (isset($filtros['prioridad'])) {
            $sql .= " AND t.prioridad = ?";
            $params[] = $filtros['prioridad'];
        }

        $sql .= " ORDER BY t.fecha_entrega ASC";

        $query = $db->query($sql, $params);
        return $query->getResultArray();
    }

    /**
     * Obtener tareas próximas a vencer (para recordatorios)
     */
    public function getTareasProximasVencer($dias = 2)
    {
        $fechaLimite = date('Y-m-d', strtotime("+{$dias} days"));
        
        return $this->select('tareas.*, grados.nombre as grado_nombre, materias.nombre as materia_nombre')
            ->join('grados', 'grados.id = tareas.grado_id', 'left')
            ->join('materias', 'materias.id = tareas.materia_id', 'left')
            ->where('tareas.estado', 'activa')
            ->where('tareas.fecha_entrega <=', $fechaLimite)
            ->where('tareas.fecha_entrega >=', date('Y-m-d'))
            ->orderBy('tareas.fecha_entrega', 'ASC')
            ->findAll();
    }

    /**
     * Obtener tareas vencidas que necesitan actualización de estado
     */
    public function getTareasVencidas()
    {
        return $this->where('estado', 'activa')
            ->where('fecha_entrega <', date('Y-m-d'))
            ->findAll();
    }

    /**
     * Actualizar estado de tareas vencidas
     */
    public function actualizarTareasVencidas()
    {
        return $this->where('estado', 'activa')
            ->where('fecha_entrega <', date('Y-m-d'))
            ->set(['estado' => 'vencida'])
            ->update();
    }

    /**
     * Obtener estadísticas de tareas
     */
    public function getEstadisticas($maestroId = null)
    {
        $builder = $this->builder();

        if ($maestroId) {
            $builder->where('maestro_id', $maestroId);
        }

        $stats = [
            'total' => $builder->countAllResults(false),
            'activas' => $builder->where('estado', 'activa')->countAllResults(false),
            'vencidas' => $builder->where('estado', 'vencida')->countAllResults(false),
            'completadas' => $builder->where('estado', 'completada')->countAllResults(false),
            'borradores' => $builder->where('estado', 'borrador')->countAllResults(false)
        ];

        return $stats;
    }

    /**
     * Obtener carga académica por grado
     */
    public function getCargaAcademicaPorGrado($gradoId, $seccion = null)
    {
        $db = \Config\Database::connect();
        
        $sql = "SELECT 
                    DATE_FORMAT(fecha_entrega, '%Y-%m-%d') as fecha,
                    COUNT(*) as cantidad_tareas,
                    GROUP_CONCAT(titulo SEPARATOR ' | ') as tareas
                FROM tareas
                WHERE grado_id = ?
                AND estado IN ('activa', 'vencida')";

        $params = [$gradoId];

        if ($seccion) {
            $sql .= " AND seccion = ?";
            $params[] = $seccion;
        }

        $sql .= " GROUP BY fecha
                  ORDER BY fecha ASC";

        $query = $db->query($sql, $params);
        return $query->getResultArray();
    }

    /**
     * Obtener tareas por materia
     */
    public function getTareasPorMateria($filtros = [])
    {
        $db = \Config\Database::connect();
        
        $sql = "SELECT 
                    m.nombre as materia,
                    m.color,
                    COUNT(t.id) as total_tareas,
                    SUM(CASE WHEN t.estado = 'activa' THEN 1 ELSE 0 END) as activas,
                    SUM(CASE WHEN t.estado = 'completada' THEN 1 ELSE 0 END) as completadas
                FROM tareas t
                LEFT JOIN materias m ON m.id = t.materia_id
                WHERE 1=1";

        $params = [];

        if (isset($filtros['maestro_id'])) {
            $sql .= " AND t.maestro_id = ?";
            $params[] = $filtros['maestro_id'];
        }

        if (isset($filtros['fecha_desde'])) {
            $sql .= " AND t.fecha_entrega >= ?";
            $params[] = $filtros['fecha_desde'];
        }

        if (isset($filtros['fecha_hasta'])) {
            $sql .= " AND t.fecha_entrega <= ?";
            $params[] = $filtros['fecha_hasta'];
        }

        $sql .= " GROUP BY m.id, m.nombre, m.color
                  ORDER BY total_tareas DESC";

        $query = $db->query($sql, $params);
        return $query->getResultArray();
    }

    /**
     * Buscar tareas
     */
    public function buscarTareas($termino, $filtros = [])
    {
        $builder = $this->select('
                tareas.*,
                materias.nombre as materia_nombre,
                grados.nombre as grado_nombre
            ')
            ->join('materias', 'materias.id = tareas.materia_id', 'left')
            ->join('grados', 'grados.id = tareas.grado_id', 'left')
            ->groupStart()
                ->like('tareas.titulo', $termino)
                ->orLike('tareas.descripcion', $termino)
            ->groupEnd();

        if (isset($filtros['maestro_id'])) {
            $builder->where('tareas.maestro_id', $filtros['maestro_id']);
        }

        if (isset($filtros['estado'])) {
            $builder->where('tareas.estado', $filtros['estado']);
        }

        return $builder->orderBy('tareas.fecha_entrega', 'DESC')
            ->findAll();
    }

    /**
     * Duplicar tarea
     */
    public function duplicarTarea($tareaId, $nuevoMaestroId = null)
    {
        $tareaOriginal = $this->find($tareaId);

        if (!$tareaOriginal) {
            return false;
        }

        // Remover campos que no se deben duplicar
        unset($tareaOriginal['id']);
        unset($tareaOriginal['fecha_creacion']);
        unset($tareaOriginal['fecha_actualizacion']);

        // Actualizar datos
        $tareaOriginal['titulo'] = $tareaOriginal['titulo'] . ' (Copia)';
        $tareaOriginal['estado'] = 'borrador';
        $tareaOriginal['fecha_asignacion'] = date('Y-m-d');
        
        if ($nuevoMaestroId) {
            $tareaOriginal['maestro_id'] = $nuevoMaestroId;
        }

        return $this->insert($tareaOriginal);
    }

    /**
     * Obtener calendario de tareas
     */
    public function getCalendarioTareas($mes, $anio, $filtros = [])
    {
        $builder = $this->select('
                DATE(fecha_entrega) as fecha,
                COUNT(*) as cantidad,
                GROUP_CONCAT(titulo SEPARATOR "|||") as titulos,
                GROUP_CONCAT(prioridad SEPARATOR "|||") as prioridades
            ')
            ->where('MONTH(fecha_entrega)', $mes)
            ->where('YEAR(fecha_entrega)', $anio);

        if (isset($filtros['grado_id'])) {
            $builder->where('grado_id', $filtros['grado_id']);
        }

        if (isset($filtros['maestro_id'])) {
            $builder->where('maestro_id', $filtros['maestro_id']);
        }

        return $builder->groupBy('DATE(fecha_entrega)')
            ->orderBy('fecha_entrega', 'ASC')
            ->findAll();
    }

    /**
     * Verificar si hay superposición de tareas
     */
    public function verificarSuperposicion($gradoId, $seccion, $fechaEntrega, $exceptoTareaId = null)
    {
        $builder = $this->where([
            'grado_id' => $gradoId,
            'seccion' => $seccion,
            'fecha_entrega' => $fechaEntrega,
            'estado' => 'activa'
        ]);

        if ($exceptoTareaId) {
            $builder->where('id !=', $exceptoTareaId);
        }

        return $builder->countAllResults();
    }

    /**
     * Cambiar estado de tarea
     */
    public function cambiarEstado($id, $nuevoEstado)
    {
        return $this->update($id, ['estado' => $nuevoEstado]);
    }
}

