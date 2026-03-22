<?php

require_once 'helpers/Auth.php';

class OrderController
{
    public function __construct()
    {
        Auth::requireAuth();
    }

    public function index()
    {
        $_SESSION['message'] = 'Le module commandes a ete remplace par les ecrans web GSB.';

        if (Auth::hasRole('visiteur_medical')) {
            header('Location: index.php?controller=report');
            exit();
        }

        if (Auth::hasRole('responsable_secteur')) {
            header('Location: index.php?controller=manager');
            exit();
        }

        header('Location: index.php?controller=administration');
        exit();
    }
}
