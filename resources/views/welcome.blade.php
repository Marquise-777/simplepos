<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SimplePOS — Simple Point of Sale</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#4f46e5',
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-white text-gray-900">

    <!-- Navbar -->
    <nav class="border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-5 flex items-center justify-between">

            <a href="/" class="text-2xl font-bold tracking-tight">
                Simple<span class="text-primary">POS</span>
            </a>

            <div class="flex items-center gap-4">
                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900">
                    Login
                </a>

                <a href="{{ route('register') }}"
                    class="bg-primary text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-indigo-700 transition">
                    Start Selling
                </a>
            </div>

        </div>
    </nav>


    <!-- Hero -->
    <section class="relative overflow-hidden">

        <div class="max-w-7xl mx-auto px-6 pt-24 pb-28">

            <div class="max-w-3xl mx-auto text-center">

                <div
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-full
                            bg-indigo-50 text-indigo-700 text-sm font-medium mb-7">
                    Simple POS for small businesses
                </div>

                <h1 class="text-5xl md:text-7xl font-bold tracking-tight leading-tight">
                    Sell faster.
                    <span class="text-primary">Stay organised.</span>
                </h1>

                <p class="mt-6 text-lg md:text-xl text-gray-500 max-w-2xl mx-auto leading-relaxed">
                    Create invoices, record sales, track payments and understand
                    your business — all from one simple POS.
                </p>

                <div class="mt-9 flex flex-col sm:flex-row justify-center gap-4">

                    <a href="{{ route('register') }}"
                        class="px-7 py-4 rounded-xl bg-primary text-white font-semibold
                              shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">
                        Start Selling →
                    </a>

                    <a href="{{ route('login') }}"
                        class="px-7 py-4 rounded-xl border border-gray-200
                              font-semibold text-gray-700 hover:bg-gray-50 transition">
                        Open Dashboard
                    </a>

                </div>

                <p class="mt-5 text-sm text-gray-400">
                    Simple setup · Cloud based · Works in your browser
                </p>

            </div>


            <!-- Dashboard Preview -->
            <div class="mt-20 max-w-6xl mx-auto">

                <div
                    class="rounded-2xl border border-gray-200 bg-gray-50
                            shadow-2xl overflow-hidden">

                    <!-- Fake browser bar -->
                    <div class="h-11 bg-white border-b flex items-center px-5 gap-2">
                        <div class="w-3 h-3 rounded-full bg-gray-200"></div>
                        <div class="w-3 h-3 rounded-full bg-gray-200"></div>
                        <div class="w-3 h-3 rounded-full bg-gray-200"></div>

                        <div
                            class="ml-5 h-7 flex-1 max-w-xl mx-auto
                                    bg-gray-100 rounded-lg">
                        </div>
                    </div>

                    <!-- Dashboard mockup -->
                    <div class="p-6 md:p-10">

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                            <div class="bg-white rounded-xl p-5 border">
                                <p class="text-sm text-gray-400">Today's Sales</p>
                                <p class="text-2xl font-bold mt-2">₹24,850</p>
                            </div>

                            <div class="bg-white rounded-xl p-5 border">
                                <p class="text-sm text-gray-400">Invoices</p>
                                <p class="text-2xl font-bold mt-2">48</p>
                            </div>

                            <div class="bg-white rounded-xl p-5 border">
                                <p class="text-sm text-gray-400">Average Invoice</p>
                                <p class="text-2xl font-bold mt-2">₹517</p>
                            </div>

                            <div class="bg-white rounded-xl p-5 border">
                                <p class="text-sm text-gray-400">Outstanding</p>
                                <p class="text-2xl font-bold mt-2">₹8,400</p>
                            </div>

                        </div>

                        <div class="mt-5 bg-white rounded-xl border p-6 h-56">
                            <p class="font-semibold">Sales Overview</p>

                            <div class="mt-10 h-24 flex items-end gap-3">
                                <div class="bg-indigo-100 w-full h-8 rounded"></div>
                                <div class="bg-indigo-200 w-full h-14 rounded"></div>
                                <div class="bg-indigo-300 w-full h-10 rounded"></div>
                                <div class="bg-indigo-400 w-full h-20 rounded"></div>
                                <div class="bg-indigo-500 w-full h-16 rounded"></div>
                                <div class="bg-indigo-600 w-full h-24 rounded"></div>
                                <div class="bg-indigo-400 w-full h-18 rounded"></div>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>


    <!-- Features -->
    <section class="bg-gray-50 border-y border-gray-100">

        <div class="max-w-7xl mx-auto px-6 py-20">

            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-3xl md:text-4xl font-bold">
                    Everything you need to sell
                </h2>

                <p class="mt-4 text-gray-500">
                    Simple tools designed for everyday business.
                </p>
            </div>


            <div class="grid md:grid-cols-3 gap-6 mt-12">

                <div class="bg-white rounded-2xl p-7 border border-gray-100">
                    <div class="text-2xl mb-5">🧾</div>
                    <h3 class="font-bold text-lg">Create Invoices</h3>
                    <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                        Create professional invoices quickly and print or save them
                        as PDF.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-7 border border-gray-100">
                    <div class="text-2xl mb-5">💳</div>
                    <h3 class="font-bold text-lg">Track Payments</h3>
                    <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                        Handle cash, UPI, card, bank and partial payments with ease.
                    </p>
                </div>

                <div class="bg-white rounded-2xl p-7 border border-gray-100">
                    <div class="text-2xl mb-5">📊</div>
                    <h3 class="font-bold text-lg">Know Your Business</h3>
                    <p class="mt-2 text-gray-500 text-sm leading-relaxed">
                        See sales, invoices, collections and outstanding amounts
                        from your dashboard.
                    </p>
                </div>

            </div>

        </div>

    </section>


    <!-- Final CTA -->
    <section class="py-24">

        <div class="max-w-4xl mx-auto px-6 text-center">

            <h2 class="text-4xl md:text-5xl font-bold tracking-tight">
                Ready to simplify your business?
            </h2>

            <p class="mt-5 text-gray-500 text-lg">
                Start creating invoices and managing your sales today.
            </p>

            <a href="{{ route('register') }}"
                class="inline-block mt-8 px-8 py-4 rounded-xl bg-primary
                      text-white font-semibold shadow-lg shadow-indigo-200
                      hover:bg-indigo-700 transition">
                Start Selling →
            </a>

        </div>

    </section>


    <!-- Footer -->
    <footer class="border-t border-gray-100">

        <div
            class="max-w-7xl mx-auto px-6 py-8
                    flex flex-col md:flex-row justify-between
                    items-center gap-4">

            <p class="text-sm text-gray-400">
                © {{ date('Y') }} SimplePOS. All rights reserved.
            </p>

            <p class="text-sm text-gray-400">
                Simple. Fast. Business-ready.
            </p>

        </div>

    </footer>

</body>

</html>
