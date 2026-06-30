<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <!-- NAVBAR -->
    <header class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">

        <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">

            <!-- LOGO -->
            <a href="/" class="flex items-center gap-3">

                <div
                    class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-xl font-extrabold shadow-lg">

                    B

                </div>

                <div>

                    <h1 class="text-xl font-extrabold text-gray-900">
                        BidHub
                    </h1>

                    <p class="text-sm text-gray-500">
                        Online Auction System
                    </p>

                </div>

            </a>

            <!-- NAVIGATION -->
            <nav class="hidden md:flex items-center gap-8 font-medium">

                <a href="{{ route('home') }}" class="text-gray-700 hover:text-indigo-600 transition duration-300">

                    Home
                </a>


                <!-- AUCTIONS -->
                <a href="{{ route('auctions') }}" class="text-gray-700 hover:text-indigo-600 transition duration-300">

                    Auctions
                </a>

                <!-- CATEGORIES -->
                <a href="{{ route('categories') }}" class="text-gray-700 hover:text-indigo-600 transition duration-300">

                    Categories
                </a>

                <!-- HOW IT WORKS -->
                <a href="{{ route('how-it-works') }}"
                    class="text-gray-700 hover:text-indigo-600 transition duration-300">

                    How It Works

                </a>

            </nav>

            <!-- AUTH BUTTONS -->
            <div class="flex items-center gap-3">

                <a href="{{ route('login') }}"
                    class="px-5 py-2.5 border border-gray-300 rounded-xl hover:bg-gray-100 transition duration-300 font-medium">

                    Login

                </a>

                <a href="{{ route('register') }}"
                    class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl transition duration-300 font-medium shadow-lg">

                    Register

                </a>

            </div>

        </div>

    </header>

    <!-- SLOT -->
    <main class="flex-1">

        {{ $slot }}

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-gray-200 mt-20">

        <div class="max-w-7xl mx-auto px-6 py-8 text-center">

            <h2 class="text-xl font-bold text-gray-900 mb-2">
                BidHub
            </h2>

            <p class="text-gray-500 text-sm">
                © {{ date('Y') }} BidHub. All rights reserved.
            </p>

        </div>

    </footer>

</body>

</html>
