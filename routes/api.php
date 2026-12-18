<?php

$routesApi = [
    'GET' => [
        '/api/v1/csrf' => ['method' => 'csrf'],
        '/api/v1/commandes' => ['method' => 'index'],
        '/api/v1/commandes/{id}' => ['method' => 'show']
    ],

    'POST' => [
        '/api/v1/commandes' => ['method' => 'store']
    ],

    'PUT' => [
        '/api/v1/commandes/{id}' => ['method' => 'update']
    ],

    'DELETE' => [
        '/api/v1/commandes/{id}' => ['method' => 'destroy']
    ]
];
