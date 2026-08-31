@extends('admin.layouts.app')

@section('title', $shop->name)

@section('content')

    {{-- Header --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div class="flex items-center gap-4">

            <a href="{{ route('admin.shops.index') }}"
                class="flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-500 hover:bg-slate-50">
                <i data-lucide="arrow-left" class="h-5 w-5"></i>
            </a>

            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-slate-900">
                        {{ $shop->name }}
                    </h1>

                    @php
                        $statusClasses = match ($shop->status) {
                            'active' => 'bg-green-50 text-green-700',
                            'suspended' => 'bg-red-50 text-red-700',
                            'inactive' => 'bg-slate-100 text-slate-600',
                            default => 'bg-slate-100 text-slate-600',
                        };
                    @endphp

                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">
                        {{ ucfirst($shop->status) }}
                    </span>
                </div>

                <p class="mt-1 text-sm text-slate-500">
                    Shop account details and management
                </p>
            </div>

        </div>


        {{-- Actions --}}
        <div class="flex flex-wrap gap-2">

            @if ($shop->status !== 'active')
                <form method="POST" action="{{ route('admin.shops.activate', $shop) }}">
                    @csrf

                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-green-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-green-700">
                        <i data-lucide="check-circle" class="h-4 w-4"></i>
                        Activate
                    </button>
                </form>
            @endif


            @if ($shop->status !== 'suspended')
                <form method="POST" action="{{ route('admin.shops.suspend', $shop) }}">
                    @csrf

                    <button type="submit" onclick="return confirm('Suspend this shop?')"
                        class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                        <i data-lucide="ban" class="h-4 w-4"></i>
                        Suspend
                    </button>
                </form>
            @endif


            @if ($shop->status === 'active')
                <form method="POST" action="{{ route('admin.shops.deactivate', $shop) }}">
                    @csrf

                    <button type="submit" onclick="return confirm('Deactivate this shop?')"
                        class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        <i data-lucide="pause-circle" class="h-4 w-4"></i>
                        Deactivate
                    </button>
                </form>
            @endif

        </div>

    </div>


    {{-- Main Grid --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Business Information --}}
        <div class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-semibold text-slate-900">
                    Business Information
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Registered shop information
                </p>
            </div>


            <div class="grid grid-cols-1 gap-6 p-6 md:grid-cols-2">

                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Business Name
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $shop->name }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Owner
                    </p>

                    <p class="mt-1 text-sm font-semibold text-slate-800">
                        {{ $shop->owner_name }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Email
                    </p>

                    <p class="mt-1 text-sm text-slate-700">
                        {{ $shop->email ?: '—' }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Phone
                    </p>

                    <p class="mt-1 text-sm text-slate-700">
                        {{ $shop->phone ?: '—' }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Location
                    </p>

                    <p class="mt-1 text-sm text-slate-700">
                        {{ collect([$shop->city, $shop->state, $shop->country])->filter()->join(', ') ?:'—' }}
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Registered
                    </p>

                    <p class="mt-1 text-sm text-slate-700">
                        {{ $shop->created_at->format('d M Y, h:i A') }}
                    </p>
                </div>


                <div class="md:col-span-2">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Address
                    </p>

                    <p class="mt-1 text-sm text-slate-700">
                        {{ $shop->address ?: '—' }}
                    </p>
                </div>

            </div>

        </div>


        {{-- Account Summary --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-semibold text-slate-900">
                    Account Summary
                </h2>
            </div>


            <div class="space-y-5 p-6">

                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">
                        Status
                    </span>

                    <span class="text-sm font-semibold text-slate-800">
                        {{ ucfirst($shop->status) }}
                    </span>
                </div>


                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">
                        Users
                    </span>

                    <span class="text-sm font-semibold text-slate-800">
                        {{ $shop->users->count() }}
                    </span>
                </div>


                <div class="flex items-center justify-between">
                    <span class="text-sm text-slate-500">
                        Subscriptions
                    </span>

                    <span class="text-sm font-semibold text-slate-800">
                        {{ $shop->subscriptions->count() }}
                    </span>
                </div>


                <div class="border-t border-slate-100 pt-5">

                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                        Shop UUID
                    </p>

                    <p class="mt-1 break-all text-xs text-slate-500">
                        {{ $shop->uuid }}
                    </p>

                </div>

            </div>

        </div>


        {{-- Users --}}
        <div class="xl:col-span-2 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">

                <h2 class="font-semibold text-slate-900">
                    Users
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Users belonging to this shop
                </p>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left">

                    <thead class="border-b border-slate-100 bg-slate-50">

                        <tr>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Name
                            </th>

                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Email
                            </th>

                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Role
                            </th>

                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">
                                Status
                            </th>
                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse ($shop->users as $user)
                            <tr>

                                <td class="px-6 py-4">
                                    <p class="text-sm font-medium text-slate-800">
                                        {{ $user->name }}
                                    </p>
                                </td>

                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $user->email }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                        {{ ucfirst($user->role) }}
                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <span
                                        class="text-xs font-medium
                                        {{ $user->status === 'active' ? 'text-green-600' : 'text-slate-500' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-sm text-slate-400">
                                    No users found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Subscription --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="border-b border-slate-100 px-6 py-5">
                <h2 class="font-semibold text-slate-900">
                    Subscription
                </h2>
            </div>


            <div class="p-6">

                @php
                    $activeSubscription = $shop->subscriptions
                        ->where('status', 'active')
                        ->sortByDesc('expires_at')
                        ->first();
                @endphp

                @if ($activeSubscription)
                    <div class="mb-5">

                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Current Plan
                        </p>

                        <p class="mt-1 text-xl font-bold text-slate-900">
                            {{ ucfirst($activeSubscription->plan) }}
                        </p>

                    </div>


                    <div class="space-y-3 text-sm">

                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                Billing
                            </span>

                            <span class="font-medium text-slate-700">
                                {{ ucfirst($activeSubscription->billing_cycle) }}
                            </span>
                        </div>


                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                Amount
                            </span>

                            <span class="font-medium text-slate-700">
                                ₹{{ number_format($activeSubscription->amount, 2) }}
                            </span>
                        </div>


                        <div class="flex justify-between">
                            <span class="text-slate-500">
                                Expires
                            </span>

                            <span class="font-medium text-slate-700">
                                {{ $activeSubscription->expires_at->format('d M Y') }}
                            </span>
                        </div>

                    </div>
                @else
                    <div class="py-6 text-center">

                        <i data-lucide="credit-card" class="mx-auto h-8 w-8 text-slate-300"></i>

                        <p class="mt-3 text-sm font-medium text-slate-600">
                            No active subscription
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Subscription management will appear here.
                        </p>

                    </div>
                @endif

            </div>

        </div>

    </div>

@endsection
