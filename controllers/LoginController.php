<?php

require_once 'models/User.php';
require_once 'helpers/Auth.php';
require_once 'helpers/View.php';

class LoginController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function index()
    {
        if (Auth::check()) {
            header('Location: index.php?controller=dashboard');
            exit();
        }

        View::renderRaw('login/index', [
            'title' => 'Connexion',
        ]);
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?controller=login');
            exit();
        }

        $login = trim($_POST['login'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($login === '' || $password === '') {
            $_SESSION['error'] = 'Veuillez renseigner votre identifiant et votre mot de passe.';
            header('Location: index.php?controller=login');
            exit();
        }

        $user = $this->userModel->authenticate($login, $password);

        if (!$user) {
            $_SESSION['error'] = 'Identifiants incorrects.';
            header('Location: index.php?controller=login');
            exit();
        }

        $_SESSION['user'] = $user;
        $_SESSION['login_time'] = time();
        $_SESSION['message'] = 'Bienvenue ' . $user['prenom'] . ' dans ' . APP_NAME . '.';

        header('Location: index.php?controller=dashboard');
        exit();
    }

    public function logout()
    {
        $_SESSION = [];
        session_destroy();

        header('Location: index.php?controller=login');
        exit();
    }
}
