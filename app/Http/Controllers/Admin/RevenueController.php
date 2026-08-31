<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\Http\Request;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $query = Subscription::with('shop')
            ->whereNotNull('paid_at');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->whereHas('shop', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('payment_method')) {
            $query->where(
                'payment_method',
                $request->payment_method
            );
        }

        if ($request->filled('from')) {
            $query->whereDate('paid_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('paid_at', '<=', $request->to);
        }

        $totalRevenue = (clone $query)->sum('amount');

        $thisMonth = (clone $query)
            ->whereMonth('paid_at', now()->month)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $thisYear = (clone $query)
            ->whereYear('paid_at', now()->year)
            ->sum('amount');

        $transactionCount = (clone $query)->count();

        $transactions = $query
            ->latest('paid_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.revenue.index', compact(
            'transactions',
            'totalRevenue',
            'thisMonth',
            'thisYear',
            'transactionCount'
        ));
    }
}
