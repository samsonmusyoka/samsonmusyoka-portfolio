<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\DB;
use App\Core\SEO;

final class SeoService
{
    public function forPage(string $pageKey, array $overrides = []): array
    {
        $defaults = require dirname(__DIR__, 2) . '/config/seo.php';
        $default = $defaults[$pageKey] ?? ['title' => 'Samson Musyoka', 'description' => 'Cloud engineering, automation and ICT consulting from Kenya.'];
        $meta = DB::select('SELECT * FROM page_meta WHERE page_key = ?', [$pageKey]) ?? [];
        $title = $overrides['title'] ?? ($meta['title'] ?? $default['title']);
        $description = $overrides['description'] ?? ($meta['description'] ?? $default['description']);
        $canonical = $overrides['canonical'] ?? ($meta['canonical_override'] ?? current_path());
        return [
            'title' => SEO::title((string)$title),
            'description' => SEO::description((string)$description),
            'canonical' => SEO::absolute((string)$canonical),
            'og_image' => SEO::absolute((string)($overrides['og_image'] ?? $meta['og_image'] ?? '/assets/img/og/default.png')),
            'noindex' => (bool)($overrides['noindex'] ?? $meta['noindex'] ?? false),
            'type' => $overrides['type'] ?? 'website',
        ];
    }
}
