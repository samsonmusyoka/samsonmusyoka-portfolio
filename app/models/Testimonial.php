<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class Testimonial
{
    public static function published(): array
    {
        return DB::all('SELECT * FROM testimonials WHERE is_published=1 ORDER BY id DESC');
    }
}
