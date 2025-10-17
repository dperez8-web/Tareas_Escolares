<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    
    protected $allowedFields = [
        'nombre_completo',
        'correo',
        'usuario',
        'password',
        'rol',
        'grado_id',
        'seccion',
        'foto_perfil',
        'telefono',
        'estado',
        'ultimo_acceso'
    ];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'fecha_creacion';
    protected $updatedField = 'fecha_actualizacion';
    protected $deletedField = 'deleted_at';

    // Validation
    protected $validationRules = [
        'nombre_completo' => 'required|min_length[3]|max_length[150]',
        'correo' => 'permit_empty|valid_email|max_length[100]',
        'usuario' => 'required|min_length[3]|max_length[50]|is_unique[usuarios.usuario,id,{id}]',
        'password' => 'required|min_length[6]',
        'rol' => 'required|in_list[maestro,estudiante,director]',
        'estado' => 'permit_empty|in_list[activo,inactivo]'
    ];

    protected $validationMessages = [
        'nombre_completo' => [
            'required' => 'El nombre completo es obligatorio',
            'min_length' => 'El nombre debe tener al menos 3 caracteres',
            'max_length' => 'El nombre no puede exceder 150 caracteres'
        ],
        'correo' => [
            'valid_email' => 'Debe proporcionar un correo válido',
            'max_length' => 'El correo no puede exceder 100 caracteres'
        ],
        'usuario' => [
            'required' => 'El usuario es obligatorio',
            'min_length' => 'El usuario debe tener al menos 3 caracteres',
            'max_length' => 'El usuario no puede exceder 50 caracteres',
            'is_unique' => 'Este usuario ya está registrado'
        ],
        'password' => [
            'required' => 'La contraseña es obligatoria',
            'min_length' => 'La contraseña debe tener al menos 6 caracteres'
        ],
        'rol' => [
            'required' => 'El rol es obligatorio',
            'in_list' => 'El rol debe ser maestro, estudiante o director'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    /**
     * Hash de contraseña antes de insertar o actualizar
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        }
        return $data;
    }

    /**
     * Obtener usuario con información de grado
     */
    public function getUsuarioConGrado($id)
    {
        return $this->select('usuarios.*, grados.nombre as grado_nombre, grados.nivel')
            ->join('grados', 'grados.id = usuarios.grado_id', 'left')
            ->where('usuarios.id', $id)
            ->first();
    }

    /**
     * Obtener todos los estudiantes de un grado y sección
     */
    public function getEstudiantesPorGradoSeccion($gradoId, $seccion)
    {
        return $this->where([
            'rol' => 'estudiante',
            'grado_id' => $gradoId,
            'seccion' => $seccion,
            'estado' => 'activo'
        ])
        ->orderBy('nombre_completo', 'ASC')
        ->findAll();
    }

    /**
     * Obtener todos los maestros activos
     */
    public function getMaestros()
    {
        return $this->where([
            'rol' => 'maestro',
            'estado' => 'activo'
        ])
        ->orderBy('nombre_completo', 'ASC')
        ->findAll();
    }

    /**
     * Obtener todos los estudiantes activos
     */
    public function getEstudiantes()
    {
        return $this->select('usuarios.*, grados.nombre as grado_nombre')
            ->join('grados', 'grados.id = usuarios.grado_id', 'left')
            ->where([
                'usuarios.rol' => 'estudiante',
                'usuarios.estado' => 'activo'
            ])
            ->orderBy('grados.nombre', 'ASC')
            ->orderBy('usuarios.seccion', 'ASC')
            ->orderBy('usuarios.nombre_completo', 'ASC')
            ->findAll();
    }

    /**
     * Buscar usuarios por término
     */
    public function buscarUsuarios($termino, $rol = null)
    {
        $builder = $this->select('usuarios.*, grados.nombre as grado_nombre')
            ->join('grados', 'grados.id = usuarios.grado_id', 'left')
            ->groupStart()
                ->like('usuarios.nombre_completo', $termino)
                ->orLike('usuarios.usuario', $termino)
                ->orLike('usuarios.correo', $termino)
            ->groupEnd();

        if ($rol) {
            $builder->where('usuarios.rol', $rol);
        }

        return $builder->where('usuarios.estado', 'activo')
            ->orderBy('usuarios.nombre_completo', 'ASC')
            ->findAll();
    }

    /**
     * Obtener estadísticas de usuarios
     */
    public function getEstadisticas()
    {
        $db = \Config\Database::connect();
        
        $stats = [
            'total_maestros' => $this->where(['rol' => 'maestro', 'estado' => 'activo'])->countAllResults(),
            'total_estudiantes' => $this->where(['rol' => 'estudiante', 'estado' => 'activo'])->countAllResults(),
            'total_usuarios' => $this->where('estado', 'activo')->countAllResults(),
            'usuarios_inactivos' => $this->where('estado', 'inactivo')->countAllResults()
        ];

        // Estudiantes por grado
        $query = $db->query("
            SELECT g.nombre as grado, COUNT(u.id) as total
            FROM usuarios u
            JOIN grados g ON g.id = u.grado_id
            WHERE u.rol = 'estudiante' AND u.estado = 'activo'
            GROUP BY u.grado_id, g.nombre
            ORDER BY g.nombre
        ");
        
        $stats['por_grado'] = $query->getResultArray();

        return $stats;
    }

    /**
     * Verificar si un usuario existe
     */
    public function usuarioExiste($usuario, $exceptoId = null)
    {
        $builder = $this->where('usuario', $usuario);
        
        if ($exceptoId) {
            $builder->where('id !=', $exceptoId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Verificar si un correo existe
     */
    public function correoExiste($correo, $exceptoId = null)
    {
        $builder = $this->where('correo', $correo);
        
        if ($exceptoId) {
            $builder->where('id !=', $exceptoId);
        }

        return $builder->countAllResults() > 0;
    }

    /**
     * Cambiar estado de usuario
     */
    public function cambiarEstado($id, $nuevoEstado)
    {
        return $this->update($id, ['estado' => $nuevoEstado]);
    }

    /**
     * Actualizar último acceso
     */
    public function actualizarUltimoAcceso($id)
    {
        return $this->update($id, ['ultimo_acceso' => date('Y-m-d H:i:s')]);
    }

    /**
     * Cambiar contraseña
     */
    public function cambiarPassword($id, $nuevaPassword)
    {
        $passwordHash = password_hash($nuevaPassword, PASSWORD_DEFAULT);
        return $this->update($id, ['password' => $passwordHash]);
    }

    /**
     * Validar contraseña actual
     */
    public function validarPassword($id, $password)
    {
        $usuario = $this->find($id);
        
        if (!$usuario) {
            return false;
        }

        return password_verify($password, $usuario['password']);
    }
}
