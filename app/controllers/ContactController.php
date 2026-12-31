<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\CSRF;
use App\Core\Request;
use App\Core\View;
use App\Models\Lead;
use App\Models\Service;
use App\Models\Setting;
use App\Services\MailService;

final class ContactController
{
    public function show(Request $request): string
    {
        return View::render('contact/show', [
            'seo' => (new \App\Services\SeoService())->forPage('contact'),
            'services' => Service::published(),
            'whatsapp' => Setting::get('whatsapp_url'),
            'bookingUrl' => Setting::get('booking_url'),
        ]);
    }

    public function submit(Request $request): never
    {
        CSRF::requireToken($request);
        $name = $request->string('name');
        $email = strtolower($request->string('email'));
        $phone = $request->string('phone');
        $company = $request->string('company');
        $service = $request->string('service_interest');
        $message = $request->string('message');
        $honeypot = $request->string('website');
        $validator = (new \App\Core\Validator())
            ->required('name', $name, 'Name')->max('name', $name, 150, 'Name')
            ->required('email', $email, 'Email')->email('email', $email)->max('email', $email, 190, 'Email')
            ->required('message', $message, 'Message')->min('message', $message, 20, 'Message')->max('message', $message, 5000, 'Message')
            ->max('phone', $phone, 50, 'Phone')->max('company', $company, 160, 'Company');

        if ($honeypot !== '' || Lead::rateLimited(ip_hash())) {
            flash('error', 'Your message could not be accepted. Please wait and try again.');
            redirect('/contact');
        }
        if (!$validator->passes()) {
            $_SESSION['_old'] = $_POST;
            $_SESSION['_errors'] = $validator->errors();
            flash('error', $validator->first() ?? 'Please check the form.');
            redirect('/contact');
        }

        Lead::create([
            'name' => $name, 'email' => $email, 'phone' => $phone ?: null, 'company' => $company ?: null,
            'service_interest' => $service ?: null, 'message' => $message, 'source_page' => $request->header('Referer') ?: '/contact',
            'ip_hash' => ip_hash(), 'status' => 'new',
        ]);
        (new MailService())->send((string)config('mail.to'), 'New portfolio enquiry from ' . $name, "Name: {$name}\nEmail: {$email}\nService: {$service}\n\n{$message}");
        flash('success', 'Thank you. Your message has been received and Samson will respond shortly.');
        redirect('/contact');
    }
}
