<?php

namespace App\Controllers\Estudiante;

use App\Controllers\BaseController;
use App\Models\TareaModel;
use App\Models\EntregaModel;
use App\Models\NotificacionModel;

class Dashboard extends BaseController
{
    protected $tareaModel;
    protected $entregaModel;
    protected $notificacionModel;
    protected $session;

    public function __construct()
    {
        $this->tareaModel = new TareaModel();
        $this->entregaModel = new EntregaModel();
        $this->notificacionModel = new NotificacionModel();
        $this->session = session();
        helper(['url', 'form','language']);
    }

    public function index()
    {
        if ($this->session->get('rol') !== 'estudiante') {
            return redirect()->to('/auth/login')->with('error', 'Acceso no autorizado');
        }

        $estudianteId = $this->session->get('usuario_id');

        $tareasEstudiante = $this->tareaModel->getTareasEstudiante($estudianteId);

        $tareasPendientes = [];
        $tareasCompletadas = [];
        $tareasVencidas = [];

        foreach ($tareasEstudiante as $tarea) {
            if ($tarea['estado_entrega'] == 'completada' || $tarea['estado_entrega'] == 'calificada') {
                $tareasCompletadas[] = $tarea;
            } elseif ($tarea['fecha_entrega'] < date('Y-m-d') && $tarea['estado_entrega'] == 'no_iniciada') {
                $tareasVencidas[] = $tarea;
            } else {
                $tareasPendientes[] = $tarea;
            }
        }

        $estadisticas = $this->entregaModel->getEstadisticasEstudiante($estudianteId);

        $tareasProximas = array_filter($tareasPendientes, function($tarea) {
            $diasRestantes = (strtotime($tarea['fecha_entrega']) - time()) / 86400;
            return $diasRestantes <= 3 && $diasRestantes >= 0;
        });

        $notificaciones = [];

        $data = [
            'title' => 'Mi Dashboard',
            'tareasPendientes' => $tareasPendientes,
            'tareasCompletadas' => $tareasCompletadas,
            'tareasVencidas' => $tareasVencidas,
            'tareasProximas' => $tareasProximas,
            'estadisticas' => $estadisticas,
            'notificaciones' => $notificaciones,
            'estudianteNombre' => $this->session->get('nombre_completo')
        ];

        return view('estudiante/dashboard', $data);
    }
}
