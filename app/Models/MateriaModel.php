<?php

namespace App\Models;

use CodeIgniter\Model;


class MateriaModel extends Model
{
    protected $table = 'materias';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $allowedFields = ['nombre', 'codigo', 'descripcion', 'color', 'estado'];
    protected $useTimestamps = true;
    protected $createdField = 'fecha_creacion';
    protected $updatedField = 'fecha_actualizacion';

    public function getMateriasActivas()
    {
        return $this->where('estado', 'activo')
            ->orderBy('nombre', 'ASC')
            ->findAll();
    }

    public function getMateriaConTareas($id, $maestroId = null)
    {
        $db = \Config\Database::connect();
        
        $sql = "SELECT m.*, COUNT(t.id) as total_tareas
                FROM materias m
                LEFT JOIN tareas t ON t.materia_id = m.id";
        
        if ($maestroId) {
            $sql .= " AND t.maestro_id = ?";
        }
        
        $sql .= " WHERE m.id = ? GROUP BY m.id";

        $params = $maestroId ? [$maestroId, $id] : [$id];
        $query = $db->query($sql, $params);

        return $query->getRowArray();
    }
}
