<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;

final class MailService
{
    public function send(string $to, string $subject, string $body): bool
    {
        if (!(bool)config('mail.enabled')) {
            (new Logger())->info('Mail disabled; message logged', ['to' => $to, 'subject' => $subject]);
            return false;
        }
        $headers = [
            'From' => config('mail.from'),
            'MIME-Version' => 1.0,
            'Content-Type' => 'text/plain; charset=UTF-8',
        ];
        return mail($to, $subject, $body, implode("\r\n", $headers));
    }
}
