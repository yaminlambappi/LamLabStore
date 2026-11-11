<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use App\Models\Order;
use App\Models\Page;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use App\Models\WebhookEvent;
use App\Services\Analytics\SalesAnalytics;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $is_admin_user = $user->is_superuser || session('role')?->slug === 'admin';
        $canSeeSales = $user->hasPermission('Commerce\OrderController@index');

        $stats = [
            'total_users' => User::staff()->count(),
            'active_users' => User::staff()->active()->count(),
        ];

        if ($is_admin_user) {
            $stats['inactive_users'] = $stats['total_users'] - $stats['active_users'];
            $stats['roles'] = Role::active()->count();
        }

        $data = compact('stats', 'is_admin_user', 'canSeeSales');

        if ($canSeeSales) {
            $range = in_array($request->input('range'), ['7d', '30d', '90d', '12m', 'ytd', 'custom'], true) ? $request->input('range') : '30d';
            $analytics = SalesAnalytics::forRange($range, $request->input('from'), $request->input('to'));

            $data += [
                'range' => $range,
                'analytics' => $analytics,
                'summary' => $analytics->summary(),
                'series' => $analytics->series(),
                'productPerformance' => $analytics->productPerformance(),
                'traffic' => $analytics->traffic(),
                'discountUsage' => $analytics->discountUsage(),
                'referrers' => $analytics->referrers(),
                'recentOrders' => $analytics->recentOrders(),
                'attention' => [
                    'unmapped_orders' => Order::where('needs_attention', true)->count(),
                    'failed_webhooks' => WebhookEvent::whereIn('status', [WebhookEvent::STATUS_FAILED, WebhookEvent::STATUS_REJECTED])->count(),
                    'new_enquiries' => ContactEnquiry::where('status', 'new')->count(),
                ],
                'checklist' => $this->launchChecklist(),
            ];
        }

        return view('dashboard.index', $data);
    }

    /**
     * @return array<int, array{label: string, done: bool, url: ?string}>
     */
    private function launchChecklist(): array
    {
        $published = Product::published()->count();

        return [
            ['label' => 'Gumroad webhook token configured (GUMROAD_WEBHOOK_TOKEN)', 'done' => filled(config('services.gumroad.webhook_token')), 'url' => route('gumroad.index')],
            ['label' => 'Gumroad API access token configured for sale verification (GUMROAD_ACCESS_TOKEN)', 'done' => filled(config('services.gumroad.access_token')), 'url' => route('gumroad.index')],
            ['label' => 'At least one product published', 'done' => $published > 0, 'url' => route('products.index')],
            ['label' => 'All published products mapped to Gumroad', 'done' => $published > 0 && Product::published()->whereNull('gumroad_url')->doesntExist(), 'url' => route('gumroad.index')],
            ['label' => 'Legal pages reviewed and published', 'done' => Page::where('footer_group', 'legal')->where('is_published', false)->doesntExist(), 'url' => route('pages.index')],
            ['label' => 'Outgoing mail configured (not the log driver)', 'done' => config('mail.default') !== 'log', 'url' => null],
        ];
    }
}
