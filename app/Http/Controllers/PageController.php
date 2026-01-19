<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function show(Page $page)
    {
        // Verificar que la página esté publicada
        if (!$page->publicado) {
            abort(404);
        }

        return view('pages.show', compact('page'));
    }
}
