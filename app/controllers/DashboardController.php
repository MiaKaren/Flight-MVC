<?php

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../securite/Auth.php';

class DashboardController
{
    public function index()
    {
        $productModel = new Product();

        $result = $productModel->paginate(
            '',
            '',
            1,
            8,
            'nom',
            'ASC'
        );

        $products = $result['items'];
        $isLoggedIn = Auth::check();

        require __DIR__ . '/../views/dashboard/visitor.php';
    }
}