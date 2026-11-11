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
        'Catalog' => [
            'menu_icon' => 'shop',
            'menu_order' => 10,
            'roles' => ['admin'],
            'children' => [
                'Products' => ['route_name' => 'products.index', 'menu_order' => 1],
                'Categories' => ['route_name' => 'categories.index', 'menu_order' => 2],
                'Tags' => ['route_name' => 'tags.index', 'menu_order' => 3],
                'Bundles' => ['route_name' => 'bundles.index', 'menu_order' => 4],
                'Collections' => ['route_name' => 'collections.index', 'menu_order' => 5],
            ],
        ],
        'Sales' => [
            'menu_icon' => 'dollar',
            'menu_order' => 20,
            'roles' => ['admin'],
            'children' => [
                'Orders' => ['route_name' => 'orders.index', 'menu_order' => 1],
                'Customers' => ['route_name' => 'customers.index', 'menu_order' => 2],
                'Discount codes' => ['route_name' => 'discounts.index', 'menu_order' => 3],
                'Gumroad' => ['route_name' => 'gumroad.index', 'menu_order' => 4],
                'Webhook events' => ['route_name' => 'webhook-events.index', 'menu_order' => 5],
            ],
        ],
        'Engagement' => [
            'menu_icon' => 'message-text-2',
            'menu_order' => 30,
            'roles' => ['admin'],
            'children' => [
                'Enquiries' => ['route_name' => 'enquiries.index', 'menu_order' => 1],
                'Newsletter' => ['route_name' => 'newsletter-subscribers.index', 'menu_order' => 2],
            ],
        ],
        'Content' => [
            'menu_icon' => 'notepad-edit',
            'menu_order' => 40,
            'roles' => ['admin'],
            'children' => [
                'Pages' => ['route_name' => 'pages.index', 'menu_order' => 1],
                'FAQs' => ['route_name' => 'faqs.index', 'menu_order' => 2],
                'Blog posts' => ['route_name' => 'posts.index', 'menu_order' => 3],
                'Testimonials' => ['route_name' => 'testimonials.index', 'menu_order' => 4],
                'Store settings' => ['route_name' => 'settings.edit', 'menu_order' => 5],
            ],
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
