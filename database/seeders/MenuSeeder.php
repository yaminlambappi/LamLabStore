<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Role;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Top-level menus, keyed by title. `roles` lists the role slugs that see the menu
     * (superusers see everything).
     */
    private const MENUS = [
        'Dashboard' => [
            'route_name' => 'dashboard',
            'menu_icon' => 'element-11',
            'menu_order' => 1,
            'roles' => ['admin', 'user'],
        ],
        'Users' => [
            'menu_icon' => 'people',
            'menu_order' => 99,
            'roles' => ['admin'],
            'children' => [
                'Manage' => ['route_name' => 'users.index', 'menu_order' => 1],
            ],
        ],
        'Admin Console' => [
            'menu_icon' => 'security-user',
            'menu_order' => 100,
            'roles' => ['admin'],
            'children' => [
                'Menus' => ['route_name' => 'menus.index', 'menu_order' => 1],
                'Permission' => ['route_name' => 'permissions.index', 'menu_order' => 2],
                'User Roles' => ['route_name' => 'user-roles.index', 'menu_order' => 3],
            ],
        ],
    ];

    public function run(): void
    {
        $roles = Role::pluck('id', 'slug');

        foreach (self::MENUS as $title => $config) {
            $menu = $this->upsert($title, $config);
            $menu_ids = [$menu->id];

            foreach ($config['children'] ?? [] as $child_title => $child) {
                $menu_ids[] = $this->upsert($child_title, $child + ['parent_menu_id' => $menu->id])->id;
            }

            foreach ($config['roles'] as $slug) {
                if ($role_id = $roles[$slug] ?? null) {
                    Role::find($role_id)->menus()->syncWithoutDetaching($menu_ids);
                }
            }
        }
    }

    private function upsert(string $title, array $config): Menu
    {
        return Menu::updateOrCreate(
            ['title' => $title, 'parent_menu_id' => $config['parent_menu_id'] ?? null],
            [
                'route_name' => $config['route_name'] ?? null,
                'menu_icon' => $config['menu_icon'] ?? null,
                'menu_order' => $config['menu_order'],
                'is_active' => 1,
            ]
        );
    }
}
