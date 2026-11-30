<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Matriz de Roles y Permisos
    |--------------------------------------------------------------------------
    |
    | Define la lista de roles del sistema y los permisos específicos asignados
    | a cada uno para la protección de endpoints mediante HasMiddleware.
    |
    */

    'roles' => [
        'administrador' => [
            '*', // Acceso total a todas las operaciones
        ],

        'usuario' => [
            'productos.read',
            'productos.create',
            'productos.update',
        ],
    ],

];
