<?php

require_once 'helpers/Auth.php';

class UserController
{
    public function __construct()
    {
        Auth::requireAuth();
    }

    public function index()
    {
        $_SESSION['error'] = 'La gestion utilisateurs n est pas exposee dans ce perimetre BTS.';
        header('Location: index.php?controller=dashboard');
        exit();
    }
}
