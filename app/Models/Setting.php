<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $table = 'website_settings';

    protected $fillable = ['group', 'key', 'value'];

    private const CACHE_KEY = 'website_settings.all';

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = Cache::rememberForever(self::CACHE_KEY, fn () => static::query()->pluck('value', 'key')->all());

        return $all[$key] ?? $default;
    }

    public static function put(string $key, ?string $value, string $group = 'general'): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value, 'group' => $group]);
        Cache::forget(self::CACHE_KEY);
    }

    /** Build a click-to-WhatsApp URL from the configured number. */
    public static function whatsappUrl(?string $message = null): ?string
    {
        $number = preg_replace('/\D+/', '', (string) static::get('whatsapp_number'));
        if ($number === '') {
            return null;
        }

        $text = $message ?? static::get('whatsapp_default_message', '');

        return 'https://wa.me/'.$number.($text ? '?text='.rawurlencode($text) : '');
    }
}
