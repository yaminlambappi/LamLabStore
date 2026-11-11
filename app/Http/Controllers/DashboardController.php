<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $is_admin_user = auth()->user()->is_superuser || session('role')?->slug === 'admin';

        $stats = [
            'total_users' => User::staff()->count(),
            'active_users' => User::staff()->active()->count(),
        ];

        if ($is_admin_user) {
            $stats['inactive_users'] = $stats['total_users'] - $stats['active_users'];
            $stats['roles'] = Role::active()->count();
        }

        return view('dashboard.index', compact('stats', 'is_admin_user'));
    }
}
