<?php

require_once 'helpers/Auth.php';

class HomeController
{
    public function index()
    {
        if (Auth::check()) {
            header('Location: index.php?controller=dashboard');
            exit();
        }

        header('Location: index.php?controller=login');
        exit();
    }
}
