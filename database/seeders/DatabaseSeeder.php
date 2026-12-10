<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\RoleUser;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            MenuSeeder::class,
            PermissionSeeder::class,
            ContentSeeder::class,
            StudioOfferSeeder::class,
        ]);

        $admin = User::updateOrCreate(['userid' => 'superadmin'], [
            'name' => 'Super Admin',
            'email' => config('app.superadmin.email'),
            'password' => config('app.superadmin.password'),
            'is_active' => 1,
            'is_superuser' => 1,
            'can_access_admin_panel' => 1,
            'primary_role_id' => Role::where('slug', 'admin')->value('id'),
        ]);

        RoleUser::firstOrCreate(
            ['user_id' => $admin->id, 'role_id' => $admin->primary_role_id],
            ['is_primary' => 1]
        );

        app(\App\Services\Content\LamlabContentSeeder::class)->run();
    }
}
