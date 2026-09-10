@extends('admin.layouts.app')

@section('title', 'Administrators')

@section('content')

    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <h1 class="text-2xl font-bold text-slate-900">
                Administrators
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Manage access to the SIMPOS administration panel.
            </p>
        </div>

        <a href="{{ route('admin.administrators.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
            <i data-lucide="user-plus" class="h-4 w-4"></i>
            Add Administrator
        </a>

    </div>


    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[800px] text-left">

                <thead class="border-b border-slate-200 bg-slate-50">

                    <tr>
                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Administrator
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Role
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Status
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Last Login
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Created
                        </th>

                        <th class="px-6 py-4"></th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($administrators as $administrator)

                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4">

                                <div class="flex items-center gap-3">

                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 font-semibold text-blue-600">
                                        {{ strtoupper(substr($administrator->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-semibold text-slate-800">
                                            {{ $administrator->name }}
                                        </p>

                                        <p class="text-xs text-slate-400">
                                            {{ $administrator->email }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            <td class="px-6 py-4">

                                <span class="rounded-full bg-purple-50 px-2.5 py-1 text-xs font-semibold text-purple-700">
                                    {{ ucfirst(str_replace('_', ' ', $administrator->role)) }}
                                </span>

                            </td>


                            <td class="px-6 py-4">

                                @if ($administrator->status === 'active')
                                    <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-600">
                                        Inactive
                                    </span>
                                @endif

                            </td>


                            <td class="px-6 py-4 text-sm text-slate-500">

                                {{ $administrator->last_login_at ? $administrator->last_login_at->format('d M Y, h:i A') : 'Never' }}

                            </td>


                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $administrator->created_at->format('d M Y') }}
                            </td>


                            <td class="px-6 py-4 text-right">

                                @if ($administrator->id !== auth('admin')->id())
                                    @if ($administrator->status === 'active')
                                        <form method="POST"
                                            action="{{ route('admin.administrators.deactivate', $administrator) }}"
                                            class="inline">
                                            @csrf

                                            <button type="submit"
                                                onclick="return confirm('Deactivate this administrator?')"
                                                class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                                                Deactivate
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST"
                                            action="{{ route('admin.administrators.activate', $administrator) }}"
                                            class="inline">
                                            @csrf

                                            <button type="submit"
                                                class="rounded-lg px-3 py-2 text-sm font-medium text-green-600 hover:bg-green-50">
                                                Activate
                                            </button>
                                        </form>
                                    @endif
                                @else
                                    <span class="text-xs text-slate-400">
                                        Current account
                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">

                                <i data-lucide="shield-check" class="mx-auto h-10 w-10 text-slate-300"></i>

                                <p class="mt-3 font-medium text-slate-600">
                                    No administrators found
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        @if ($administrators->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $administrators->links() }}
            </div>
        @endif

    </div>

@endsection
