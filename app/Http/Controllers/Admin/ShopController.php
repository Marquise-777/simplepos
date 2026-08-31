<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop;
use App\Support\AdminActivity;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Shop::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('owner_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $shops = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.shops.index', compact('shops'));
    }

    public function show(Shop $shop)
    {
        $shop->load([
            'users',
            'subscriptions',
        ]);

        return view('admin.shops.show', compact('shop'));
    }

    public function activate(Shop $shop)
    {
        $shop->update([
            'status' => 'active',
        ]);

        AdminActivity::log(
            'shop.activated',
            "Activated shop: {$shop->name}",
            $shop->id
        );

        return back()->with(
            'success',
            "{$shop->name} has been activated."
        );
    }

    public function deactivate(Shop $shop)
    {
        $shop->update([
            'status' => 'inactive',
        ]);

        AdminActivity::log(
            'shop.deactivated',
            "Deactivated shop: {$shop->name}",
            $shop->id
        );

        return back()->with(
            'success',
            "{$shop->name} has been deactivated."
        );
    }

    public function suspend(Shop $shop)
    {
        $shop->update([
            'status' => 'suspended',
        ]);

        AdminActivity::log(
            'shop.suspended',
            "Suspended shop: {$shop->name}",
            $shop->id
        );

        return back()->with(
            'success',
            "{$shop->name} has been suspended."
        );
    }
}
