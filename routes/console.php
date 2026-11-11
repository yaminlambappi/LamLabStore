<?php

use App\Services\PermissionSyncService;
use Illuminate\Support\Facades\Artisan;

Artisan::command('permissions:sync', function (PermissionSyncService $permissionSyncService) {
    $count = $permissionSyncService->syncFromRoutes();

    $this->info("Synced permissions: {$count} new.");
})->purpose('Create a permission row for every routed controller action');
