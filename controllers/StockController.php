<?php

require_once 'helpers/Auth.php';

class StockController
{
    public function __construct()
    {
        Auth::requireAuth();
    }

    public function index()
    {
        $_SESSION['error'] = 'Le module stock n est plus utilise dans cette version web.';
        header('Location: index.php?controller=dashboard');
        exit();
    }
}
