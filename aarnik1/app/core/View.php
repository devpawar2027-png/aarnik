<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $view, array $data = [], ?string $layout = 'layouts/public'): void
    {
        $viewFile = APP_PATH . '/views/' . ltrim($view, '/') . '.php';
        if (!is_file($viewFile)) {
            http_response_code(500);
            echo 'View not found.';
            return;
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($layout === null) {
            echo $content;
            return;
        }

        $layoutFile = APP_PATH . '/views/' . ltrim($layout, '/') . '.php';
        if (!is_file($layoutFile)) {
            echo $content;
            return;
        }
        require $layoutFile;
    }

    public static function partial(string $view, array $data = []): void
    {
        $viewFile = APP_PATH . '/views/' . ltrim($view, '/') . '.php';
        if (is_file($viewFile)) {
            extract($data, EXTR_SKIP);
            require $viewFile;
        }
    }
}
