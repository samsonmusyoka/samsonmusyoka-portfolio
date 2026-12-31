<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class Post
{
    public static function paginate(int $page, int $perPage = 6): array
    {
        $page = max(1, $page);
        $offset = ($page - 1) * $perPage;
        $items = DB::all('SELECT * FROM posts WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP ORDER BY published_at DESC LIMIT ? OFFSET ?', [$perPage, $offset]);
        $total = (int)DB::scalar('SELECT COUNT(*) FROM posts WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP');
        return ['items' => $items, 'page' => $page, 'per_page' => $perPage, 'total' => $total, 'last_page' => max(1, (int)ceil($total / $perPage))];
    }

    public static function latest(int $limit = 3): array
    {
        return DB::all('SELECT * FROM posts WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP ORDER BY published_at DESC LIMIT ?', [$limit]);
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::select('SELECT * FROM posts WHERE slug=? AND is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP', [$slug]);
    }

    public static function related(array $post): array
    {
        return DB::all('SELECT * FROM posts WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP AND id<>? ORDER BY published_at DESC LIMIT 2', [$post['id']]);
    }

    public static function search(string $query): array
    {
        $term = '%' . $query . '%';
        return DB::all('SELECT * FROM posts WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP AND (title LIKE ? OR excerpt LIKE ? OR body LIKE ?) ORDER BY published_at DESC LIMIT 20', [$term, $term, $term]);
    }

    public static function byTag(string $tag): array
    {
        $posts = DB::all('SELECT * FROM posts WHERE is_published=1 AND COALESCE(published_at, CURRENT_TIMESTAMP) <= CURRENT_TIMESTAMP ORDER BY published_at DESC');
        return array_values(array_filter($posts, static function (array $post) use ($tag): bool {
            return in_array($tag, json_decode((string)$post['tags'], true) ?: [], true);
        }));
    }
}
