<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalUsers' => User::count(),
            'activeUsers' => User::where('status', true)->count(),
            'adminUsers' => User::whereIn('role', ['super_admin', 'admin'])->count(),
            'recentLogins' => User::whereNotNull('last_login_at')
                ->orderByDesc('last_login_at')
                ->limit(5)
                ->get(),
        ]);
    }
}
