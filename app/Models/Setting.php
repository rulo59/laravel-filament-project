<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    protected $fillable = ['key', 'value', 'group'];

    /**
     * Obtener un valor de configuración
     */
    public static function get(string $key, $default = null)
    {
        return Cache::rememberForever("setting.{$key}", function () use ($key, $default) {
            $setting = static::where('key', $key)->first();

            if (!$setting) {
                return $default;
            }

            // Si el valor es null o vacío, devolver el default
            if (empty($setting->value) && $setting->value !== '0') {
                return $default;
            }

            // Intentar decodificar JSON
            $decoded = json_decode($setting->value, true);

            // Si la decodificación fue exitosa y no es null, devolver el valor decodificado
            if (json_last_error() === JSON_ERROR_NONE && $decoded !== null) {
                return $decoded;
            }

            // Si no es JSON válido, devolver el valor raw
            return $setting->value;
        });
    }

    /**
     * Establecer un valor de configuración
     */
    public static function set(string $key, $value, string $group = 'general'): void
    {
        $value = is_array($value) ? json_encode($value) : $value;

        static::updateOrCreate(
            ['key' => $key],
            ['value' => $value, 'group' => $group]
        );

        Cache::forget("setting.{$key}");
    }

    /**
     * Obtener todos los settings de un grupo
     */
    public static function getGroup(string $group): array
    {
        return Cache::rememberForever("settings.group.{$group}", function () use ($group) {
            return static::where('group', $group)
                ->get()
                ->mapWithKeys(function ($setting) {
                    $value = json_decode($setting->value, true);
                    return [$setting->key => $value ?? $setting->value];
                })
                ->toArray();
        });
    }

    /**
     * Limpiar cache de settings
     */
    public static function clearCache(): void
    {
        Cache::flush();
    }

    /**
     * Boot del modelo
     */
    protected static function booted(): void
    {
        static::saved(function () {
            static::clearCache();
        });

        static::deleted(function () {
            static::clearCache();
        });
    }
}
