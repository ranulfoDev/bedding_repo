<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-950 flex items-center justify-center p-6">

    <!-- BACKGROUND -->
    <div class="absolute inset-0 bg-gradient-to-br from-indigo-900 via-black to-gray-900"></div>

    <!-- CARD -->
    <div class="relative w-full max-w-md">

        <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-3xl shadow-2xl p-8">

            <!-- LOGO -->
            <div class="text-center mb-8">

                <h1 class="text-4xl font-extrabold text-white">
                    BidHub
                </h1>

                <p class="text-gray-300 mt-2">
                    Online Auction System
                </p>

            </div>

            <!-- SLOT -->
            {{ $slot }}

        </div>

    </div>

</body>

</html>
