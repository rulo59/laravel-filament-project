<?php

namespace App\Services;

use App\Models\Post;
use App\Models\Page;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\View;

class StaticGenerator
{
    protected string $staticPath;

    public function __construct()
    {
        $this->staticPath = public_path('static');

        // Crear directorio si no existe
        if (!File::exists($this->staticPath)) {
            File::makeDirectory($this->staticPath, 0755, true);
        }
    }

    /**
     * Genera el HTML estático de un post
     */
    public function generatePost(Post $post): bool
    {
        if (!$post->publicado) {
            return $this->deletePost($post);
        }

        try {
            $html = View::make('blog.show', ['post' => $post])->render();

            $directory = $this->staticPath . '/blog';
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $filePath = $directory . '/' . $post->slug . '.html';
            File::put($filePath, $html);

            return true;
        } catch (\Exception $e) {
            \Log::error('Error generando post estático: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Genera el HTML estático de una página
     */
    public function generatePage(Page $page): bool
    {
        if (!$page->publicado) {
            return $this->deletePage($page);
        }

        try {
            $html = View::make('pages.show', ['page' => $page])->render();

            $directory = $this->staticPath . '/pages';
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $filePath = $directory . '/' . $page->slug . '.html';
            File::put($filePath, $html);

            return true;
        } catch (\Exception $e) {
            \Log::error('Error generando página estática: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Genera el listado de posts (index)
     */
    public function generateBlogIndex(): bool
    {
        try {
            $posts = Post::where('publicado', true)
                ->orderBy('created_at', 'desc')
                ->get();

            $html = View::make('blog.index', ['posts' => $posts])->render();

            $directory = $this->staticPath . '/blog';
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            $filePath = $directory . '/index.html';
            File::put($filePath, $html);

            return true;
        } catch (\Exception $e) {
            \Log::error('Error generando blog index estático: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Elimina el archivo estático de un post
     */
    public function deletePost(Post $post): bool
    {
        $filePath = $this->staticPath . '/blog/' . $post->slug . '.html';

        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        return true;
    }

    /**
     * Elimina el archivo estático de una página
     */
    public function deletePage(Page $page): bool
    {
        $filePath = $this->staticPath . '/pages/' . $page->slug . '.html';

        if (File::exists($filePath)) {
            File::delete($filePath);
        }

        return true;
    }

    /**
     * Regenera todos los estáticos (posts, páginas, blog index)
     */
    public function regenerateAll(): array
    {
        $stats = [
            'posts' => 0,
            'pages' => 0,
            'errors' => 0,
        ];

        // Limpiar directorio estático
        if (File::exists($this->staticPath)) {
            File::deleteDirectory($this->staticPath);
            File::makeDirectory($this->staticPath, 0755, true);
        }

        // Generar todos los posts publicados
        Post::where('publicado', true)->each(function ($post) use (&$stats) {
            if ($this->generatePost($post)) {
                $stats['posts']++;
            } else {
                $stats['errors']++;
            }
        });

        // Generar todas las páginas publicadas
        Page::where('publicado', true)->each(function ($page) use (&$stats) {
            if ($this->generatePage($page)) {
                $stats['pages']++;
            } else {
                $stats['errors']++;
            }
        });

        // Generar blog index
        $this->generateBlogIndex();

        // Guardar metadata
        $this->saveMetadata($stats);

        return $stats;
    }

    /**
     * Guarda metadata sobre la última generación
     */
    protected function saveMetadata(array $stats): void
    {
        $metadata = [
            'last_build' => now()->toIso8601String(),
            'stats' => $stats,
        ];

        File::put(
            $this->staticPath . '/_last_build.json',
            json_encode($metadata, JSON_PRETTY_PRINT)
        );
    }

    /**
     * Obtiene la metadata de la última generación
     */
    public function getMetadata(): ?array
    {
        $file = $this->staticPath . '/_last_build.json';

        if (!File::exists($file)) {
            return null;
        }

        return json_decode(File::get($file), true);
    }
}
