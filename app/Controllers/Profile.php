<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class Profile extends BaseController
{
    protected $usuarioModel;
    protected $session;

    public function __construct()
    {
        $this->usuarioModel = new UsuarioModel();
        $this->session = session();
        helper(['form', 'url']);
    }

    /**
     * Ver perfil del usuario autenticado
     */
    public function index()
    {
        if (!$this->session->has('usuario_id')) {
            return redirect()->to('/auth/login');
        }

        $usuarioId = $this->session->get('usuario_id');
        $usuario = $this->usuarioModel->getUsuarioConGrado($usuarioId);

        $data = [
            'title' => 'Mi Perfil',
            'usuario' => $usuario
        ];

        return view('profile/index', $data);
    }

    /**
     * Mostrar formulario para editar perfil
     */
    public function edit()
    {
        if (!$this->session->has('usuario_id')) {
            return redirect()->to('/auth/login');
        }

        $usuarioId = $this->session->get('usuario_id');
        $usuario = $this->usuarioModel->find($usuarioId);

        $data = [
            'title' => 'Editar Perfil',
            'usuario' => $usuario,
            'validation' => \Config\Services::validation()
        ];

        return view('profile/edit', $data);
    }

    /**
     * Actualizar perfil
     */
    public function update()
    {
        if (!$this->session->has('usuario_id')) {
            return redirect()->to('/auth/login');
        }

        $usuarioId = $this->session->get('usuario_id');

        // Validar contraseña actual para permitir edición
        $passwordActual = $this->request->getPost('password_actual');
        $usuario = $this->usuarioModel->find($usuarioId);

        if (!password_verify($passwordActual, $usuario['password'])) {
            return redirect()->back()
                ->with('error', 'La contraseña actual es incorrecta');
        }

        // Validación
        $rules = [
            'nombre_completo' => 'required|min_length[3]|max_length[150]',
            'correo' => "required|valid_email|is_unique[usuarios.correo,id,{$usuarioId}]"
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Actualizar datos
        $data = [
            'nombre_completo' => $this->request->getPost('nombre_completo'),
            'correo' => $this->request->getPost('correo')
        ];

        if ($this->usuarioModel->update($usuarioId, $data)) {
            // Actualizar sesión
            $this->session->set('nombre_completo', $data['nombre_completo']);
            
            return redirect()->to('/profile')
                ->with('success', 'Perfil actualizado correctamente');
        }

        return redirect()->back()
            ->with('error', 'Error al actualizar perfil');
    }

    /**
     * Cambiar contraseña
     */
    public function changePassword()
    {
        if (!$this->session->has('usuario_id')) {
            return redirect()->to('/auth/login');
        }

        $data = [
            'title' => 'Cambiar Contraseña',
            'validation' => \Config\Services::validation()
        ];

        return view('profile/change_password', $data);
    }

    /**
     * Procesar cambio de contraseña
     */
    public function updatePassword()
    {
        if (!$this->session->has('usuario_id')) {
            return redirect()->to('/auth/login');
        }

        $usuarioId = $this->session->get('usuario_id');

        // Validación
        $rules = [
            'password_actual' => 'required',
            'password_nueva' => 'required|min_length[6]',
            'password_confirmar' => 'required|matches[password_nueva]'
        ];

        $messages = [
            'password_actual' => [
                'required' => 'Debes ingresar tu contraseña actual'
            ],
            'password_nueva' => [
                'required' => 'La nueva contraseña es obligatoria',
                'min_length' => 'La contraseña debe tener al menos 6 caracteres'
            ],
            'password_confirmar' => [
                'required' => 'Debes confirmar la nueva contraseña',
                'matches' => 'Las contraseñas no coinciden'
            ]
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors());
        }

        // Verificar contraseña actual
        $passwordActual = $this->request->getPost('password_actual');
        
        if (!$this->usuarioModel->validarPassword($usuarioId, $passwordActual)) {
            return redirect()->back()
                ->with('error', 'La contraseña actual es incorrecta');
        }

        // Cambiar contraseña
        $passwordNueva = $this->request->getPost('password_nueva');
        
        if ($this->usuarioModel->cambiarPassword($usuarioId, $passwordNueva)) {
            return redirect()->to('/profile')
                ->with('success', 'Contraseña cambiada correctamente');
        }

        return redirect()->back()
            ->with('error', 'Error al cambiar la contraseña');
    }

    /**
     * Cambiar imagen de perfil
     */
    public function changeProfileImage()
    {
        if (!$this->session->has('usuario_id')) {
            return redirect()->to('/auth/login');
        }

        $usuarioId = $this->session->get('usuario_id');

        // Validar archivo
        $rules = [
            'foto_perfil' => 'uploaded[foto_perfil]|max_size[foto_perfil,2048]|is_image[foto_perfil]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                ->with('error', 'Error: Selecciona una imagen válida (máx 2MB)');
        }

        $file = $this->request->getFile('foto_perfil');

        if ($file->isValid() && !$file->hasMoved()) {
            $newName = 'profile_' . $usuarioId . '_' . time() . '.' . $file->getExtension();
            $file->move(FCPATH . 'uploads/perfiles', $newName);

            // Actualizar en BD
            $this->usuarioModel->update($usuarioId, [
                'foto_perfil' => $newName
            ]);

            return redirect()->to('/profile')
                ->with('success', 'Imagen de perfil actualizada');
        }

        return redirect()->back()
            ->with('error', 'Error al subir la imagen');
    }

    /**
     * Eliminar imagen de perfil
     */
    public function deleteProfileImage()
    {
        if (!$this->session->has('usuario_id')) {
            return redirect()->to('/auth/login');
        }

        $usuarioId = $this->session->get('usuario_id');
        $usuario = $this->usuarioModel->find($usuarioId);

        // Eliminar archivo físico
        if ($usuario['foto_perfil'] && file_exists(FCPATH . 'uploads/perfiles/' . $usuario['foto_perfil'])) {
            unlink(FCPATH . 'uploads/perfiles/' . $usuario['foto_perfil']);
        }

        // Actualizar BD
        $this->usuarioModel->update($usuarioId, [
            'foto_perfil' => null
        ]);

        return redirect()->to('/profile')
            ->with('success', 'Imagen de perfil eliminada');
    }
}
