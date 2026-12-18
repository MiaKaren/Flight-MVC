<?php

$routesApi = [
    'GET' => [
        '/api/v1/commandes' => [
            'method' => 'index'
        ],
        '/api/v1/commandes/show' => [
            'method' => 'show'
        ]
    ],

    'POST' => [
        '/api/v1/commandes' => [
            'method' => 'store'
        ]
    ],

    'PUT' => [
        '/api/v1/commandes' => [
            'method' => 'update'
        ]
    ],

    'DELETE' => [
        '/api/v1/commandes' => [
            'method' => 'destroy'
        ]
    ]
];
