<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    public const CACHE_KEY = 'wisatakita.settings.all';

    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
        'type',
    ];

    public static function allCached(): array
    {
        if (! Schema::hasTable('settings')) {
            return [];
        }

        return Cache::remember(self::CACHE_KEY, now()->addHours(6), function () {
            return self::query()->pluck('value', 'key')->toArray();
        });
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = self::allCached();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', ?string $label = null, string $type = 'text'): void
    {
        $stored = is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (string) $value;

        self::query()->updateOrCreate(
            ['key' => $key],
            array_filter([
                'value' => $stored,
                'group' => $group,
                'label' => $label ?? ucwords(str_replace('_', ' ', $key)),
                'type' => $type,
            ], fn ($v) => $v !== null)
        );

        self::clearCache();
    }

    public static function bankAccounts(): array
    {
        $raw = self::getValue('payment_bank_accounts');
        if ($raw) {
            $decoded = json_decode((string) $raw, true);
            if (is_array($decoded) && count($decoded) > 0) {
                return array_values(array_filter($decoded, fn ($item) => ! empty($item['bank_name']) && ! empty($item['account_number'])));
            }
        }

        return [
            [
                'bank_name' => 'Bank BCA',
                'account_number' => '8470123456',
                'account_holder' => 'PT WisataKita Nusantara',
                'is_active' => true,
            ],
            [
                'bank_name' => 'Bank Mandiri',
                'account_number' => '1370009876543',
                'account_holder' => 'PT WisataKita Nusantara',
                'is_active' => true,
            ],
        ];
    }

    public static function activeBankAccounts(): array
    {
        return array_values(array_filter(
            self::bankAccounts(),
            fn ($item) => ($item['is_active'] ?? true) === true
        ));
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}
