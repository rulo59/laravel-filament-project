<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Symfony\Component\HttpFoundation\Response;

class ServeStaticIfExists
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Solo aplicar a métodos GET
        if ($request->method() !== 'GET') {
            return $next($request);
        }

        // Ignorar rutas del admin
        if ($request->is('admin/*')) {
            return $next($request);
        }

        // Construir la ruta del archivo estático
        $path = $request->path();
        $staticFile = public_path('static/' . $path . '.html');

        // Si es la raíz del blog, buscar index.html
        if ($path === 'blog') {
            $staticFile = public_path('static/blog/index.html');
        }

        // Si existe el archivo estático, servirlo
        if (File::exists($staticFile)) {
            return response(File::get($staticFile), 200)
                ->header('Content-Type', 'text/html')
                ->header('X-Static-Cache', 'HIT');
        }

        // Si no existe, continuar con la solicitud normal
        return $next($request);
    }
}
