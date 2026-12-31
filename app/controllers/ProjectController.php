<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\View;
use App\Models\Project;
use App\Models\Service;
use App\Services\SchemaService;
use App\Services\SeoService;

final class ProjectController
{
    public function index(Request $request): string
    {
        $category = (string)$request->query('category', '');
        $projects = Project::published();
        if ($category !== '') {
            $projects = array_values(array_filter($projects, static fn(array $p): bool => $p['category'] === $category));
        }
        return View::render('projects/index', [
            'seo' => (new SeoService())->forPage('projects'),
            'projects' => $projects,
            'categories' => Project::categories(),
            'activeCategory' => $category,
        ]);
    }

    public function category(Request $request, string $categorySlug): string
    {
        $projects = array_values(array_filter(Project::published(), static fn(array $project): bool => slugify((string)$project['category']) === $categorySlug));
        if (!$projects) {
            return (new ErrorController())->notFound();
        }
        $category = $projects[0]['category'];
        return View::render('projects/index', [
            'seo' => (new SeoService())->forPage('projects', ['title' => $category . ' Projects | Samson Musyoka', 'canonical' => '/projects/category/' . $categorySlug]),
            'projects' => $projects,
            'categories' => Project::categories(),
            'activeCategory' => $category,
        ]);
    }

    public function show(Request $request, string $slug): string
    {
        $project = Project::findBySlug($slug);
        if (!$project) {
            return (new ErrorController())->notFound();
        }
        $path = '/projects/' . $project['slug'];
        $metrics = json_decode((string)$project['metrics'], true) ?: [];
        $seo = (new SeoService())->forPage('projects', [
            'title' => $project['meta_title'] ?: $project['title'],
            'description' => $project['meta_description'] ?: $project['summary'],
            'canonical' => $path,
            'og_image' => $project['og_image'] ?: $project['cover_image'],
            'type' => 'article',
        ]);
        $breadcrumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Projects', 'item' => url('/projects')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $project['title'], 'item' => url($path)],
        ];
        $schema = (new SchemaService())->pageGraph('CreativeWork', [
            'path' => $path, 'title' => $project['title'], 'description' => $project['summary'],
            'image' => $project['cover_image'], 'date' => $project['published_at'],
            'keywords' => json_decode((string)$project['tech_stack'], true) ?: [], 'breadcrumbs' => $breadcrumbs,
        ]);
        return View::render('projects/show', [
            'seo' => $seo, 'schema' => SchemaService::script($schema), 'project' => $project,
            'metrics' => $metrics, 'techStack' => json_decode((string)$project['tech_stack'], true) ?: [],
            'service' => $project['service_slug'] ? Service::findBySlug((string)$project['service_slug']) : null,
            'related' => Project::related($project), 'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public function caseStudies(Request $request): string
    {
        return View::render('projects/case-studies', [
            'seo' => (new SeoService())->forPage('case-studies'),
            'caseStudies' => Project::caseStudies(),
        ]);
    }

    public function caseStudy(Request $request, string $slug): string
    {
        $case = Project::caseStudy($slug);
        if (!$case) {
            return (new ErrorController())->notFound();
        }
        $path = '/case-studies/' . $case['slug'];
        $seo = (new SeoService())->forPage('case-studies', [
            'title' => $case['title'] . ' — Case Study',
            'description' => excerpt($case['outcome'] ?? $case['summary'] ?? ''),
            'canonical' => $path,
        ]);
        $breadcrumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Case Studies', 'item' => url('/case-studies')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $case['title'], 'item' => url($path)],
        ];
        $schema = (new SchemaService())->pageGraph('CreativeWork', [
            'path' => $path, 'title' => $case['title'], 'description' => $case['summary'],
            'image' => $case['cover_image'], 'date' => $case['created_at'],
            'keywords' => json_decode((string)$case['tech_stack'], true) ?: [], 'breadcrumbs' => $breadcrumbs,
        ]);
        return View::render('projects/case-study', compact('seo', 'schema', 'case', 'breadcrumbs'));
    }
}
