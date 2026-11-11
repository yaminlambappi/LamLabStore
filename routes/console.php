<?php

use App\Services\PermissionSyncService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('permissions:sync', function (PermissionSyncService $permissionSyncService) {
    $count = $permissionSyncService->syncFromRoutes();

    $this->info("Synced permissions: {$count} new.");
})->purpose('Create a permission row for every routed controller action');

Schedule::command('catalog:publish-scheduled')->everyFiveMinutes()->withoutOverlapping();

Schedule::command('gumroad:reconcile --days=3')
    ->hourly()
    ->withoutOverlapping()
    ->when(fn () => filled(config('services.gumroad.access_token')));

Schedule::command('queue:prune-failed --hours=720')->daily();
Schedule::command('queue:prune-batches --hours=168')->daily();
Schedule::command('sanctum:prune-expired --hours=48')->daily();
Schedule::command('activitylog:clean')->weekly();
