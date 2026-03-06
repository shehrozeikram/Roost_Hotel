<?php

namespace App\Core;

class View
{
    public static function render(string $template, array $data = []): void
    {
        $templateFile = __DIR__ . '/../../views/' . $template . '.php';
        $layoutFile = __DIR__ . '/../../views/layout.php';

        if (!is_file($templateFile)) {
            http_response_code(500);
            echo 'View not found: ' . htmlspecialchars($template);
            return;
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $templateFile;
        $content = ob_get_clean();

        require $layoutFile;
    }
}
