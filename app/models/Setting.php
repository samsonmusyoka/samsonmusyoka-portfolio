<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\DB;

class Setting
{
    public static function get(string $key, string $default = ''): string
    {
        $keyColumn = DB::quoteIdentifier('key');
        $row = DB::select('SELECT value FROM settings WHERE ' . $keyColumn . '=?', [$key]);
        return $row['value'] ?? $default;
    }

    public static function all(): array
    {
        $result = [];
        $keyColumn = DB::quoteIdentifier('key');
        foreach (DB::all('SELECT ' . $keyColumn . ', value FROM settings ORDER BY ' . $keyColumn) as $row) {
            $result[$row['key']] = $row['value'];
        }
        return $result;
    }

    public static function set(string $key, string $value): void
    {
        $keyColumn = DB::quoteIdentifier('key');
        $existing = DB::select('SELECT id FROM settings WHERE ' . $keyColumn . '=?', [$key]);
        if ($existing) {
            DB::update('settings', (int)$existing['id'], ['value' => $value, 'updated_by' => (int)($_SESSION['admin_id'] ?? null)]);
        } else {
            DB::insert('settings', ['key' => $key, 'value' => $value, 'created_by' => (int)($_SESSION['admin_id'] ?? null), 'updated_by' => (int)($_SESSION['admin_id'] ?? null)]);
        }
    }
}
