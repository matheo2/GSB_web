<?php

class Auth
{
    public static function check()
    {
        return isset($_SESSION['user']);
    }

    public static function user()
    {
        return $_SESSION['user'] ?? null;
    }

    public static function hasRole($role)
    {
        $user = self::user();

        return $user && $user['role'] === $role;
    }

    public static function hasAnyRole($roles)
    {
        $user = self::user();

        return $user && in_array($user['role'], $roles, true);
    }

    public static function requireAuth()
    {
        if (!self::check()) {
            header('Location: index.php?controller=login');
            exit();
        }
    }

    public static function requireRole($role)
    {
        self::requireAuth();

        if (!self::hasRole($role)) {
            $_SESSION['error'] = 'Acces refuse pour cette page.';
            header('Location: index.php?controller=dashboard');
            exit();
        }
    }

    public static function requireAnyRole($roles)
    {
        self::requireAuth();

        if (!self::hasAnyRole($roles)) {
            $_SESSION['error'] = 'Acces refuse pour cette page.';
            header('Location: index.php?controller=dashboard');
            exit();
        }
    }

    public static function can($action)
    {
        $user = self::user();

        if (!$user) {
            return false;
        }

        $permissions = [
            'visiteur_medical' => [
                'view_dashboard',
                'manage_own_reports',
                'manage_own_expenses',
                'view_own_history',
            ],
            'responsable_secteur' => [
                'view_dashboard',
                'review_reports',
                'view_team_activity',
            ],
            'service_administratif' => [
                'view_dashboard',
                'review_expenses',
                'export_expenses',
            ],
        ];

        return in_array($action, $permissions[$user['role']] ?? [], true);
    }
}
