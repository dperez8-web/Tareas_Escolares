<?php

namespace App\Models;

use CodeIgniter\Model;

class EntregaModel extends Model
{
    protected $table = 'entregas';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'tarea_id',
        'estudiante_id',
        'estado',
        'fecha_marcado_completada',
        'fecha_entrega_real',
        'observaciones_estudiante',
        'observaciones_maestro',
        'calificacion',
        'archivo_entrega',
        'entrega_tardia'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'fecha_creacion';
    protected $updatedField = 'fecha_actualizacion';

    /**
     * Obtener entregas de una tarea con información del estudiante
     */
    public function getEntregasPorTarea($tareaId)
    {
        return $this->select('
                entregas.*,
                usuarios.nombre_completo as estudiante_nombre,
                usuarios.correo as estudiante_correo,
                usuarios.seccion
            ')
            ->join('usuarios', 'usuarios.id = entregas.estudiante_id', 'left')
            ->where('entregas.tarea_id', $tareaId)
            ->orderBy('usuarios.nombre_completo', 'ASC')
            ->findAll();
    }

    /**
     * Crear entregas para todos los estudiantes de un grado/sección
     */
    public function crearEntregasParaTarea($tareaId, $gradoId, $seccion)
    {
        $db = \Config\Database::connect();
        
        $sql = "INSERT INTO entregas (tarea_id, estudiante_id, estado)
                SELECT ?, id, 'no_iniciada'
                FROM usuarios
                WHERE rol = 'estudiante' 
                AND grado_id = ? 
                AND seccion = ?
                AND estado = 'activo'";

        return $db->query($sql, [$tareaId, $gradoId, $seccion]);
    }

    /**
     * Marcar tarea como completada
     */
    public function marcarCompletada($tareaId, $estudianteId, $observaciones = null)
    {
        $entrega = $this->where([
            'tarea_id' => $tareaId,
            'estudiante_id' => $estudianteId
        ])->first();

        if (!$entrega) {
            return false;
        }

        $data = [
            'estado' => 'completada',
            'fecha_marcado_completada' => date('Y-m-d H:i:s'),
            'fecha_entrega_real' => date('Y-m-d H:i:s')
        ];

        if ($observaciones) {
            $data['observaciones_estudiante'] = $observaciones;
        }

        return $this->update($entrega['id'], $data);
    }

    /**
     * Calificar entrega
     */
    public function calificarEntrega($entregaId, $calificacion, $observaciones = null)
    {
        $data = [
            'calificacion' => $calificacion,
            'estado' => 'calificada'
        ];

        if ($observaciones) {
            $data['observaciones_maestro'] = $observaciones;
        }

        return $this->update($entregaId, $data);
    }

    /**
     * Obtener estadísticas de entregas por estudiante
     */
    public function getEstadisticasEstudiante($estudianteId)
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT 
                COUNT(*) as total_tareas,
                SUM(CASE WHEN estado = 'completada' OR estado = 'calificada' THEN 1 ELSE 0 END) as completadas,
                SUM(CASE WHEN estado = 'no_iniciada' THEN 1 ELSE 0 END) as pendientes,
                SUM(CASE WHEN entrega_tardia = 1 THEN 1 ELSE 0 END) as tardias,
                ROUND(AVG(calificacion), 2) as promedio
            FROM entregas
            WHERE estudiante_id = ?
        ", [$estudianteId]);

        return $query->getRowArray();
    }

    /**
     * Obtener entregas pendientes de un estudiante
     */
    public function getEntregasPendientes($estudianteId)
    {
        return $this->select('
                entregas.*,
                tareas.titulo,
                tareas.descripcion,
                tareas.fecha_entrega,
                tareas.prioridad,
                materias.nombre as materia_nombre,
                materias.color as materia_color
            ')
            ->join('tareas', 'tareas.id = entregas.tarea_id', 'left')
            ->join('materias', 'materias.id = tareas.materia_id', 'left')
            ->where('entregas.estudiante_id', $estudianteId)
            ->whereIn('entregas.estado', ['no_iniciada', 'en_progreso'])
            ->where('tareas.estado', 'activa')
            ->orderBy('tareas.fecha_entrega', 'ASC')
            ->findAll();
    }

    /**
     * Verificar si una tarea está completada por un estudiante
     */
    public function estaCompletada($tareaId, $estudianteId)
    {
        $entrega = $this->where([
            'tarea_id' => $tareaId,
            'estudiante_id' => $estudianteId
        ])->first();

        return $entrega && in_array($entrega['estado'], ['completada', 'calificada']);
    }
}

