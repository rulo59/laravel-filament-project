<?php

namespace App\Observers;

use App\Models\Page;
use App\Services\StaticGenerator;

class PageObserver
{
    protected StaticGenerator $generator;

    public function __construct(StaticGenerator $generator)
    {
        $this->generator = $generator;
    }

    /**
     * Handle the Page "saved" event.
     */
    public function saved(Page $page): void
    {
        // Regenerar el archivo estático de la página
        $this->generator->generatePage($page);
    }

    /**
     * Handle the Page "deleted" event.
     */
    public function deleted(Page $page): void
    {
        // Eliminar el archivo estático
        $this->generator->deletePage($page);
    }
}
