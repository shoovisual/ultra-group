<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $primaryKey = 'key';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['key', 'value'];

    public static function defaults(): array
    {
        return [
            'phone' => '+255 771 077 077',
            'ppe_phone' => '+255 740 218 500',
            'whatsapp' => '+255 658 123 115',
            'email' => 'sales@ultrasolutions.co.tz',
            'address' => 'Delmonte Building, Mbezi Beach',
            'po_box' => 'P.O. Box 33569',
            'city' => 'Dar es Salaam',
            'country' => 'Tanzania',
            'website' => 'www.ultrasolutions.co.tz',
            'facebook' => '',
            'instagram' => '',
            'linkedin' => '',
            'twitter' => '',
            'youtube' => '',
            'tiktok' => '',
        ];
    }

    public static function all_values(): array
    {
        return Cache::rememberForever('settings', function () {
            if (! Schema::hasTable('settings')) {
                return static::defaults();
            }

            return array_merge(static::defaults(), static::query()->pluck('value', 'key')->all());
        });
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        $value = static::all_values()[$key] ?? null;

        return filled($value) ? $value : $default;
    }

    public static function put(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        Cache::forget('settings');
    }

    public static function telHref(?string $phone): string
    {
        return 'tel:'.preg_replace('/[^\d+]/', '', (string) $phone);
    }

    public static function whatsappHref(?string $phone, string $text = ''): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        return 'https://wa.me/'.$digits.($text !== '' ? '?text='.rawurlencode($text) : '');
    }

    public static function socials(): array
    {
        $links = [];

        foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'twitter' => 'X', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'] as $key => $label) {
            $url = static::get($key);

            if (filled($url)) {
                $links[$key] = ['label' => $label, 'url' => $url];
            }
        }

        return $links;
    }
}
