<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class Project
{
    public static function published(int $limit = 100, int $offset = 0): array
    {
        return DB::all('SELECT * FROM projects WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP ORDER BY published_at DESC LIMIT ? OFFSET ?', [$limit, $offset]);
    }

    public static function featured(int $limit = 3): array
    {
        return DB::all('SELECT * FROM projects WHERE is_published=1 AND is_featured=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP ORDER BY published_at DESC LIMIT ?', [$limit]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::select('SELECT * FROM projects WHERE slug=? AND is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP', [$slug]);
    }

    public static function related(array $project, int $limit = 3): array
    {
        return DB::all('SELECT * FROM projects WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP AND id<>? AND (category=? OR service_slug=?) ORDER BY published_at DESC LIMIT ?', [$project['id'], $project['category'], $project['service_slug'], $limit]);
    }

    public static function categories(): array
    {
        return DB::all('SELECT category, COUNT(*) AS total FROM projects WHERE is_published=1 GROUP BY category ORDER BY category');
    }

    public static function caseStudy(string $slug): ?array
    {
        return DB::select('SELECT c.*, p.title, p.slug AS project_slug, p.summary, p.cover_image, p.tech_stack FROM case_studies c JOIN projects p ON p.id=c.project_id WHERE c.slug=? AND c.is_published=1 AND p.is_published=1', [$slug]);
    }

    public static function caseStudies(): array
    {
        return DB::all('SELECT c.*, p.title, p.slug AS project_slug, p.summary, p.cover_image FROM case_studies c JOIN projects p ON p.id=c.project_id WHERE c.is_published=1 AND p.is_published=1 ORDER BY c.created_at DESC');
    }
}
