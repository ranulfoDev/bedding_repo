<x-layouts.user-layout>

    {{-- HEADER --}}
    <div class="mb-8 bg-white/80 backdrop-blur-xl rounded-3xl p-8 shadow-2xl border border-white/60">

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

            {{-- LEFT --}}
            <div>

                <h1 class="text-3xl lg:text-4xl font-bold text-slate-800">

                    Welcome back,
                    {{ $user->name }} 👋

                </h1>

                <p class="text-slate-500 mt-2">

                    Manage your auctions,
                    bids and account activity.

                </p>

            </div>

            {{-- RIGHT --}}
            <div class="flex items-center gap-4">

                <div
                    class="w-16 h-16 rounded-3xl bg-gradient-to-r from-indigo-600 to-blue-500 text-white flex items-center justify-center text-2xl font-bold shadow-xl">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

            </div>

        </div>

    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">

        {{-- TOTAL BIDS --}}
        <div
            class="bg-white/80 backdrop-blur-xl border border-white/60 rounded-3xl p-6 shadow-xl hover:scale-[1.02] transition">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-slate-500 text-sm">

                        Total Bids

                    </p>

                    <h2 class="text-4xl font-bold text-slate-800 mt-2">

                        {{ $totalBids }}

                    </h2>

                </div>

                <div class="w-14 h-14 rounded-2xl bg-blue-100 flex items-center justify-center text-2xl">

                    💰

                </div>

            </div>

        </div>

        {{-- WATCHLIST --}}
        <div
            class="bg-white/80 backdrop-blur-xl border border-white/60 rounded-3xl p-6 shadow-xl hover:scale-[1.02] transition">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-slate-500 text-sm">

                        Watchlist

                    </p>

                    <h2 class="text-4xl font-bold text-slate-800 mt-2">

                        {{ $watchlistCount }}

                    </h2>

                </div>

                <div class="w-14 h-14 rounded-2xl bg-yellow-100 flex items-center justify-center text-2xl">

                    ⭐

                </div>

            </div>

        </div>

        {{-- NOTIFICATIONS --}}
        <div
            class="bg-white/80 backdrop-blur-xl border border-white/60 rounded-3xl p-6 shadow-xl hover:scale-[1.02] transition">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-slate-500 text-sm">

                        Notifications

                    </p>

                    <h2 class="text-4xl font-bold text-slate-800 mt-2">

                        {{ $notificationCount }}

                    </h2>

                </div>

                <div class="w-14 h-14 rounded-2xl bg-green-100 flex items-center justify-center text-2xl">

                    🔔

                </div>

            </div>

        </div>

    </div>

    {{-- QUICK ACTIONS + PROFILE --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        {{-- QUICK ACTIONS --}}
        <div class="xl:col-span-2 bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-6">

            <h2 class="text-xl font-bold text-slate-800 mb-6">

                Quick Actions

            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <a href="#"
                    class="group rounded-2xl p-5 bg-gradient-to-r from-indigo-500 to-blue-500 text-white shadow-lg hover:scale-[1.02] transition">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="font-semibold text-lg">

                                Browse Auctions

                            </h3>

                            <p class="text-sm text-indigo-100 mt-1">

                                Explore live auctions

                            </p>

                        </div>

                        <div class="text-3xl">

                            🔨

                        </div>

                    </div>

                </a>

                <a href="#"
                    class="group rounded-2xl p-5 bg-gradient-to-r from-yellow-500 to-orange-500 text-white shadow-lg hover:scale-[1.02] transition">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="font-semibold text-lg">

                                Watchlist

                            </h3>

                            <p class="text-sm text-yellow-100 mt-1">

                                Saved auctions

                            </p>

                        </div>

                        <div class="text-3xl">

                            ⭐

                        </div>

                    </div>

                </a>

                <a href="#"
                    class="group rounded-2xl p-5 bg-gradient-to-r from-green-500 to-emerald-500 text-white shadow-lg hover:scale-[1.02] transition">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="font-semibold text-lg">

                                Bid History

                            </h3>

                            <p class="text-sm text-green-100 mt-1">

                                View your bids

                            </p>

                        </div>

                        <div class="text-3xl">

                            💰

                        </div>

                    </div>

                </a>

                <a href="#"
                    class="group rounded-2xl p-5 bg-gradient-to-r from-pink-500 to-rose-500 text-white shadow-lg hover:scale-[1.02] transition">

                    <div class="flex items-center justify-between">

                        <div>

                            <h3 class="font-semibold text-lg">

                                Notifications

                            </h3>

                            <p class="text-sm text-pink-100 mt-1">

                                Latest updates

                            </p>

                        </div>

                        <div class="text-3xl">

                            🔔

                        </div>

                    </div>

                </a>

            </div>

        </div>

        {{-- PROFILE CARD --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-6">

            <h2 class="text-xl font-bold text-slate-800 mb-6">

                Account Info

            </h2>

            <div class="flex flex-col items-center text-center">

                <div
                    class="w-24 h-24 rounded-3xl bg-gradient-to-r from-indigo-600 to-blue-500 text-white flex items-center justify-center text-3xl font-bold shadow-xl">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

                <h3 class="mt-4 text-xl font-bold text-slate-800">

                    {{ $user->name }}

                </h3>

                <p class="text-slate-500 text-sm">

                    {{ $user->email }}

                </p>

                <span class="mt-4 px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-medium">

                    User Account

                </span>

            </div>

        </div>

    </div>

</x-layouts.user-layout>
