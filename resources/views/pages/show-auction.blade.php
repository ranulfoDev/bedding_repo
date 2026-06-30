<x-layouts.landing-layout>

    <section class="max-w-6xl mx-auto px-6 py-14">

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border grid lg:grid-cols-2">

            <!-- IMAGE -->
            <div>

                <img src="{{ $auction->image ?? 'https://via.placeholder.com/700x500' }}"
                    class="w-full h-full object-cover">

            </div>

            <!-- DETAILS -->
            <div class="p-10">

                <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm font-semibold">

                    {{ $auction->category->name ?? 'Category' }}

                </span>

                <h1 class="text-4xl font-extrabold text-gray-900 mt-4 mb-4">

                    {{ $auction->title }}

                </h1>

                <p class="text-gray-500 leading-8 mb-6">

                    {{ $auction->description }}

                </p>

                <div class="bg-gray-50 rounded-3xl p-6 mb-6">

                    <p class="text-sm text-gray-500">

                        Current Bid

                    </p>

                    <h2 class="text-3xl font-extrabold text-indigo-600">

                        ₱{{ number_format($auction->current_bid ?? $auction->starting_price, 2) }}

                    </h2>

                </div>

                <div class="flex items-center justify-between mb-8">

                    <div>

                        <p class="text-sm text-gray-500">

                            Ends

                        </p>

                        <h3 class="font-semibold text-red-500">

                            {{ $auction->end_time }}

                        </h3>

                    </div>

                    <div>

                        <p class="text-sm text-gray-500">

                            Status

                        </p>

                        <h3 class="font-semibold">

                            {{ ucfirst($auction->status) }}

                        </h3>

                    </div>

                </div>

                <!-- BUTTON -->
                <a href="{{ route('login') }}"
                    class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-4 font-semibold transition">

                    Place Bid

                </a>

            </div>

        </div>

    </section>

</x-layouts.landing-layout>
