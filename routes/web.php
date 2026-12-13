<?php

$routes = [
    '/' => [
        'controller' => 'ProductController',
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

    '/tasks/restore' => [
        'controller' => 'TaskController',
        'method' => 'restore'
    ],

    '/tasks/force-delete' => [
        'controller' => 'TaskController',
        'method' => 'forceDelete'
    ],

    '/tasks/trash' => ['controller' => 'TaskController', 'method' => 'trash'],

    '/profile' => [
        'controller' => 'ProfileController',
        'method' => 'index'
    ],
    '/profile/update' => ['controller' => 'ProfileController', 'method' => 'update'],

    // Gestion des clients
    '/clients' => [
        'controller' => 'ClientController',
        'method' => 'index'
    ],

    '/clients/create' => [
        'controller' => 'ClientController',
        'method' => 'create'
    ],

    '/clients/edit' => [
        'controller' => 'ClientController',
        'method' => 'edit'
    ],

    '/clients/save' => [
        'controller' => 'ClientController',
        'method' => 'save'
    ],

    '/clients/delete' => [
        'controller' => 'ClientController',
        'method' => 'delete'
    ],

    // Gestion des produits
    '/products' => [
        'controller' => 'ProductController',
        'method' => 'index'
    ],
    '/products/show' => [
        'controller' => 'ProductController',
        'method' => 'show'
    ],

    '/products/create' => [
        'controller' => 'ProductController',
        'method' => 'create'
    ],

    '/products/edit' => [
        'controller' => 'ProductController',
        'method' => 'edit'
    ],

    '/products/save' => [
        'controller' => 'ProductController',
        'method' => 'save'
    ],

    '/products/delete' => [
        'controller' => 'ProductController',
        'method' => 'delete'
    ],

    // Gestion des catégories de vêtements
    '/product-categories' => [
        'controller' => 'ProductCategoryController',
        'method' => 'index'
    ],

    '/product-categories/create' => [
        'controller' => 'ProductCategoryController',
        'method' => 'create'
    ],

    '/product-categories/store' => [
        'controller' => 'ProductCategoryController',
        'method' => 'store'
    ],

    '/product-categories/edit' => [
        'controller' => 'ProductCategoryController',
        'method' => 'edit'
    ],

    '/product-categories/update' => [
        'controller' => 'ProductCategoryController',
        'method' => 'update'
    ],

    '/product-categories/delete' => [
        'controller' => 'ProductCategoryController',
        'method' => 'delete'
    ],

        // Catalogue administratif des vêtements
    '/admin/products' => [
        'controller' => 'ProductAdminController',
        'method' => 'index'
    ],

    '/admin/products/create' => [
        'controller' => 'ProductAdminController',
        'method' => 'create'
    ],

    '/admin/products/store' => [
        'controller' => 'ProductAdminController',
        'method' => 'store'
    ],

    '/admin/products/edit' => [
        'controller' => 'ProductAdminController',
        'method' => 'edit'
    ],

    '/admin/products/update' => [
        'controller' => 'ProductAdminController',
        'method' => 'update'
    ],
    
    // Gestion des commandes
    '/orders' => [
        'controller' => 'OrderController',
        'method' => 'index'
    ],

    '/orders/create' => [
        'controller' => 'OrderController',
        'method' => 'create'
    ],

    '/orders/store' => [
        'controller' => 'OrderController',
        'method' => 'store'
    ],

    '/orders/status' => [
        'controller' => 'OrderController',
        'method' => 'updateStatus'
    ],
    '/orders/show' => [
        'controller' => 'OrderController',
        'method' => 'show'
    ],
    '/orders/manage' => [
    'controller' => 'OrderController',
    'method' => 'manage'
],
    // Gestion du panier
    '/cart' => [
        'controller' => 'CartController',
        'method' => 'index'
    ],

    '/cart/add' => [
        'controller' => 'CartController',
        'method' => 'add'
    ],

    '/cart/update' => [
        'controller' => 'CartController',
        'method' => 'update'
    ],

    '/cart/remove' => [
        'controller' => 'CartController',
        'method' => 'remove'
    ],

    '/cart/clear' => [
        'controller' => 'CartController',
        'method' => 'clear'
    ],
];