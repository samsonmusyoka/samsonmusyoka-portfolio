<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class MediaAsset
{
    public static function all(): array
    {
        return DB::all('SELECT * FROM media_assets ORDER BY slot, id');
    }

    public static function hero(): ?array
    {
        return DB::select("SELECT * FROM media_assets WHERE active=1 AND slot='hero-cloud' ORDER BY id DESC LIMIT 1");
    }
}
