<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminActivityLog;
use App\Models\Shop;
use App\Models\Subscription;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_shops' => Shop::count(),

            'active_shops' => Shop::where('status', 'active')->count(),

            'active_subscriptions' => Subscription::where('status', 'active')->count(),

            'monthly_revenue' => round((float) Subscription::where('status', 'active')
                ->sum(DB::raw("CASE billing_cycle WHEN 'quarterly' THEN amount / 3 WHEN 'yearly' THEN amount / 12 ELSE amount END")), 2),
        ];

        $recentActivities = AdminActivityLog::with('adminUser', 'shop')
            ->latest()
            ->limit(10)
            ->get();

        $recentShops = Shop::latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'recentActivities',
            'recentShops'
        ));
    }
}
