<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Verifica si el usuario está autenticado antes de acceder a rutas protegidas
     *
     * @param RequestInterface $request
     * @param array|null $arguments
     * @return mixed
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        // Verificar si el usuario está logueado
        if (!$session->has('isLoggedIn') || !$session->get('isLoggedIn')) {
            // Guardar la URL a la que intentaba acceder
            $session->set('redirect_url', current_url());
            
            // Redirigir al login con mensaje
            return redirect()->to('/auth/login')
                ->with('info', 'Debes iniciar sesión para acceder a esta página');
        }

        // Verificar si el usuario tiene el rol adecuado (si se especificó)
        if ($arguments !== null && !empty($arguments)) {
            $rol = $session->get('rol');
            
            // Si el rol del usuario no está en la lista de roles permitidos
            if (!in_array($rol, $arguments)) {
                return redirect()->back()
                    ->with('error', 'No tienes permisos para acceder a esta página');
            }
        }

        // Si todo está bien, permitir acceso
        return $request;
    }

    /**
     * Se ejecuta después de que el controlador ha procesado la solicitud
     *
     * @param RequestInterface $request
     * @param ResponseInterface $response
     * @param array|null $arguments
     * @return mixed
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se necesita procesar nada después
        return $response;
    }
}
