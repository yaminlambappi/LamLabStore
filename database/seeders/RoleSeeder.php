<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin' => 'Admin', 'user' => 'User'] as $slug => $title) {
            Role::updateOrCreate(['slug' => $slug], ['title' => $title, 'is_active' => 1]);
        }
    }
}
