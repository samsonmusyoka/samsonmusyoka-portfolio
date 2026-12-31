<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\CSRF;
use App\Core\DB;
use App\Core\Request;
use App\Core\Validator;

final class NewsletterController
{
    public function subscribe(Request $request): never
    {
        CSRF::requireToken($request);
        $email = strtolower($request->string('email'));
        $validator = (new Validator())->required('email', $email, 'Email')->email('email', $email)->max('email', $email, 190, 'Email');
        if (!$validator->passes()) {
            flash('error', $validator->first() ?? 'Enter a valid email address.');
            redirect('/');
        }
        if (!DB::select('SELECT id FROM newsletter_subscribers WHERE email=?', [$email])) {
            DB::insert('newsletter_subscribers', ['email' => $email, 'confirmed' => 0, 'confirmation_token' => bin2hex(random_bytes(32))]);
        }
        flash('success', 'Thanks for subscribing. Your email has been recorded.');
        redirect('/');
    }
}
