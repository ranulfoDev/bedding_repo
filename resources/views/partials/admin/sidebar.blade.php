<aside class="hidden lg:flex lg:w-72 bg-slate-900 text-slate-200 min-h-screen shadow-2xl flex-col">

    {{-- Logo --}}
    <div class="px-6 py-6 border-b border-slate-800">

        <h2 class="text-2xl font-bold text-white">
            ⚡ Auction Admin
        </h2>

        <p class="text-sm text-slate-400 mt-1">
            Management Panel
        </p>

    </div>

    {{-- Menu --}}
    <nav class="p-4 space-y-2">

        <a href="{{ route('admin.dashboard') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

            📊 Dashboard
        </a>

        <a href="{{ route('admin.bids.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.bids.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

            💰 Bids
        </a>

        <a href="{{ route('admin.categories.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

            🏷 Categories
        </a>

        <a href="{{ route('admin.auctions.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.auctions.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

            🔨 Auctions
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.users.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

            👥 Users
        </a>

        <a href="{{ route('admin.reports.index') }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl transition
            {{ request()->routeIs('admin.reports.*') ? 'bg-indigo-600 text-white shadow-lg' : 'hover:bg-slate-800' }}">

            📈 Reports
        </a>

    </nav>

</aside>
