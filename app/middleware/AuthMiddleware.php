<?php
declare(strict_types=1);

namespace App\Middleware;

use App\Core\Request;
use App\Core\Response;

final class AuthMiddleware
{
    public function handle(Request $request, Response $response): ?Response
    {
        if (empty($_SESSION['admin_id'])) {
            flash('error', 'Please sign in to continue.');
            redirect('/admin/login');
        }
        if (!\App\Models\User::find((int)$_SESSION['admin_id'])) {
            unset($_SESSION['admin_id']);
            flash('error', 'Your session is no longer active.');
            redirect('/admin/login');
        }
        return null;
    }
}
