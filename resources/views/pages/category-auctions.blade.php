<x-layouts.landing-layout>

    <section class="max-w-7xl mx-auto px-6 py-14">

        <!-- HEADER -->
        <div class="mb-12 text-center">

            <h1 class="text-5xl font-extrabold text-gray-900 mb-3">

                {{ $category->name }}

            </h1>

            <p class="text-gray-500 text-lg">

                Browse auctions under this category.

            </p>

        </div>

        <!-- GRID -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse($auctions as $auction)
                <div
                    class="bg-white rounded-3xl shadow-lg border overflow-hidden hover:-translate-y-2 hover:shadow-2xl transition">

                    <img src="{{ $auction->image ?? 'https://via.placeholder.com/600x400' }}"
                        class="w-full h-56 object-cover">

                    <div class="p-6">

                        <h3 class="text-2xl font-bold mb-3">

                            {{ $auction->title }}

                        </h3>

                        <p class="text-gray-500 mb-5">

                            ₱{{ number_format($auction->current_bid ?? $auction->starting_price, 2) }}

                        </p>

                        <a href="{{ route('auctions.show', $auction->id) }}"
                            class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-2xl font-semibold">

                            View Auction

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-3 text-center py-20">

                    <h3 class="text-2xl font-bold">

                        No Auctions Found

                    </h3>

                </div>
            @endforelse

        </div>

    </section>

</x-layouts.landing-layout>
