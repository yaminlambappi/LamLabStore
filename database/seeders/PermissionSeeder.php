<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Services\PermissionSyncService;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(PermissionSyncService $permissionSyncService): void
    {
        $permissionSyncService->syncFromRoutes();

        Role::where('slug', 'admin')->first()?->permissions()->syncWithoutDetaching(Permission::pluck('id'));
    }
}
