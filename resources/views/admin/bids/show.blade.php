<x-layouts.app-layout>

    <div class="max-w-5xl mx-auto p-6">

        <!-- AUCTION TITLE -->
        <h1 class="text-4xl font-bold mb-6">
            {{ $auction->title }}
        </h1>

        <!-- CURRENT PRICE -->
        <div class="bg-white rounded-2xl shadow p-6 mb-6">

            <h2 class="text-lg text-gray-500">
                Current Price
            </h2>

            <h1 class="text-5xl font-bold text-indigo-600 mt-2">
                ₱{{ number_format($auction->current_price, 2) }}
            </h1>

            <p class="text-gray-500 mt-3">
                {{ $auction->bid_count }} bids
            </p>

        </div>

        <!-- WINNING BIDDER -->
        @php
            $winner = $auction->winningBid;
        @endphp

        @if ($winner)
            <div class="bg-green-100 border border-green-200 rounded-2xl p-5 mb-6">

                <h2 class="font-bold text-green-700 text-lg">
                    Winning Bidder
                </h2>

                <p class="mt-2 text-gray-700">
                    {{ $winner->user->name }}
                </p>

            </div>
        @endif

        <!-- BID HISTORY -->
        <div class="bg-white rounded-2xl shadow p-6 mt-6">

            <h2 class="text-2xl font-bold mb-4">
                Bid History
            </h2>

            @foreach ($bids as $bid)
                <div class="border rounded-xl p-3 mb-2">

                    <div class="font-bold">
                        {{ $bid->user->name }}
                    </div>

                    <div>
                        ₱{{ number_format($bid->bid_amount, 2) }}
                    </div>

                    <div class="text-sm text-gray-500">
                        {{ $bid->created_at->diffForHumans() }}
                    </div>

                </div>
            @endforeach

        </div>

    </div>

</x-layouts.app-layout>
