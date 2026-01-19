<?php

namespace App\Observers;

use App\Models\Post;
use App\Services\StaticGenerator;

class PostObserver
{
    protected StaticGenerator $generator;

    public function __construct(StaticGenerator $generator)
    {
        $this->generator = $generator;
    }

    /**
     * Handle the Post "saved" event.
     */
    public function saved(Post $post): void
    {
        // Regenerar el archivo estático del post
        $this->generator->generatePost($post);

        // Regenerar el index del blog
        $this->generator->generateBlogIndex();
    }

    /**
     * Handle the Post "deleted" event.
     */
    public function deleted(Post $post): void
    {
        // Eliminar el archivo estático
        $this->generator->deletePost($post);

        // Regenerar el index del blog
        $this->generator->generateBlogIndex();
    }
}
