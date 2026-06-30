<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>User Panel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 min-h-screen">

    <div class="min-h-screen flex">

        {{-- SIDEBAR --}}
        @include('partials.user.sidebar')

        {{-- MAIN --}}
        <main class="flex-1 flex flex-col">

            {{-- NAVBAR --}}
            @include('partials.user.navbar')

            {{-- PAGE CONTENT --}}
            <div class="flex-1 p-6 lg:p-10">

                {{ $slot }}

            </div>

            {{-- FOOTER --}}
            @include('partials.user.footer')

        </main>

    </div>

</body>

</html>
