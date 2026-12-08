<?php

$routes = [
    '/' => [
        'controller' => 'DashboardController',
        'method' => 'index'
    ],
    

    '/login' => [
        'controller' => 'AuthController',
        'method' => 'login'
    ],
    '/forgot-password' => ['controller' => 'AuthController', 'method' => 'forgotPassword'],
'/reset-password' => ['controller' => 'AuthController', 'method' => 'resetPassword'],
'/send-reset-link' => ['controller' => 'AuthController', 'method' => 'sendResetLink'],

    '/register' => [
        'controller' => 'AuthController',
        'method' => 'register'
    ],
    '/administration' => [
    'controller' => 'AdministrationController',
    'method' => 'index'
],

'/administration/changer-role' => [
    'controller' => 'AdministrationController',
    'method' => 'changerRole'
],

'/administration/changer-statut' => [
    'controller' => 'AdministrationController',
    'method' => 'changerStatut'
],

'/profile/change-password' => [
    'controller' => 'ProfileController',
    'method' => 'changePassword'
],

    '/logout' => [
        'controller' => 'AuthController',
        'method' => 'logout'
    ],

    '/tasks' => [
        'controller' => 'TaskController',
        'method' => 'index'
    ],
    '/tasks/show' => ['controller' => 'TaskController', 'method' => 'show'],

    '/tasks/create' => [
        'controller' => 'TaskController',
        'method' => 'create'
    ],

    '/tasks/store' => [
        'controller' => 'TaskController',
        'method' => 'store'
    ],

    '/tasks/edit' => [
        'controller' => 'TaskController',
        'method' => 'edit'
    ],

    '/tasks/update' => [
        'controller' => 'TaskController',
        'method' => 'update'
    ],

    '/tasks/delete' => [
        'controller' => 'TaskController',
        'method' => 'delete'
    ],
    '/tasks/trash' => ['controller' => 'TaskController', 'method' => 'trash'],

    '/profile' => [
        'controller' => 'ProfileController',
        'method' => 'index'
    ],'/profile/update' => ['controller' => 'ProfileController', 'method' => 'update'],
    
];