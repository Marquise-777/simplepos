@extends('admin.layouts.app')

@section('title', 'Add Administrator')

@section('content')

    <div class="mb-6">

        <a href="{{ route('admin.administrators.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-slate-700">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Back to administrators
        </a>

        <h1 class="mt-4 text-2xl font-bold text-slate-900">
            Add Administrator
        </h1>

        <p class="mt-1 text-sm text-slate-500">
            Create another Super Admin account.
        </p>

    </div>


    @if ($errors->any())

        <div class="mb-6 max-w-2xl rounded-xl border border-red-200 bg-red-50 p-4">

            <ul class="list-disc pl-5 text-sm text-red-600">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    <form method="POST" action="{{ route('admin.administrators.store') }}" class="max-w-2xl">

        @csrf

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="space-y-5">

                <div>

                    <label class="text-sm font-medium text-slate-700">
                        Name
                    </label>

                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                </div>


                <div>

                    <label class="text-sm font-medium text-slate-700">
                        Email
                    </label>

                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                </div>


                <div>

                    <label class="text-sm font-medium text-slate-700">
                        Phone
                    </label>

                    <input type="text" name="phone" value="{{ old('phone') }}"
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                </div>


                <div>

                    <label class="text-sm font-medium text-slate-700">
                        Password
                    </label>

                    <input type="password" name="password" required
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    <p class="mt-1 text-xs text-slate-400">
                        Minimum 8 characters.
                    </p>

                </div>


                <div>

                    <label class="text-sm font-medium text-slate-700">
                        Confirm Password
                    </label>

                    <input type="password" name="password_confirmation" required
                        class="mt-2 w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                </div>

            </div>


            <div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-6">

                <a href="{{ route('admin.administrators.index') }}"
                    class="rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                    class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Create Administrator
                </button>

            </div>

        </div>

    </form>

@endsection
