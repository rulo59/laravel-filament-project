<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'cabecera',
        'titular',
        'slug',
        'contenido',
        'facebook',
        'twitter',
        'instagram',
        'linkedin',
        'publicado',
    ];

    protected $casts = [
        'publicado' => 'boolean',
    ];

    // Método para obtener la ruta pública del post
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
