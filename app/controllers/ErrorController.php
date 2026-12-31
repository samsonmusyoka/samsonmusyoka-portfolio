<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\View;

final class ErrorController
{
    public function notFound(): string
    {
        http_response_code(404);
        return View::render('errors/404', ['seo' => ['title' => 'Page Not Found — Samson Musyoka', 'description' => 'The requested page could not be found.', 'canonical' => url('/404'), 'og_image' => '/assets/img/og-default.svg', 'noindex' => true]]);
    }
}
