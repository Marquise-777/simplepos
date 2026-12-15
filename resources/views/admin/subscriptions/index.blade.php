@extends('admin.layouts.app')

@section('title', 'Subscriptions')

@section('content')

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Subscriptions
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage SIMPOS subscription plans and billing status.
            </p>
        </div>

        <a href="{{ route('admin.subscriptions.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            <i data-lucide="plus" class="h-4 w-4"></i>
            Activate Plan
        </a>

    </div>


    {{-- Filters --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <form method="GET" action="{{ route('admin.subscriptions.index') }}" class="flex flex-col gap-3 md:flex-row">

            <div class="relative flex-1">

                <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search shop or owner..."
                    class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>


            <select name="plan"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-600 outline-none focus:border-blue-500">
                <option value="">All Plans</option>

                <option value="basic" @selected(request('plan') === 'basic')>
                    Basic
                </option>

                <option value="standard" @selected(request('plan') === 'standard')>
                    Standard
                </option>

                <option value="premium" @selected(request('plan') === 'premium')>
                    Premium
                </option>
            </select>


            <select name="status"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-600 outline-none focus:border-blue-500">
                <option value="">All Statuses</option>

                <option value="active" @selected(request('status') === 'active')}>
                    Active
                </option>

                <option value="expired" @selected(request('status') === 'expired')}>
                    Expired
                </option>

                <option value="cancelled" @selected(request('status') === 'cancelled')}>
                    Cancelled
                </option>
            </select>


            <button type="submit"
                class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                Filter
            </button>

            @if (request()->hasAny(['search', 'status', 'plan']))
                <a href="{{ route('admin.subscriptions.index') }}"
                    class="flex items-center justify-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Clear
                </a>
            @endif

        </form>

    </div>


    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left">

                <thead class="border-b border-slate-200 bg-slate-50">

                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Shop
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Plan
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Billing
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Amount
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Period
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($subscriptions as $subscription)
                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-4">

                                <a href="{{ route('admin.shops.show', $subscription->shop) }}"
                                    class="font-semibold text-blue-600 hover:text-blue-700">
                                    {{ $subscription->shop->name }}
                                </a>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $subscription->shop->owner_name }}
                                </p>

                            </td>


                            <td class="px-6 py-4">

                                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                    {{ ucfirst($subscription->plan_name) }}
                                </span>

                            </td>


                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ ucfirst($subscription->billing_cycle) }}
                            </td>


                            <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                ₹{{ number_format($subscription->amount, 2) }}
                            </td>


                            <td class="px-6 py-4 text-sm text-slate-600">

                                {{ $subscription->starts_at->format('d M Y') }}

                                <span class="text-slate-400">→</span>

                                {{ $subscription->expires_at->format('d M Y') }}

                            </td>


                            <td class="px-6 py-4">

                                @php
                                    $statusClasses = match ($subscription->status) {
                                        'active' => 'bg-green-50 text-green-700',
                                        'expired' => 'bg-amber-50 text-amber-700',
                                        'cancelled' => 'bg-red-50 text-red-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">
                                    {{ ucfirst($subscription->status) }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">

                                <i data-lucide="credit-card" class="mx-auto h-10 w-10 text-slate-300"></i>

                                <p class="mt-3 font-medium text-slate-600">
                                    No subscriptions found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    No subscription records match your filters.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>


        @if ($subscriptions->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $subscriptions->links() }}
            </div>
        @endif

    </div>

@endsection
