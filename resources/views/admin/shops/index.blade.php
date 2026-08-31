@extends('admin.layouts.app')

@section('title', 'Shops')

@section('content')

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Shops
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage businesses using SIMPOS.
            </p>
        </div>

        <div class="text-sm text-slate-500">
            {{ $shops->total() }} total shops
        </div>

    </div>


    {{-- Filters --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <form method="GET" action="{{ route('admin.shops.index') }}" class="flex flex-col gap-3 md:flex-row">

            <div class="relative flex-1">

                <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400"></i>

                <input type="text" name="search" value="{{ request('search') }}"
                    placeholder="Search shop, owner, email or phone..."
                    class="w-full rounded-xl border border-slate-200 py-2.5 pl-10 pr-4 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>


            <select name="status"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-600 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>
                    Active
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Inactive
                </option>
                <option value="suspended" @selected(request('status') === 'suspended')>
                    Suspended
                </option>
            </select>


            <button type="submit"
                class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                Filter
            </button>

            @if (request()->hasAny(['search', 'status']))
                <a href="{{ route('admin.shops.index') }}"
                    class="flex items-center justify-center rounded-xl border border-slate-200 px-5 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">
                    Clear
                </a>
            @endif

        </form>

    </div>


    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[800px] text-left">

                <thead class="border-b border-slate-200 bg-slate-50">

                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Shop
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Owner
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Contact
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Joined
                        </th>

                        <th class="px-6 py-4"></th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($shops as $shop)
                        <tr class="transition hover:bg-slate-50">

                            {{-- Shop --}}
                            <td class="px-6 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 font-semibold text-blue-600">
                                        {{ strtoupper(substr($shop->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $shop->name }}
                                        </p>

                                        <p class="text-xs text-slate-400">
                                            {{ $shop->slug }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            {{-- Owner --}}
                            <td class="px-6 py-4">

                                <p class="text-sm font-medium text-slate-700">
                                    {{ $shop->owner_name }}
                                </p>

                            </td>


                            {{-- Contact --}}
                            <td class="px-6 py-4">

                                <p class="text-sm text-slate-600">
                                    {{ $shop->email ?: '—' }}
                                </p>

                                <p class="text-xs text-slate-400">
                                    {{ $shop->phone ?: '—' }}
                                </p>

                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-4">

                                @php
                                    $statusClasses = match ($shop->status) {
                                        'active' => 'bg-green-50 text-green-700',
                                        'suspended' => 'bg-red-50 text-red-700',
                                        'inactive' => 'bg-slate-100 text-slate-600',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <span
                                    class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">
                                    {{ ucfirst($shop->status) }}
                                </span>

                            </td>


                            {{-- Joined --}}
                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $shop->created_at->format('d M Y') }}
                            </td>


                            {{-- Action --}}
                            <td class="px-6 py-4 text-right">

                                <a href="{{ route('admin.shops.show', $shop) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50">
                                    View

                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">

                                <i data-lucide="store" class="mx-auto h-10 w-10 text-slate-300"></i>

                                <p class="mt-3 font-medium text-slate-600">
                                    No shops found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Try changing your search or filter.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if ($shops->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $shops->links() }}
            </div>
        @endif

    </div>

@endsection
