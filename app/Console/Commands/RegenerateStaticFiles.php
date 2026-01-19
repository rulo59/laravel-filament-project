<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\StaticGenerator;

class RegenerateStaticFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'static:regenerate {--force : Forzar regeneración sin confirmación}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Regenera todos los archivos estáticos (posts, páginas, blog index)';

    /**
     * Execute the console command.
     */
    public function handle(StaticGenerator $generator): int
    {
        if (!$this->option('force')) {
            if (!$this->confirm('¿Estás seguro de regenerar todos los archivos estáticos?', true)) {
                $this->info('Operación cancelada.');
                return self::SUCCESS;
            }
        }

        $this->info('🔄 Iniciando regeneración de archivos estáticos...');
        $this->newLine();

        $stats = $generator->regenerateAll();

        $this->newLine();
        $this->info('✅ Regeneración completada:');
        $this->line("   📝 Posts generados: {$stats['posts']}");
        $this->line("   📄 Páginas generadas: {$stats['pages']}");

        if ($stats['errors'] > 0) {
            $this->error("   ❌ Errores: {$stats['errors']}");
        }

        $this->newLine();
        $this->info('📁 Archivos guardados en: public/static/');

        return self::SUCCESS;
    }
}
