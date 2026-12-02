<?php

use App\Models\Menu;
use Database\Seeders\MenuSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('menus')) {
            return;
        }

        $catalogue = Menu::query()->whereIn('title', [
            'Catalog', 'Products', 'Categories', 'Tags', 'Bundles', 'Collections',
            'Sales', 'Orders', 'Customers', 'Discount codes', 'Gumroad', 'Webhook events',
        ])->pluck('id');

        Menu::query()->whereIn('id', $catalogue)->orWhereIn('parent_menu_id', $catalogue)->update(['is_active' => 0]);

        (new MenuSeeder)->run();

        if (Schema::hasTable('studio_settings')) {
            \Illuminate\Support\Facades\DB::table('studio_settings')->update([
                'intro' => 'LamLab is an independent software studio. The work is custom software, full-stack web development, backend and API engineering, AI integration, and SaaS product engineering.',
            ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('menus')) {
            Menu::query()->whereIn('title', ['Catalog', 'Sales'])->update(['is_active' => 1]);
        }
    }
};
