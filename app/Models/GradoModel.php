<?php

namespace App\Models;

use CodeIgniter\Model;

// ============================================
// GradoModel
// ============================================
class GradoModel extends Model
{
    protected $table = 'grados';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['nombre', 'nivel', 'descripcion', 'estado'];
    protected $useTimestamps = true;
    protected $createdField = 'fecha_creacion';
    protected $updatedField = 'fecha_actualizacion';

    public function getGradosActivos()
    {
        return $this->where('estado', 'activo')
            ->orderBy('nombre', 'ASC')
            ->findAll();
    }

    public function getGradoConEstudiantes($id)
    {
        $db = \Config\Database::connect();
        
        $query = $db->query("
            SELECT g.*, COUNT(u.id) as total_estudiantes
            FROM grados g
            LEFT JOIN usuarios u ON u.grado_id = g.id AND u.rol = 'estudiante' AND u.estado = 'activo'
            WHERE g.id = ?
            GROUP BY g.id
        ", [$id]);

        return $query->getRowArray();
    }
}
