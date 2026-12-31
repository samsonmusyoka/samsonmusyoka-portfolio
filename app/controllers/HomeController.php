<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\DB;
use App\Core\Request;
use App\Core\Response;
use App\Core\Sitemap;
use App\Core\View;
use App\Models\FAQ;
use App\Models\Homepage;
use App\Models\MediaAsset;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Services\CacheService;
use App\Services\SchemaService;
use App\Services\SeoService;

final class HomeController
{
    public function home(Request $request): string
    {
        $cache = new CacheService();
        return $cache->remember('page:' . $request->path(), (int)config('cache.ttl'), function (): string {
            $seo = (new SeoService())->forPage('home');
            $schema = (new SchemaService())->homeGraph();
            $homepage = Homepage::get();
            $sections = Homepage::orderedSections($homepage);
            $limits = [
                'services' => (int)($homepage['sections']['services']['limit'] ?? 3),
                'projects' => (int)($homepage['sections']['projects']['limit'] ?? 3),
                'testimonials' => (int)($homepage['sections']['testimonials']['limit'] ?? 3),
                'insights' => (int)($homepage['sections']['insights']['limit'] ?? 3),
                'faq' => (int)($homepage['sections']['faq']['limit'] ?? 8),
            ];
            return View::render('home/home', [
                'seo' => $seo,
                'schema' => SchemaService::script($schema),
                'homepage' => $homepage,
                'sections' => $sections,
                'services' => array_slice(Service::published(), 0, $limits['services']),
                'projects' => Project::featured($limits['projects']),
                'posts' => Post::latest($limits['insights']),
                'testimonials' => array_slice(Testimonial::published(), 0, $limits['testimonials']),
                'faqs' => array_slice(FAQ::published(), 0, $limits['faq']),
                'hero' => MediaAsset::hero(),
                'bookingUrl' => Setting::get('booking_url', 'https://cal.com/samsonmusyoka'),
            ]);
        });
    }

    public function about(Request $request): string
    {
        return View::render('home/about', [
            'seo' => (new SeoService())->forPage('about'),
            'services' => Service::published(),
        ]);
    }

    public function faq(Request $request): string
    {
        $faqs = FAQ::published();
        $schema = (new SchemaService())->pageGraph('WebPage', [
            'path' => '/faq', 'title' => 'Frequently Asked Questions',
            'breadcrumbs' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'FAQ', 'item' => url('/faq')],
            ],
        ]);
        return View::render('home/faq', ['seo' => (new SeoService())->forPage('faq'), 'faqs' => $faqs, 'schema' => SchemaService::script($schema)]);
    }

    public function privacy(Request $request): string
    {
        return View::render('home/legal', ['seo' => (new SeoService())->forPage('privacy'), 'title' => 'Privacy Policy', 'type' => 'privacy']);
    }

    public function terms(Request $request): string
    {
        return View::render('home/legal', ['seo' => (new SeoService())->forPage('terms'), 'title' => 'Terms of Use', 'type' => 'terms']);
    }

    public function sitemap(Request $request): Response
    {
        return (new Response())->xml((new Sitemap())->build());
    }

    public function robots(Request $request): Response
    {
        $default = file_get_contents(dirname(__DIR__, 2) . '/public/robots.txt') ?: '';
        return (new Response())->text(Setting::get('robots_txt', $default));
    }

    public function llms(Request $request): Response
    {
        return (new Response())->text(file_get_contents(dirname(__DIR__, 2) . '/public/llms.txt') ?: '');
    }

    public function cv(Request $request): Response
    {
        $profile = DB::select('SELECT cv_file FROM profiles WHERE id=1');
        $configured = $profile['cv_file'] ?? null;
        $file = $configured ? dirname(__DIR__, 2) . '/public' . $configured : dirname(__DIR__, 2) . '/public/assets/docs/Samson-Musyoka-CV.pdf';
        if (!is_file($file)) {
            return (new Response())->status(404)->text('CV is being updated. Please contact hello@samsonmusyoka.dev.', 404);
        }
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="Samson-Musyoka-CV.pdf"');
        readfile($file);
        return (new Response())->setContent('');
    }
}
