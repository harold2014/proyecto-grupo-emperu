<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        return array_key_exists($key, $all) ? $all[$key] : $default;
    }

    public static function enabled(string $key, bool $default = true): bool
    {
        $all = static::allCached();
        if (! array_key_exists($key, $all)) {
            return $default;
        }

        return ! in_array($all[$key], [false, 0, '0', '', null], true);
    }

    public static function putValue(string $key, mixed $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => is_array($value) || is_bool($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value]
        );
        Cache::forget('settings.all');
    }

    public static function allCached(): array
    {
        return Cache::remember('settings.all', 60, function () {
            return static::query()->pluck('value', 'key')->map(function ($value) {
                $decoded = json_decode((string) $value, true);

                return json_last_error() === JSON_ERROR_NONE ? $decoded : $value;
            })->all();
        });
    }
}
