<?php
// Helper pour charger les vues 

class View
{
    // Charger une vue avec un layout
    public static function render($view, $data = [])
    {
        extract($data);
        
        // Démarrer la capture du contenu
        ob_start();
        
        // Inclure la vue
        $viewFile = 'views/' . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            die("La vue '$view' n'existe pas");
        }
        
        // Récupérer le contenu de la vue
        $content = ob_get_clean();
        
        // Inclure le layout
        include 'views/layouts/app.php';
    }
    
    // Charger une vue sans layout
    public static function renderRaw($view, $data = [])
    {
        extract($data);
        
        $viewFile = 'views/' . $view . '.php';
        if (file_exists($viewFile)) {
            include $viewFile;
        } else {
            die("La vue '$view' n'existe pas");
        }
    }
}

