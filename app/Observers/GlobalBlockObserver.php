<?php

namespace App\Observers;

use App\Models\GlobalBlock;
use App\Models\Page;
use App\Services\StaticGenerator;

class GlobalBlockObserver
{
    protected $staticGenerator;

    public function __construct(StaticGenerator $staticGenerator)
    {
        $this->staticGenerator = $staticGenerator;
    }

    /**
     * Handle the GlobalBlock "created" event.
     */
    public function created(GlobalBlock $globalBlock): void
    {
        $this->regeneratePagesUsingBlock($globalBlock);
    }

    /**
     * Handle the GlobalBlock "updated" event.
     */
    public function updated(GlobalBlock $globalBlock): void
    {
        $this->regeneratePagesUsingBlock($globalBlock);
    }

    /**
     * Handle the GlobalBlock "deleted" event.
     */
    public function deleted(GlobalBlock $globalBlock): void
    {
        $this->regeneratePagesUsingBlock($globalBlock);
    }

    /**
     * Regenerar páginas que usan este bloque global
     */
    protected function regeneratePagesUsingBlock(GlobalBlock $globalBlock): void
    {
        // Buscar todas las páginas que referencian este bloque global
        $pages = Page::where('publicado', true)
            ->where('bloques', 'like', '%"global_block_id":' . $globalBlock->id . '%')
            ->get();

        foreach ($pages as $page) {
            try {
                $this->staticGenerator->generatePageStatic($page);
            } catch (\Exception $e) {
                \Log::error("Error regenerando página {$page->slug} tras cambio en bloque global {$globalBlock->slug}: " . $e->getMessage());
            }
        }
    }

    /**
     * Handle the GlobalBlock "restored" event.
     */
    public function restored(GlobalBlock $globalBlock): void
    {
        $this->regeneratePagesUsingBlock($globalBlock);
    }

    /**
     * Handle the GlobalBlock "force deleted" event.
     */
    public function forceDeleted(GlobalBlock $globalBlock): void
    {
        $this->regeneratePagesUsingBlock($globalBlock);
    }
}
