<?php
declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], ?string $layout = 'layouts/app'): string
    {
        $viewFile = dirname(__DIR__) . '/views/' . $template . '.php';
        if (!is_file($viewFile)) {
            throw new \RuntimeException('View not found: ' . $template);
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = (string)ob_get_clean();
        if ($layout === null) {
            return $content;
        }
        $layoutFile = dirname(__DIR__) . '/views/' . $layout . '.php';
        ob_start();
        require $layoutFile;
        return (string)ob_get_clean();
    }
}
