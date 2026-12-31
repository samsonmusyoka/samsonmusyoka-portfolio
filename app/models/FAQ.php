<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class FAQ
{
    public static function published(): array
    {
        return DB::all('SELECT * FROM faqs WHERE is_published=1 ORDER BY sort_order, id');
    }
}
