@extends('admin.layouts.app')

@section('title', 'Activate Plan')

@section('content')

    <div class="mb-6">

        <a href="{{ route('admin.subscriptions.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Back to subscriptions
        </a>

        <h1 class="mt-4 text-2xl font-bold text-slate-900">
            Activate Subscription
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Manually activate a SIMPOS plan after verifying payment.
        </p>

    </div>


    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">

            <p class="font-semibold text-red-700">
                Please fix the following:
            </p>

            <ul class="mt-2 list-disc pl-5 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif


    <form method="POST" action="{{ route('admin.subscriptions.store') }}" class="max-w-4xl">

        @csrf


        <div class="space-y-6">


            {{-- Shop --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="font-semibold text-slate-900">
                    Shop
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Select the business receiving the subscription.
                </p>

                <select name="shop_id" required
                    class="mt-5 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="">
                        Select shop
                    </option>

                    @foreach ($shops as $shop)
                        <option value="{{ $shop->id }}" @selected(old('shop_id') == $shop->id)>
                            {{ $shop->name }} — {{ $shop->owner_name }}
                        </option>
                    @endforeach
                </select>

            </div>


            {{-- Plan --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="font-semibold text-slate-900">
                    Plan Details
                </h2>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-3">

                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Plan
                        </label>

                        <select name="plan_name" required
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                            <option value="">Select plan</option>
                            <option value="basic" @selected(old('plan_name') === 'basic')>
                                Basic
                            </option>
                            <option value="standard" @selected(old('plan_name') === 'standard')>
                                Standard
                            </option>
                            <option value="premium" @selected(old('plan_name') === 'premium')>
                                Premium
                            </option>
                        </select>
                    </div>


                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Billing Cycle
                        </label>

                        <select name="billing_cycle" required
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                            <option value="">Select cycle</option>
                            <option value="monthly">
                                Monthly
                            </option>
                            <option value="quarterly">
                                Quarterly
                            </option>
                            <option value="yearly">
                                Yearly
                            </option>
                        </select>
                    </div>


                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Amount
                        </label>

                        <div class="relative mt-2">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                ₹
                            </span>

                            <input type="number" name="amount" step="0.01" min="0" value="{{ old('amount') }}"
                                required class="w-full rounded-xl border border-slate-200 py-3 pl-9 pr-4 text-sm">
                        </div>
                    </div>

                </div>

            </div>


            {{-- Period --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="font-semibold text-slate-900">
                    Subscription Period
                </h2>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Starts At
                        </label>

                        <input type="datetime-local" name="starts_at"
                            value="{{ old('starts_at', now()->format('Y-m-d\TH:i')) }}" required
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                    </div>


                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Expires At
                        </label>

                        <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}" required
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                    </div>

                </div>

            </div>


            {{-- Payment --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="font-semibold text-slate-900">
                    Payment
                </h2>

                <p class="mt-1 text-xs text-slate-500">
                    Record how the payment was received.
                </p>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Payment Method
                        </label>

                        <select name="payment_method" required
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                            <option value="">Select method</option>
                            <option value="cash">Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="upi">UPI</option>
                            <option value="other">Other</option>
                        </select>
                    </div>


                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Payment Reference
                        </label>

                        <input type="text" name="payment_reference" value="{{ old('payment_reference') }}"
                            placeholder="Transaction ID / receipt number"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                    </div>


                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Paid At
                        </label>

                        <input type="datetime-local" name="paid_at"
                            value="{{ old('paid_at', now()->format('Y-m-d\TH:i')) }}"
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">
                    </div>


                    <div>
                        <label class="text-sm font-medium text-slate-700">
                            Admin Note
                        </label>

                        <textarea name="admin_note" rows="3" placeholder="Optional payment or subscription note..."
                            class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm">{{ old('admin_note') }}</textarea>
                    </div>

                </div>

            </div>


            {{-- Submit --}}
            <div class="flex justify-end gap-3">

                <a href="{{ route('admin.subscriptions.index') }}"
                    class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                    class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                    <i data-lucide="check-circle" class="h-4 w-4"></i>
                    Activate Subscription
                </button>

            </div>

        </div>

    </form>

@endsection
