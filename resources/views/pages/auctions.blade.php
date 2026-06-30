<x-layouts.landing-layout>

    <section class="bg-gradient-to-br from-indigo-50 via-white to-blue-50 border-b">

        <div class="max-w-7xl mx-auto px-6 py-16">

            <div class="text-center">

                <span
                    class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold mb-5">

                    🔥 Live Auction Marketplace

                </span>

                <h1 class="text-5xl font-extrabold text-gray-900 mb-4">

                    Discover & Bid on
                    <span class="text-indigo-600">
                        Premium Auctions
                    </span>

                </h1>

                <p class="text-lg text-gray-500 max-w-2xl mx-auto">

                    Browse active listings, monitor bids, and compete
                    for exclusive items in BidHub.

                </p>

            </div>

            <!-- SEARCH + FILTER -->
            <div class="mt-10 bg-white rounded-3xl shadow-xl border p-5 flex flex-col lg:flex-row gap-4">

                <!-- SEARCH -->
                <input type="text" placeholder="Search auctions..."
                    class="flex-1 rounded-2xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                <!-- CATEGORY -->
                <select class="rounded-2xl border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">

                    <option>
                        All Categories
                    </option>

                    <option>
                        Electronics
                    </option>

                    <option>
                        Vehicles
                    </option>

                    <option>
                        Collectibles
                    </option>

                </select>

                <!-- BUTTON -->
                <button
                    class="px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-semibold transition">

                    Search

                </button>

            </div>

        </div>

    </section>

    <!-- AUCTIONS -->
    <section class="max-w-7xl mx-auto px-6 py-14">

        <!-- SECTION HEADER -->
        <div class="flex items-center justify-between mb-10">

            <div>

                <h2 class="text-3xl font-extrabold text-gray-900">

                    Live Auctions

                </h2>

                <p class="text-gray-500 mt-2">

                    Browse currently active auctions.

                </p>

            </div>

            <span class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-2xl text-sm font-semibold">

                3 Auctions

            </span>

        </div>

        <!-- GRID -->
        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8">

            @forelse($auctions as $auction)
                <div
                    class="bg-white rounded-3xl shadow-lg border overflow-hidden hover:-translate-y-2 hover:shadow-2xl transition duration-300">

                    <div class="relative">

                        <img src="{{ asset('storage/' . $auction->image) }}" class="w-full h-60 object-cover">

                        <span
                            class="absolute top-4 left-4 bg-green-500 text-white text-xs font-semibold px-3 py-1 rounded-full">

                            Live

                        </span>

                    </div>

                    <div class="p-6">

                        <div class="flex justify-between mb-3">

                            <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-semibold">

                                {{ $auction->category->name ?? 'Uncategorized' }}

                            </span>

                            <span class="text-red-500 text-sm">

                                Ends:
                                {{ $auction->end_time ? \Carbon\Carbon::parse($auction->end_time)->diffForHumans() : 'N/A' }}

                            </span>

                        </div>

                        <h3 class="text-2xl font-bold mb-3">

                            {{ $auction->title }}

                        </h3>

                        <div class="flex justify-between mb-6">

                            <div>

                                <p class="text-xs text-gray-500">

                                    Current Bid

                                </p>

                                <h4 class="font-bold text-indigo-600">

                                    ₱{{ number_format($auction->current_bid ?? $auction->starting_price, 2) }}

                                </h4>

                            </div>

                            <div>

                                <p class="text-xs text-gray-500">

                                    Status

                                </p>

                                <h4 class="font-bold">

                                    {{ ucfirst($auction->status) }}

                                </h4>

                            </div>

                        </div>

                        <a href="{{ route('auctions.show', $auction->id) }}"
                            class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-5 font-semibold transition">

                            View Auction
                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-3 text-center py-20">

                    <h3 class="text-2xl font-bold text-gray-800 mb-3">

                        No Auctions Found

                    </h3>

                    <p class="text-gray-500">

                        Please check back later.

                    </p>

                </div>
            @endforelse

        </div>

        <!-- CARD 2 -->
        <div
            class="bg-white rounded-3xl shadow-lg border overflow-hidden hover:-translate-y-2 hover:shadow-2xl transition duration-300">

            <img src="https://via.placeholder.com/600x400" class="w-full h-60 object-cover">

            <div class="p-6">

                <div class="flex justify-between mb-3">

                    <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-semibold">

                        Vehicles

                    </span>

                    <span class="text-red-500 text-sm">

                        Ends Tomorrow

                    </span>

                </div>

                <h3 class="text-2xl font-bold mb-3">

                    Yamaha Mio

                </h3>

                <div class="flex justify-between mb-6">

                    <div>

                        <p class="text-xs text-gray-500">

                            Current Bid

                        </p>

                        <h4 class="font-bold text-indigo-600">

                            ₱45,000

                        </h4>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">

                            Bids

                        </p>

                        <h4 class="font-bold">

                            8

                        </h4>

                    </div>

                </div>

                <a href="#"
                    class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-3 font-semibold transition">

                    View Auction

                </a>

            </div>

        </div>

        </div>

        <!-- EMPTY STATE READY -->
        {{-- 
        <div class="text-center py-20">

            <h3 class="text-2xl font-bold text-gray-800 mb-3">
                No Auctions Found
            </h3>

            <p class="text-gray-500">
                Please check back later.
            </p>

        </div>
        --}}

    </section>

</x-layouts.landing-layout>
