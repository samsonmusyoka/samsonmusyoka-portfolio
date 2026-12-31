<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class Service
{
    public static function published(): array
    {
        return DB::all('SELECT * FROM services WHERE is_published=1 ORDER BY sort_order, id');
    }

    public static function findBySlug(string $slug): ?array
    {
        return DB::select('SELECT * FROM services WHERE slug=? AND is_published=1', [$slug]);
    }
}
