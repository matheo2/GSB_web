<?php

class AppHelper
{
    public static function roleLabel($role)
    {
        $labels = [
            'visiteur_medical' => 'Visiteur medical',
            'responsable_secteur' => 'Responsable secteur',
            'service_administratif' => 'Service administratif',
        ];

        return $labels[$role] ?? $role;
    }

    public static function reportStatusLabel($status)
    {
        $labels = [
            'brouillon' => 'Brouillon',
            'soumis' => 'Soumis',
            'valide' => 'Valide',
            'refuse' => 'Refuse',
        ];

        return $labels[$status] ?? $status;
    }

    public static function reportStatusClass($status)
    {
        $classes = [
            'brouillon' => 'report-status-brouillon',
            'soumis' => 'report-status-soumis',
            'valide' => 'report-status-valide',
            'refuse' => 'report-status-refuse',
        ];

        return $classes[$status] ?? 'report-status-brouillon';
    }

    public static function expenseStatusLabel($status)
    {
        $labels = [
            'saisie' => 'Saisie',
            'soumise' => 'Soumise',
            'validee' => 'Validee',
            'refusee' => 'Refusee',
            'remboursee' => 'Remboursee',
        ];

        return $labels[$status] ?? $status;
    }

    public static function expenseStatusClass($status)
    {
        $classes = [
            'saisie' => 'expense-status-saisie',
            'soumise' => 'expense-status-soumise',
            'validee' => 'expense-status-validee',
            'refusee' => 'expense-status-refusee',
            'remboursee' => 'expense-status-remboursee',
        ];

        return $classes[$status] ?? 'expense-status-saisie';
    }

    public static function money($amount)
    {
        return number_format((float) $amount, 2, ',', ' ') . ' EUR';
    }

    public static function date($value, $withTime = false)
    {
        if (empty($value)) {
            return '-';
        }

        $timestamp = strtotime($value);
        if ($timestamp === false) {
            return (string) $value;
        }

        return $withTime ? date('d/m/Y H:i', $timestamp) : date('d/m/Y', $timestamp);
    }

    public static function shortText($value, $length = 120)
    {
        $text = trim((string) $value);
        $strlen = function_exists('mb_strlen') ? 'mb_strlen' : 'strlen';
        $substr = function_exists('mb_substr') ? 'mb_substr' : 'substr';

        if ($strlen($text) <= $length) {
            return $text;
        }

        return rtrim($substr($text, 0, $length - 3)) . '...';
    }
}
