<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalonSetting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $row = static::where('key', $key)->first();
        return $row ? ($row->value ?? $default) : $default;
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    public static function allSettings(): array
    {
        return static::pluck('value', 'key')->map(fn($v) => $v ?? '')->toArray();
    }
}
