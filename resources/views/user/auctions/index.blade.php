<x-layouts.user-layout>

    {{-- HEADER --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8 mb-8">

        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-3xl font-bold text-slate-800">

                    🔨 Browse Auctions

                </h1>

                <p class="text-slate-500 mt-2">

                    Browse, search and filter live auctions

                </p>

            </div>

            <div
                class="hidden md:flex w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-600 items-center justify-center text-2xl">

                🔎

            </div>

        </div>

    </div>

    {{-- SEARCH + FILTER CARD --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-6 mb-8">

        <form action="{{ route('user.auctions.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">

            {{-- SEARCH --}}
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search auction title..."
                class="rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">

            {{-- CATEGORY --}}
            <select name="category" class="rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500">

                <option value="">
                    All Categories
                </option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>

                        {{ $category->name }}

                    </option>
                @endforeach

            </select>

            {{-- BUTTON --}}
            <button class="bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-3 shadow-lg transition">

                🔎 Search Auctions

            </button>

        </form>

    </div>

    {{-- RESULTS HEADER --}}
    <div class="flex items-center justify-between mb-5">

        <h2 class="text-xl font-bold text-slate-800">

            Auction Results

        </h2>

        <span class="bg-indigo-100 text-indigo-700 text-sm px-4 py-2 rounded-full">

            {{ $auctions->total() }} Auctions

        </span>

    </div>

    {{-- AUCTIONS GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($auctions as $auction)
            <div
                class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl overflow-hidden hover:scale-[1.02] hover:shadow-2xl transition duration-300">

                {{-- IMAGE --}}
                <img src="{{ $auction->image ? asset('storage/' . $auction->image) : 'https://placehold.co/600x400' }}"
                    class="w-full h-52 object-cover">

                {{-- CONTENT --}}
                <div class="p-6">

                    {{-- CATEGORY --}}
                    <span class="inline-flex bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full mb-4">

                        {{ $auction->category->name }}

                    </span>

                    {{-- TITLE --}}
                    <h2 class="text-xl font-bold text-slate-800 mb-3">

                        {{ $auction->title }}

                    </h2>

                    {{-- PRICE + BIDS --}}
                    <div class="flex items-center justify-between mb-5">

                        <div>

                            <p class="text-sm text-slate-500">

                                Current Price

                            </p>

                            <h3 class="text-2xl font-bold text-indigo-600">

                                ₱{{ number_format($auction->current_price, 2) }}

                            </h3>

                        </div>

                        <div class="text-right">

                            <p class="text-sm text-slate-500">

                                Bids

                            </p>

                            <p class="font-semibold text-slate-700">

                                {{ $auction->bid_count }}

                            </p>

                        </div>

                    </div>

                    {{-- BUTTON --}}
                    <a href="{{ route('user.auctions.show', $auction) }}"
                        class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-3 transition shadow-lg">

                        View Details
                    </a>

                </div>

            </div>

        @empty

            <div class="col-span-3 bg-white rounded-3xl shadow-xl p-12 text-center">

                <div class="text-5xl mb-4">

                    🔍

                </div>

                <h2 class="text-2xl font-bold text-slate-700">

                    No Auctions Found

                </h2>

                <p class="text-slate-500 mt-2">

                    Try another keyword or category.

                </p>

            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-10">

        {{ $auctions->links() }}

    </div>

</x-layouts.user-layout>
