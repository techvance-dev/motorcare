<?php

namespace App\Core;

class View
{
    public static function render(string $view, array $data = [], string $layout = 'layouts/main'): void
    {
        // Muat flash/old/errors untuk request ini
        $_SESSION['_old_now']    = $_SESSION['_old'] ?? [];
        $_SESSION['_errors_now'] = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_old'], $_SESSION['_errors']);

        extract($data, EXTR_SKIP);

        ob_start();
        require __DIR__ . '/../Views/' . $view . '.php';
        $content = ob_get_clean();

        if ($layout === '') {
            echo $content;

            return;
        }

        $title = $title ?? config('name');
        require __DIR__ . '/../Views/' . $layout . '.php';
    }
}
