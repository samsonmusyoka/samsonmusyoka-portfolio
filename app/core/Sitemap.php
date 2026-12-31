<?php
declare(strict_types=1);

namespace App\Core;

final class Sitemap
{
    public function build(): string
    {
        $urls = [
            ['loc' => '/', 'lastmod' => date('c')],
            ['loc' => '/about', 'lastmod' => date('c')],
            ['loc' => '/services', 'lastmod' => date('c')],
            ['loc' => '/projects', 'lastmod' => date('c')],
            ['loc' => '/case-studies', 'lastmod' => date('c')],
            ['loc' => '/blog', 'lastmod' => date('c')],
            ['loc' => '/contact', 'lastmod' => date('c')],
            ['loc' => '/faq', 'lastmod' => date('c')],
            ['loc' => '/privacy', 'lastmod' => date('c')],
            ['loc' => '/terms', 'lastmod' => date('c')],
        ];
        foreach (DB::all('SELECT slug, updated_at FROM services WHERE is_published=1') as $row) {
            $urls[] = ['loc' => '/services/' . $row['slug'], 'lastmod' => $row['updated_at']];
        }
        foreach (DB::all('SELECT slug, updated_at FROM projects WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP') as $row) {
            $urls[] = ['loc' => '/projects/' . $row['slug'], 'lastmod' => $row['updated_at']];
        }
        foreach (DB::all('SELECT c.slug, c.updated_at FROM case_studies c WHERE c.is_published=1') as $row) {
            $urls[] = ['loc' => '/case-studies/' . $row['slug'], 'lastmod' => $row['updated_at']];
        }
        foreach (DB::all('SELECT slug, updated_at FROM posts WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP') as $row) {
            $urls[] = ['loc' => '/blog/' . $row['slug'], 'lastmod' => $row['updated_at']];
        }

        return self::fromUrls($urls);
    }

    public static function fromUrls(array $urls): string
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $entry) {
            $xml .= '  <url><loc>' . e(url($entry['loc'])) . '</loc><lastmod>' . e(gmdate('c', strtotime((string)$entry['lastmod']))) . '</lastmod></url>' . "\n";
        }
        return $xml . '</urlset>';
    }
}
