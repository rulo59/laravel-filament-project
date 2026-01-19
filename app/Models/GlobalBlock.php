<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class GlobalBlock extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'blocks',
        'is_active',
    ];

    protected $casts = [
        'blocks' => 'array',
        'is_active' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($globalBlock) {
            if (empty($globalBlock->slug)) {
                $globalBlock->slug = Str::slug($globalBlock->name);
            }
        });
    }

    /**
     * Scope para bloques activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
