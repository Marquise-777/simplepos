@extends('admin.layouts.app')

@section('title', 'Activity Logs')

@section('content')

    <div class="mb-6">

        <h1 class="text-2xl font-bold text-slate-900">
            Activity Logs
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Audit trail of actions performed by administrators.
        </p>

    </div>


    {{-- Filters --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <form method="GET" action="{{ route('admin.activity-logs.index') }}"
            class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-4">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search action or description..."
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500">

            <select name="admin_user_id"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500">
                <option value="">All Administrators</option>

                @foreach (\App\Models\AdminUser::orderBy('name')->get() as $admin)
                    <option value="{{ $admin->id }}" @selected(request('admin_user_id') == $admin->id)>
                        {{ $admin->name }}
                    </option>
                @endforeach
            </select>

            <select name="shop_id"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500">
                <option value="">All Shops</option>

                @foreach (\App\Models\Shop::orderBy('name')->get() as $shop)
                    <option value="{{ $shop->id }}" @selected(request('shop_id') == $shop->id)>
                        {{ $shop->name }}
                    </option>
                @endforeach
            </select>

            <div class="flex gap-2">

                <button type="submit"
                    class="flex-1 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Filter
                </button>

                <a href="{{ route('admin.activity-logs.index') }}"
                    class="flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50">
                    Clear
                </a>

            </div>

        </form>

    </div>


    {{-- Logs --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[950px] text-left">

                <thead class="border-b border-slate-200 bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Date
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Administrator
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Action
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Shop
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Description
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($logs as $log)
                        <tr class="hover:bg-slate-50">

                            <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-500">
                                {{ $log->created_at->format('d M Y, h:i A') }}
                            </td>


                            <td class="px-6 py-4">

                                <p class="text-sm font-medium text-slate-800">
                                    {{ $log->adminUser?->name ?? 'System' }}
                                </p>

                                @if ($log->adminUser)
                                    <p class="text-xs text-slate-400">
                                        {{ $log->adminUser->email }}
                                    </p>
                                @endif

                            </td>


                            <td class="px-6 py-4">

                                <span
                                    class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                    {{ $log->action }}
                                </span>

                            </td>


                            <td class="px-6 py-4">

                                @if ($log->shop)
                                    <a href="{{ route('admin.shops.show', $log->shop) }}"
                                        class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                        {{ $log->shop->name }}
                                    </a>
                                @else
                                    <span class="text-sm text-slate-400">
                                        —
                                    </span>
                                @endif

                            </td>


                            <td class="max-w-md px-6 py-4 text-sm text-slate-600">
                                {{ $log->description }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="px-6 py-16 text-center">

                                <i data-lucide="history" class="mx-auto h-10 w-10 text-slate-300"></i>

                                <p class="mt-3 font-medium text-slate-600">
                                    No activity yet
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Administrator actions will appear here.
                                </p>

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>


        @if ($logs->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $logs->links() }}
            </div>
        @endif

    </div>

@endsection
