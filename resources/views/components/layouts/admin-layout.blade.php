<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gradient-to-br from-slate-100 via-slate-50 to-indigo-100 min-h-screen">

    <div class="min-h-screen flex overflow-x-hidden">

        {{-- SIDEBAR --}}
        <aside
            class="w-72 bg-gradient-to-b from-slate-950 via-slate-900 to-indigo-950 text-white hidden lg:flex flex-col shadow-2xl">

            {{-- LOGO --}}
            <div class="p-6 border-b border-slate-800">

                <h1 class="text-2xl font-bold">
                    ⚡ Auction Admin
                </h1>

                <p class="text-slate-400 text-sm mt-1">
                    Management Panel
                </p>

            </div>

            {{-- MENU --}}
            <nav class="flex-1 p-4 space-y-2">

                <a href="{{ route('admin.dashboard') }}"
                    class="block px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

                    📊 Dashboard
                </a>

                <a href="{{ route('admin.auctions.index') }}"
                    class="block px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.auctions.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

                    🔨 Auctions
                </a>

                <a href="{{ route('admin.categories.index') }}"
                    class="block px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

                    🏷 Categories
                </a>

                <a href="{{ route('admin.users.index') }}"
                    class="block px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

                    👥 Users
                </a>

                <a href="{{ route('admin.reports.index') }}"
                    class="block px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('admin.reports.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

                    📈 Reports
                </a>

            </nav>

        </aside>

        {{-- MAIN --}}
        <main class="flex-1 min-w-0 p-3 sm:p-4 lg:p-6 xl:p-8 relative overflow-x-hidden">
            {{-- NAVBAR --}}
            @include('partials.admin.navbar')

            {{-- PAGE CONTENT --}}
            {{ $slot }}

        </main>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


</body>

</html>
