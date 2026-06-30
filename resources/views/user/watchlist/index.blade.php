<x-layouts.user-layout>

    {{-- HEADER --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8 mb-8">

        <div class="flex items-center justify-between">

            <div>

                <h1 class="text-3xl font-bold text-slate-800">

                    ⭐ My Watchlist

                </h1>

                <p class="text-slate-500 mt-2">

                    Your saved auctions

                </p>

            </div>

            <div
                class="hidden md:flex w-14 h-14 rounded-2xl bg-yellow-100 text-yellow-600 items-center justify-center text-2xl">

                ⭐

            </div>

        </div>

    </div>

    {{-- GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

        @forelse($watchlists as $watchlist)
            @php
                $auction = $watchlist->auction;
            @endphp

            <div
                class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl overflow-hidden hover:scale-[1.02] transition">

                {{-- IMAGE --}}
                <img src="{{ $auction->image ? asset('storage/' . $auction->image) : 'https://placehold.co/600x400' }}"
                    class="w-full h-52 object-cover">

                <div class="p-6">

                    {{-- CATEGORY --}}
                    <span class="inline-flex bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full mb-3">

                        {{ $auction->category->name }}

                    </span>

                    {{-- TITLE --}}
                    <h2 class="text-xl font-bold text-slate-800 mb-3">

                        {{ $auction->title }}

                    </h2>

                    {{-- PRICE --}}
                    <p class="text-2xl font-bold text-indigo-600 mb-4">

                        ₱{{ number_format($auction->current_price, 2) }}

                    </p>

                    {{-- BUTTON --}}
                    <a href="{{ route('user.auctions.show', $watchlist->auction->id) }}"
                        class="block text-center bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl py-3 transition shadow-lg">

                        View Auction

                    </a>

                </div>

            </div>

        @empty

            <div class="col-span-3 bg-white rounded-3xl shadow-xl p-12 text-center">

                <div class="text-5xl mb-4">

                    ⭐

                </div>

                <h2 class="text-2xl font-bold text-slate-700">

                    Watchlist Empty

                </h2>

                <p class="text-slate-500 mt-2">

                    Save auctions to view them here.

                </p>

            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-10">

        {{ $watchlists->links() }}

    </div>

</x-layouts.user-layout>
