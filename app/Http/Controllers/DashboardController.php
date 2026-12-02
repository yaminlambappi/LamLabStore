<?php

namespace App\Http\Controllers;

use App\Models\ContactEnquiry;
use App\Models\PortfolioProject;
use App\Models\ProjectLead;
use App\Models\Role;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $is_admin_user = $user->is_superuser || session('role')?->slug === 'admin';

        $stats = [
            'total_users' => User::staff()->count(),
            'active_users' => User::staff()->active()->count(),
            'services' => Service::where('is_published', true)->count(),
            'projects' => PortfolioProject::where('is_published', true)->count(),
            'new_leads' => ProjectLead::where('status', 'new')->count(),
            'new_enquiries' => ContactEnquiry::where('status', 'new')->count(),
        ];

        if ($is_admin_user) {
            $stats['inactive_users'] = $stats['total_users'] - $stats['active_users'];
            $stats['roles'] = Role::active()->count();
        }

        $recentLeads = ProjectLead::query()->where('status', '!=', 'spam')->latest()->limit(8)->get();

        return view('dashboard.index', compact('stats', 'is_admin_user', 'recentLeads'));
    }
}
