<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;
use App\Core\View;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Services\SchemaService;
use App\Services\SeoService;

final class BlogController
{
    public function index(Request $request, ?string $pageNumber = null): string
    {
        $page = max(1, (int)($pageNumber ?? $request->query('page', 1)));
        $data = Post::paginate($page);
        if ($page > $data['last_page']) {
            return (new ErrorController())->notFound();
        }
        $canonical = $page > 1 ? '/blog/page/' . $page : '/blog';
        $seo = (new SeoService())->forPage('blog', ['canonical' => $canonical]);
        return View::render('blog/index', ['seo' => $seo, 'data' => $data]);
    }

    public function show(Request $request, string $slug): string
    {
        $post = Post::findBySlug($slug);
        if (!$post) {
            return (new ErrorController())->notFound();
        }
        $path = '/blog/' . $post['slug'];
        $seo = (new SeoService())->forPage('blog', [
            'title' => $post['meta_title'] ?: $post['title'],
            'description' => $post['meta_description'] ?: $post['excerpt'],
            'canonical' => $path,
            'og_image' => $post['og_image'] ?: $post['cover_image'],
            'type' => 'article',
        ]);
        $breadcrumbs = [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => url('/blog')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $post['title'], 'item' => url($path)],
        ];
        $schema = (new SchemaService())->pageGraph('BlogPosting', [
            'path' => $path, 'title' => $post['title'], 'description' => $post['excerpt'],
            'image' => $post['cover_image'], 'date' => $post['published_at'], 'modified' => $post['updated_at'],
            'breadcrumbs' => $breadcrumbs,
        ]);
        return View::render('blog/show', [
            'seo' => $seo, 'schema' => SchemaService::script($schema), 'post' => $post,
            'tags' => json_decode((string)$post['tags'], true) ?: [], 'related' => Post::related($post),
            'toc' => markdown_headings((string)$post['body']),
            'service' => Service::published()[0] ?? null, 'project' => Project::featured(1)[0] ?? null,
            'breadcrumbs' => $breadcrumbs,
        ]);
    }

    public function tag(Request $request, string $tag): string
    {
        $posts = Post::byTag($tag);
        return View::render('blog/index', [
            'seo' => (new SeoService())->forPage('blog', ['title' => ucwords(str_replace('-', ' ', $tag)) . ' Articles | Samson Musyoka', 'canonical' => '/blog/tag/' . $tag]),
            'data' => ['items' => $posts, 'page' => 1, 'last_page' => 1, 'total' => count($posts)],
            'tag' => $tag,
        ]);
    }

    public function search(Request $request): string
    {
        $query = trim((string)$request->query('q', ''));
        $posts = $query !== '' ? Post::search($query) : [];
        return View::render('blog/search', [
            'seo' => (new SeoService())->forPage('blog', ['title' => 'Search | Samson Musyoka', 'canonical' => '/search', 'noindex' => true]),
            'posts' => $posts, 'query' => $query,
        ]);
    }

    public function rss(Request $request): Response
    {
        $posts = Post::latest(20);
        $xml = '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0"><channel>';
        $xml .= '<title>Samson Musyoka — Cloud & Automation</title><link>' . e(url('/blog')) . '</link><description>Practical cloud, DevOps and automation insights.</description>';
        foreach ($posts as $post) {
            $xml .= '<item><title>' . e($post['title']) . '</title><link>' . e(url('/blog/' . $post['slug'])) . '</link><guid>' . e(url('/blog/' . $post['slug'])) . '</guid><pubDate>' . e(gmdate('D, d M Y H:i:s T', strtotime((string)$post['published_at']))) . '</pubDate><description>' . e($post['excerpt']) . '</description></item>';
        }
        return (new Response())->xml($xml . '</channel></rss>');
    }
}
