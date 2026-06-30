<x-layouts.landing-layout>

    <!-- HERO SECTION -->
    <section class="relative overflow-hidden">

        <!-- BACKGROUND -->
        <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 via-white to-purple-50"></div>

        <div class="relative max-w-7xl mx-auto px-6 py-24">

            <div class="grid lg:grid-cols-2 gap-16 items-center">

                <!-- LEFT CONTENT -->
                <div>

                    <!-- BADGE -->
                    <div
                        class="inline-flex items-center gap-2 bg-indigo-100 text-indigo-700 px-5 py-2 rounded-full text-sm font-semibold mb-6">

                        🔥 Live Auctions Available

                    </div>

                    <!-- TITLE -->
                    <h1 class="text-5xl lg:text-7xl font-extrabold leading-tight text-gray-900 mb-6">

                        Bid Smarter.
                        <span class="text-indigo-600">
                            Win Faster.
                        </span>

                    </h1>

                    <!-- DESCRIPTION -->
                    <p class="text-lg text-gray-600 leading-relaxed mb-8 max-w-xl">

                        Join the ultimate online auction platform where you can
                        discover premium products, place competitive bids,
                        and win exclusive deals in real-time.

                    </p>

                    <!-- BUTTONS -->
                    <div class="flex flex-wrap gap-4">

                        <a href="#featured-auctions"
                            class="px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-2xl shadow-lg transition duration-300">

                            Explore Auctions

                        </a>

                        <a href="{{ route('register') }}"
                            class="px-8 py-4 border border-gray-300 hover:bg-gray-100 text-gray-800 font-semibold rounded-2xl transition duration-300">

                            Get Started

                        </a>

                    </div>

                    <!-- STATS -->
                    <div class="grid grid-cols-3 gap-6 mt-14">

                        <div>

                            <h3 class="text-3xl font-bold text-indigo-600">
                                10K+
                            </h3>

                            <p class="text-gray-500 mt-1">
                                Active Users
                            </p>

                        </div>

                        <div>

                            <h3 class="text-3xl font-bold text-indigo-600">
                                5K+
                            </h3>

                            <p class="text-gray-500 mt-1">
                                Auctions
                            </p>

                        </div>

                        <div>

                            <h3 class="text-3xl font-bold text-indigo-600">
                                ₱1M+
                            </h3>

                            <p class="text-gray-500 mt-1">
                                Total Bids
                            </p>

                        </div>

                    </div>

                </div>

                <!-- RIGHT IMAGE -->
                <div class="relative">

                    <!-- MAIN CARD -->
                    <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border border-gray-200">

                        <div class="relative">
                            <img src="{{ asset('storage/auctions/hero.png') }}" alt="Auction Marketplace"
                                class="w-full h-[450px] object-cover">
                            <span
                                class="absolute top-4 left-4 bg-green-500 text-white px-4 py-2 rounded-full font-semibold">

                                ● LIVE AUCTION

                            </span>

                        </div>

                        <div class="p-6">

                            <div class="flex items-center justify-between mb-4">

                                <span class="bg-green-100 text-green-700 px-4 py-1 rounded-full text-sm font-semibold">

                                    Active Bidding

                                </span>

                                <span class="text-gray-500 text-sm">
                                    1,248 bids
                                </span>

                            </div>

                            <h2 class="text-2xl font-bold text-gray-900 mb-2">

                                Premium Auction Marketplace

                            </h2>

                            <p class="text-gray-500 mb-6">

                                Bid on electronics, collectibles, vehicles, gadgets and premium items.

                            </p>

                            <div class="flex items-center justify-between">

                                <div>

                                    <p class="text-gray-500 text-sm">
                                        Current Bid
                                    </p>

                                    <h3 class="text-3xl font-extrabold text-indigo-600">

                                        ₱25,750

                                    </h3>

                                </div>

                                <div class="text-right">

                                    <p class="text-gray-500 text-sm">
                                        Ends In
                                    </p>

                                    <h3 class="font-bold text-gray-900 text-lg">

                                        01 : 45 : 30

                                    </h3>

                                </div>

                            </div>

                        </div>

                    </div>

                    <!-- FLOATING CARD TOP -->
                    <div
                        class="absolute top-6 right-6 bg-white shadow-xl rounded-2xl px-5 py-4 border border-gray-200 hidden lg:block">

                        <p class="text-sm text-gray-500">
                            Active Bidders
                        </p>

                        <h4 class="text-2xl font-bold text-indigo-600">
                            1,248
                        </h4>

                    </div>

                    <!-- FLOATING CARD BOTTOM -->
                    <div
                        class="absolute -bottom-6 -left-6 bg-white shadow-xl rounded-2xl px-5 py-4 border border-gray-200 hidden lg:block">

                        <p class="text-sm text-gray-500">
                            Highest Bid
                        </p>

                        <h4 class="text-2xl font-bold text-green-600">
                            ₱125,000
                        </h4>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- FEATURED AUCTIONS -->
    <section id="featured-auctions" class="py-24 bg-white">

        <div class="max-w-7xl mx-auto px-6">

            <!-- HEADER -->
            <div class="text-center mb-16">

                <h2 class="text-4xl font-extrabold text-gray-900 mb-4">

                    Featured Auctions

                </h2>

                <p class="text-gray-500 max-w-2xl mx-auto">

                    Explore trending live auctions and place your bids before time runs out.

                </p>

            </div>

            <!-- GRID -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse($auctions as $auction)
                    <div
                        class="bg-white border border-gray-200 rounded-3xl overflow-hidden shadow-sm hover:shadow-2xl transition duration-300">

                        <!-- IMAGE -->
                        <div class="relative">

                            <img src="{{ asset('storage/' . $auction->image) }}" alt="{{ $auction->title }}"
                                class="w-full h-64 object-cover">

                            <div
                                class="absolute top-4 left-4 bg-indigo-600 text-white px-3 py-1 rounded-full text-xs font-semibold">

                                LIVE

                            </div>

                        </div>

                        <!-- CONTENT -->
                        <div class="p-6">

                            <div class="flex items-center justify-between mb-4">

                                <span class="text-sm bg-gray-100 text-gray-700 px-3 py-1 rounded-full">

                                    {{ $auction->category->name ?? 'Uncategorized' }}

                                </span>

                                <span class="text-sm text-gray-500">
                                    {{ $auction->bids->count() ?? 0 }} bids

                                </span>

                            </div>

                            <h3 class="text-2xl font-bold text-gray-900 mb-2">

                                {{ $auction->title }}

                            </h3>

                            <p class="text-gray-500 text-sm mb-6">

                                {{ Str::limit($auction->description, 80) }}

                            </p>

                            <!-- PRICE -->
                            <div class="flex items-center justify-between mb-6">

                                <div>

                                    <p class="text-sm text-gray-500">
                                        Current Bid
                                    </p>

                                    <h4 class="text-2xl font-extrabold text-indigo-600">

                                        ₱{{ number_format($auction->current_bid ?? $auction->starting_price, 2) }}

                                    </h4>

                                </div>

                                <div class="text-right">

                                    <p class="text-sm text-gray-500">
                                        Ends In
                                    </p>

                                    <h4 class="font-bold text-gray-900">

                                        {{ \Carbon\Carbon::parse($auction->end_time)->diffForHumans() }}

                                    </h4>

                                </div>

                            </div>

                            <!-- BUTTON -->
                            <a href="{{ route('auctions.show', $auction->id) }}"
                                class="block text-center w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-2xl transition duration-300">

                                Place Bid

                            </a>

                        </div>

                    </div>
                @empty

                    <div class="col-span-3 text-center py-10">
                        No Auctions Found
                    </div>
                @endforelse
            </div>

        </div>

    </section>

</x-layouts.landing-layout>
