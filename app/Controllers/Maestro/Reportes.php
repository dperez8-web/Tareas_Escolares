<?php

namespace App\Controllers\Maestro;

use App\Controllers\BaseController;
use App\Models\TareaModel;
use App\Models\EntregaModel;
use App\Models\UsuarioModel;

class Reportes extends BaseController
{
    protected $tareaModel;
    protected $entregaModel;
    protected $usuarioModel;
    protected $session;

    public function __construct()
    {
        $this->tareaModel = new TareaModel();
        $this->entregaModel = new EntregaModel();
        $this->usuarioModel = new UsuarioModel();
        $this->session = session();
        helper(['url', 'form']);
    }

    public function index()
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $maestroId = $this->session->get('usuario_id');

        // Estadísticas generales
        $data = [
            'title' => 'Reportes',
            'maestroNombre' => $this->session->get('nombre_completo')
        ];

        return view('maestro/reportes', $data);
    }

    public function estudiante($id)
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login');
        }

        $estudiante = $this->usuarioModel->find($id);
        $estadisticas = $this->entregaModel->getEstadisticasEstudiante($id);

        $data = [
            'title' => 'Reporte de Estudiante',
            'estudiante' => $estudiante,
            'estadisticas' => $estadisticas,
            'maestroNombre' => $this->session->get('nombre_completo')
        ];

        return view('maestro/reporte_estudiante', $data);
    }
}
