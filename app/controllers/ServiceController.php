<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Models\Project;
use App\Models\Service;
use App\Services\SchemaService;
use App\Services\SeoService;

final class ServiceController
{
    public function index(Request $request): string
    {
        return View::render('services/index', [
            'seo' => (new SeoService())->forPage('services'),
            'services' => Service::published(),
        ]);
    }

    public function show(Request $request, string $slug): string
    {
        $service = Service::findBySlug($slug);
        if (!$service) {
            return (new ErrorController())->notFound();
        }
        $path = '/services/' . $service['slug'];
        $seo = (new SeoService())->forPage('services', [
            'title' => $service['meta_title'] ?: ($service['title'] . ' Kenya | Samson Musyoka'),
            'description' => $service['meta_description'] ?: $service['summary'],
            'canonical' => $path,
            'og_image' => $service['og_image'] ?: '/assets/img/og-default.svg',
        ]);
        $breadcrumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Services', 'item' => url('/services')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $service['title'], 'item' => url($path)],
        ];
        $schema = (new SchemaService())->pageGraph('Service', [
            'path' => $path, 'title' => $service['title'], 'slug' => $service['slug'],
            'description' => $service['summary'], 'breadcrumbs' => $breadcrumbs,
        ]);
        return View::render('services/show', [
            'seo' => $seo,
            'schema' => SchemaService::script($schema),
            'service' => $service,
            'breadcrumbs' => $breadcrumbs,
            'projects' => Project::published(3),
        ]);
    }
}
