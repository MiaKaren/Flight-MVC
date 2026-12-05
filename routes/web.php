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

    '/register' => [
        'controller' => 'AuthController',
        'method' => 'register'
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

    '/profile' => [
        'controller' => 'ProfileController',
        'method' => 'index'
    ]
];