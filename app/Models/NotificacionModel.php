<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificacionModel extends Model
{
    protected $table = 'notificaciones';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = [
        'usuario_id',
        'tipo',
        'titulo',
        'mensaje',
        'tarea_id',
        'leida',
        'fecha_leida'
    ];
    protected $useTimestamps = true;
    protected $createdField = 'fecha_creacion';

    /**
     * Crear notificación
     */
    public function crearNotificacion($usuarioId, $tipo, $titulo, $mensaje, $tareaId = null)
    {
        return $this->insert([
            'usuario_id' => $usuarioId,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'tarea_id' => $tareaId,
            'leida' => false
        ]);
    }

    /**
     * Obtener notificaciones de un usuario
     */
    public function getNotificacionesUsuario($usuarioId, $soloNoLeidas = false, $limite = null)
    {
        $builder = $this->where('usuario_id', $usuarioId);

        if ($soloNoLeidas) {
            $builder->where('leida', false);
        }

        $builder->orderBy('fecha_creacion', 'DESC');

        if ($limite) {
            $builder->limit($limite);
        }

        return $builder->findAll();
    }

    /**
     * Marcar como leída
     */
    public function marcarComoLeida($notificacionId)
    {
        return $this->update($notificacionId, [
            'leida' => true,
            'fecha_leida' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Marcar todas como leídas
     */
    public function marcarTodasLeidas($usuarioId)
    {
        return $this->where('usuario_id', $usuarioId)
            ->where('leida', false)
            ->set([
                'leida' => true,
                'fecha_leida' => date('Y-m-d H:i:s')
            ])
            ->update();
    }

    /**
     * Contar notificaciones no leídas
     */
    public function contarNoLeidas($usuarioId)
    {
        return $this->where([
            'usuario_id' => $usuarioId,
            'leida' => false
        ])->countAllResults();
    }

    /**
     * Eliminar notificaciones antiguas (más de 30 días y leídas)
     */
    public function limpiarNotificacionesAntiguas()
    {
        $fechaLimite = date('Y-m-d H:i:s', strtotime('-30 days'));
        
        return $this->where('fecha_creacion <', $fechaLimite)
            ->where('leida', true)
            ->delete();
    }

    /**
     * Crear notificaciones masivas para nuevas tareas
     */
    public function notificarNuevaTarea($tareaId, $gradoId, $seccion)
    {
        $db = \Config\Database::connect();
        
        // Obtener información de la tarea
        $tarea = $db->table('tareas')
            ->select('tareas.*, materias.nombre as materia_nombre')
            ->join('materias', 'materias.id = tareas.materia_id', 'left')
            ->where('tareas.id', $tareaId)
            ->get()
            ->getRowArray();

        if (!$tarea) {
            return false;
        }

        // Crear notificaciones para todos los estudiantes del grado/sección
        $sql = "INSERT INTO notificaciones (usuario_id, tipo, titulo, mensaje, tarea_id, leida)
                SELECT 
                    id,
                    'tarea_nueva',
                    'Nueva tarea: {$tarea['titulo']}',
                    'Se ha asignado una nueva tarea de {$tarea['materia_nombre']} para el " . date('d/m/Y', strtotime($tarea['fecha_entrega'])) . "',
                    {$tareaId},
                    0
                FROM usuarios
                WHERE rol = 'estudiante'
                AND grado_id = ?
                AND seccion = ?
                AND estado = 'activo'";

        return $db->query($sql, [$gradoId, $seccion]);
    }
}

