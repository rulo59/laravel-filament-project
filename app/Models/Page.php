<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'titulo',
        'slug',
        'bloques',
        'publicado',
    ];

    protected $casts = [
        'bloques' => 'array',
        'publicado' => 'boolean',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }
}
