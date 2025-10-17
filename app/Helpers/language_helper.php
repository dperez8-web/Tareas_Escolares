<?php

if (!function_exists('trans')) {
    function trans($key)
    {
        $idioma = session()->get('idioma') ?? 'es';
        
        $traducciones = [
            'es' => [
                'home' => 'Inicio',
                'profile' => 'Perfil',
                'users' => 'Usuarios',
                'tasks' => 'Tareas',
                'logout' => 'Salir',
                'welcome' => '¡Bienvenida',
                'today_is' => 'Hoy es',
                'tasks_summary' => 'Aquí tienes un resumen de tus tareas',
                'active_tasks' => 'Tareas Activas',
                'completion_rate' => 'Tasa de Cumplimiento',
                'tasks_today' => 'Tareas para Hoy',
                'overdue_tasks' => 'Tareas Vencidas',
                'quick_actions' => 'Acciones Rápidas',
                'new_task' => 'Nueva Tarea',
                'view_all_tasks' => 'Ver Todas las Tareas',
                'reports' => 'Reportes',
                'recent_tasks' => 'Tareas Recientes',
                'no_recent_tasks' => 'No hay tareas recientes. ¡Crea tu primera tarea!',
                'my_tasks' => 'Mis Tareas',
                'pending_tasks' => 'Tareas Pendientes',
                'completed_tasks' => 'Tareas Completadas',
                'upcoming_tasks' => 'Próximas a Vencer',
                'attention' => '¡Atención! Tareas Próximas a Vencer',
                'mark_completed' => 'Marcar como Completada',
                'view_all' => 'Ver Todas',
                'no_pending' => '¡Excelente! No tienes tareas pendientes por el momento.',
                'student' => 'Estudiante',
                'teacher' => 'Maestra'
            ],
            'en' => [
                'home' => 'Home',
                'profile' => 'Profile',
                'users' => 'Users',
                'tasks' => 'Tasks',
                'logout' => 'Logout',
                'welcome' => 'Welcome',
                'today_is' => 'Today is',
                'tasks_summary' => 'Here is a summary of your tasks',
                'active_tasks' => 'Active Tasks',
                'completion_rate' => 'Completion Rate',
                'tasks_today' => 'Tasks for Today',
                'overdue_tasks' => 'Overdue Tasks',
                'quick_actions' => 'Quick Actions',
                'new_task' => 'New Task',
                'view_all_tasks' => 'View All Tasks',
                'reports' => 'Reports',
                'recent_tasks' => 'Recent Tasks',
                'no_recent_tasks' => 'No recent tasks. Create your first task!',
                'my_tasks' => 'My Tasks',
                'pending_tasks' => 'Pending Tasks',
                'completed_tasks' => 'Completed Tasks',
                'upcoming_tasks' => 'Upcoming Tasks',
                'attention' => 'Attention! Upcoming Deadlines',
                'mark_completed' => 'Mark as Completed',
                'view_all' => 'View All',
                'no_pending' => 'Excellent! You have no pending tasks at the moment.',
                'student' => 'Student',
                'teacher' => 'Teacher'
            ]
        ];
        
        return $traducciones[$idioma][$key] ?? $key;
    }
}
