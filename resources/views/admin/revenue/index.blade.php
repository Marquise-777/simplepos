@extends('admin.layouts.app')

@section('title', 'Revenue')

@section('content')

    <div class="mb-6">

        <h1 class="text-2xl font-bold text-slate-900">
            Revenue
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Subscription revenue received from SIMPOS shops.
        </p>

    </div>


    {{-- Summary --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm text-slate-500">
                        Total Revenue
                    </p>

                    <p class="mt-2 text-2xl font-bold text-slate-900">
                        ₹{{ number_format($totalRevenue, 2) }}
                    </p>
                </div>

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50">
                    <i data-lucide="wallet" class="h-5 w-5 text-green-600"></i>
                </div>

            </div>

        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <p class="text-sm text-slate-500">
                This Month
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-900">
                ₹{{ number_format($thisMonth, 2) }}
            </p>

        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <p class="text-sm text-slate-500">
                This Year
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-900">
                ₹{{ number_format($thisYear, 2) }}
            </p>

        </div>


        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">

            <p class="text-sm text-slate-500">
                Transactions
            </p>

            <p class="mt-2 text-2xl font-bold text-slate-900">
                {{ number_format($transactionCount) }}
            </p>

        </div>

    </div>


    {{-- Filters --}}
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

        <form method="GET" action="{{ route('admin.revenue.index') }}"
            class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-5">

            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search shop..."
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500">

            <select name="payment_method"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-blue-500">
                <option value="">All Payment Methods</option>

                <option value="cash" @selected(request('payment_method') === 'cash')}>
                    Cash
                </option>

                <option value="bank_transfer" @selected(request('payment_method') === 'bank_transfer')}>
                    Bank Transfer
                </option>

                <option value="upi" @selected(request('payment_method') === 'upi')}>
                    UPI
                </option>

                <option value="other" @selected(request('payment_method') === 'other')}>
                    Other
                </option>
            </select>

            <input type="date" name="from" value="{{ request('from') }}"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm">

            <input type="date" name="to" value="{{ request('to') }}"
                class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm">

            <div class="flex gap-2">

                <button type="submit"
                    class="flex-1 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Filter
                </button>

                <a href="{{ route('admin.revenue.index') }}"
                    class="flex items-center justify-center rounded-xl border border-slate-200 px-4 py-2.5 text-sm text-slate-600 hover:bg-slate-50">
                    Clear
                </a>

            </div>

        </form>

    </div>


    {{-- Transactions --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">

            <h2 class="font-semibold text-slate-900">
                Payment Transactions
            </h2>

        </div>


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
                            Payment
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Reference
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Amount
                        </th>

                        <th class="px-6 py-4 text-xs font-semibold uppercase tracking-wider text-slate-500">
                            Paid
                        </th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-slate-50">

                            <td class="px-6 py-4">

                                <a href="{{ route('admin.shops.show', $transaction->shop) }}"
                                    class="font-semibold text-blue-600 hover:text-blue-700">
                                    {{ $transaction->shop->name }}
                                </a>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $transaction->shop->owner_name }}
                                </p>

                            </td>


                            <td class="px-6 py-4">

                                <span class="rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                    {{ ucfirst($transaction->plan) }}
                                </span>

                            </td>


                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ ucwords(str_replace('_', ' ', $transaction->payment_method)) }}
                            </td>


                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ $transaction->payment_reference ?: '—' }}
                            </td>


                            <td class="px-6 py-4 text-sm font-bold text-slate-800">
                                ₹{{ number_format($transaction->amount, 2) }}
                            </td>


                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $transaction->paid_at?->format('d M Y, h:i A') ?: '—' }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">

                                <i data-lucide="wallet" class="mx-auto h-10 w-10 text-slate-300"></i>

                                <p class="mt-3 font-medium text-slate-600">
                                    No revenue records found
                                </p>

                                <p class="mt-1 text-sm text-slate-400">
                                    Paid subscriptions will appear here.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>


        @if ($transactions->hasPages())
            <div class="border-t border-slate-100 px-6 py-4">
                {{ $transactions->links() }}
            </div>
        @endif

    </div>

@endsection
