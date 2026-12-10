<?php

namespace App\Console\Commands;

use App\Services\Content\LamlabContentSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SeedLamlabContent extends Command
{
    protected $signature = 'lamlab:seed-content
        {--dry-run : Print what would change and write nothing}
        {--force : Update rows even when the content hash matches}
        {--strict : Fail if public copy still contains an [[OWNER:]] placeholder}
        {--no-snapshot : Skip the JSON backup}
        {--rollback= : Restore a snapshot file from storage/seed-backups}
        {--path= : Read this content file instead of the default}';

    protected $description = 'Upsert LamLab marketing content from the version-controlled content file';

    public function handle(LamlabContentSeeder $seeder): int
    {
        $dry = (bool) $this->option('dry-run');

        try {
            $report = $seeder->run([
                'dry_run' => $dry,
                'force' => (bool) $this->option('force'),
                'strict' => (bool) $this->option('strict'),
                'snapshot' => ! $dry && ! $this->option('no-snapshot'),
                'rollback' => $this->option('rollback') ?: null,
                'path' => $this->option('path') ?: null,
                'write_report' => ! $dry,
            ]);
        } catch (\Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->line($report->markdown());

        if ($report->mode !== 'dry-run' && $report->mode !== 'rollback') {
            $this->line('Cleared cache keys: storefront:nav, storefront:footer, storefront:sitemap-pages.');
            if (! app()->runningUnitTests()) {
                Artisan::call('view:clear');
                $this->line('Cleared compiled views. Config, route, and Cloudflare caches are unchanged.');
            }
        }

        return self::SUCCESS;
    }
}
