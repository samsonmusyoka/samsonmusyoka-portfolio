<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\CSRF;
use App\Core\Request;
use App\Core\Response;

final class CsrfMiddleware
{
    public function handle(Request $request, Response $response): ?Response
    {
        if ($request->isPost()) {
            CSRF::requireToken($request);
        }
        return null;
    }
}
