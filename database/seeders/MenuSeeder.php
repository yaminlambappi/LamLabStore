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
        'Studio' => [
            'menu_icon' => 'code',
            'menu_order' => 25,
            'roles' => ['admin'],
            'children' => [
                'Homepage' => ['route_name' => 'studio-settings.edit', 'menu_order' => 1],
                'Offers' => ['route_name' => 'offers.index', 'menu_order' => 2],
                'Services' => ['route_name' => 'services.index', 'menu_order' => 2],
                'Service categories' => ['route_name' => 'service-categories.index', 'menu_order' => 3],
                'Project leads' => ['route_name' => 'project-leads.index', 'menu_order' => 4],
                'Portfolio profile' => ['route_name' => 'portfolio-profile.edit', 'menu_order' => 5],
                'Skills' => ['route_name' => 'portfolio-skills.index', 'menu_order' => 6],
                'Experience' => ['route_name' => 'work-experiences.index', 'menu_order' => 7],
                'Education' => ['route_name' => 'educations.index', 'menu_order' => 8],
                'Projects' => ['route_name' => 'portfolio-projects.index', 'menu_order' => 9],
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
                'Site settings' => ['route_name' => 'settings.edit', 'menu_order' => 5],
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
