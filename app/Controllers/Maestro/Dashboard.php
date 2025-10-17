<?php

namespace App\Controllers\Maestro;

use App\Controllers\BaseController;
use App\Models\TareaModel;
use App\Models\EntregaModel;
use App\Models\GradoModel;
use App\Models\MateriaModel;
use App\Models\NotificacionModel;

class Dashboard extends BaseController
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
        helper(['url', 'form','language']);
    }

    public function index()
    {
        if ($this->session->get('rol') !== 'maestro') {
            return redirect()->to('/auth/login')->with('error', 'Acceso no autorizado');
        }

        $maestroId = $this->session->get('usuario_id');
        $this->tareaModel->actualizarTareasVencidas();

        $estadisticas = [
            'tareas' => ['activas' => 0, 'vencidas' => 0],
            'tasa_cumplimiento' => 0,
            'tareas_hoy' => 0,
            'tareas_semana' => 0
        ];

        $tareasRecientes = $this->tareaModel->getTareasCompletas(['maestro_id' => $maestroId]);
        $tareasRecientes = array_slice($tareasRecientes, 0, 5);

        $data = [
            'title' => 'Dashboard - Maestro',
            'estadisticas' => $estadisticas,
            'tareasRecientes' => $tareasRecientes,
            'maestroNombre' => $this->session->get('nombre_completo')
        ];

        return view('maestro/dashboard', $data);
    }
}
