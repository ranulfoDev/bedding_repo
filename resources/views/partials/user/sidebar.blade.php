<aside
    class="w-72 bg-gradient-to-b from-slate-950 via-slate-900 to-indigo-950 text-white hidden lg:flex flex-col shadow-2xl">

    {{-- LOGO --}}
    <div class="p-6 border-b border-slate-800">

        <h1 class="text-2xl font-bold">
            ⚡ Auction User
        </h1>

        <p class="text-slate-400 text-sm mt-1">
            User Panel
        </p>

    </div>

    {{-- MENU --}}
    <nav class="flex-1 p-4 space-y-2">

        {{-- DASHBOARD --}}
        <a href="{{ route('user.dashboard') }}"
            class="block px-4 py-3 rounded-xl transition
            {{ request()->routeIs('user.dashboard') ? 'bg-indigo-600 shadow-lg' : 'hover:bg-slate-800' }}">

            🏠 Dashboard
        </a>

        {{-- BROWSE AUCTIONS --}}
        <a href="{{ route('user.auctions.index') }}"
            class="block px-4 py-3 rounded-xl transition
    {{ request()->routeIs('user.auctions.*') ? 'bg-indigo-600 shadow-lg' : 'hover:bg-slate-800' }}">

            🔨 Browse Auctions
        </a>


        {{-- WATCHLIST --}}
        <a href="{{ route('user.watchlist.index') }}"
            class="block px-4 py-3 rounded-xl transition
    {{ request()->routeIs('user.watchlist.*') ? 'bg-indigo-600 shadow-lg' : 'hover:bg-slate-800' }}">

            ⭐ Watchlist
        </a>


        {{-- BID HISTORY --}}
        <a href="{{ route('user.bids.history') }}"
            class="block px-4 py-3 rounded-xl transition
    {{ request()->routeIs('user.bids.*') ? 'bg-indigo-600 shadow-lg' : 'hover:bg-slate-800' }}">

            📜 Bid History
        </a>

        {{-- NOTIFICATIONS --}}
        <a href="{{ route('user.notifications.index') }}"
            class="block px-4 py-3 rounded-xl transition
    {{ request()->routeIs('user.notifications.*') ? 'bg-indigo-600 shadow-lg' : 'hover:bg-slate-800' }}">

            🔔 Notifications
        </a>

    </nav>

</aside>
