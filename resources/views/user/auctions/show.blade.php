<x-layouts.user-layout>

    <div id="auction-page">

        {{-- HEADER --}}
        <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8 mb-8">

            <h1 class="text-3xl font-bold text-slate-800">

                👁 Auction Details

            </h1>

            <p class="text-slate-500 mt-2">

                View complete auction information

            </p>

        </div>
        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-700 border border-green-200 rounded-2xl p-4">

                {{ session('success') }}

            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 bg-red-100 text-red-700 border border-red-200 rounded-2xl p-4">

                {{ session('error') }}

            </div>
        @endif

        <div class="grid lg:grid-cols-2 gap-8">

            {{-- IMAGE --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl overflow-hidden">

                <img src="{{ $auction->image ? asset('storage/' . $auction->image) : 'https://placehold.co/800x500' }}"
                    class="w-full h-[420px] object-cover">

            </div>

            {{-- DETAILS --}}
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8">

                {{-- CATEGORY --}}
                @if ($auction->status === 'active' && now()->lessThan($auction->end_time))
                    <div
                        class="mt-3 inline-flex items-center bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                        🟢 Live Auction

                    </div>
                @endif

                {{-- TITLE --}}
                <h1 class="text-3xl font-bold text-slate-800 mt-4">

                    {{ $auction->title }}

                </h1>

                @if ($auction->status === 'ended' || now()->greaterThan($auction->end_time))
                    <div
                        class="mt-3 inline-flex items-center bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">

                        ⛔ Auction Ended

                    </div>
                @endif

                {{-- DESC --}}
                <p class="text-slate-600 leading-relaxed mt-4">

                    {{ $auction->description }}

                </p>

                @if ($auction->status === 'ended')

                    @if (auth()->check() && $auction->winner_id === auth()->id())
                        <div class="mt-4 bg-green-100 border border-green-300 text-green-700 p-4 rounded-xl">

                            🎉 Congratulations! You won this auction.

                        </div>
                    @endif

                @endif


                {{-- PRICE CARD --}}
                <div class="grid grid-cols-2 gap-4 mt-8">

                    <div class="bg-slate-50 rounded-2xl p-5">

                        <p class="text-sm text-slate-500">

                            Current Price

                        </p>

                        <h2 id="currentPrice" class="text-2xl font-bold text-indigo-600">

                            ₱{{ number_format($auction->current_price, 2) }}

                        </h2>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-5">

                        <p class="text-sm text-slate-500">

                            Total Bids

                        </p>

                        <h2 id="bidCount" class="text-2xl font-bold text-slate-700">

                            {{ $auction->bid_count }}

                        </h2>

                    </div>

                </div>
                @if ($auction->winner)
                    <div class="mt-6 bg-green-50 border border-green-200 rounded-3xl p-5">

                        <h3 class="text-lg font-bold text-green-700">

                            🏆 Auction Winner

                        </h3>

                        <p class="mt-2 text-slate-700">

                            Winner:
                            <strong>{{ $auction->winner->name }}</strong>

                        </p>

                        <p class="mt-2 text-slate-700">

                            Winning Bid:
                            <strong>
                                ₱{{ number_format($auction->current_price, 2) }}
                            </strong>

                        </p>

                    </div>
                @endif
                {{-- TIME --}}
                <div class="grid grid-cols-2 gap-4 mt-5">

                    <div>

                        <p class="text-sm text-slate-500">

                            Start

                        </p>

                        <p class="font-semibold text-slate-700">

                            {{ $auction->start_time->format('M d, Y h:i A') }}

                        </p>

                    </div>

                    <div>

                        <p class="text-sm text-slate-500">

                            End

                        </p>

                        <p class="font-semibold text-slate-700">

                            {{ $auction->end_time->format('M d, Y h:i A') }}

                        </p>

                    </div>

                </div>

                {{-- COUNTDOWN TIMER --}}
                <div class="mt-5 bg-indigo-50 border border-indigo-200 rounded-3xl p-5">

                    <p class="text-sm text-slate-500">

                        Time Remaining

                    </p>

                    <h2 id="countdown" class="text-2xl font-bold text-indigo-700 mt-2">

                        Loading...

                    </h2>

                </div>

                {{-- BUTTONS --}}
                <div class="grid md:grid-cols-2 gap-4 mt-8">

                    <div id="bidMessage"></div>
                    {{-- BID FORM --}}
                    @if ($auction->status === 'ended' || now()->greaterThan($auction->end_time))
                        <div class="bg-red-50 border border-red-200 text-red-700 text-center py-4 rounded-2xl">

                            ⛔ Auction Ended — Bidding Closed

                        </div>
                    @else
                        <form id="bidForm" action="{{ route('user.bids.store', $auction) }}" method="POST">

                            @csrf

                            <div class="space-y-3">

                                <input type="number" step="0.01" name="bid_amount" id="bid_amount"
                                    placeholder="Enter bid amount" class="w-full rounded-2xl border-slate-200">

                                <button
                                    class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-2xl shadow-lg">

                                    💰 Place Bid

                                </button>

                            </div>

                        </form>
                    @endif
                    {{-- WATCHLIST --}}
                    @php

                        $inWatchlist = \App\Models\Watchlist::where('user_id', auth()->id())
                            ->where('auction_id', $auction->id)
                            ->exists();

                    @endphp

                    <form id="watchlistForm" method="POST" action="{{ route('user.watchlist.toggle', $auction) }}">

                        @csrf

                        <button id="watchlistButton" type="submit"
                            class="w-full py-3 rounded-2xl shadow-lg transition
{{ $inWatchlist ? 'bg-red-500 hover:bg-red-600 text-white' : 'bg-yellow-500 hover:bg-yellow-600 text-white' }}">

                            {{ $inWatchlist ? '❌ Remove Watchlist' : '⭐ Add Watchlist' }}

                        </button>

                    </form>

                    <div id="watchlistMessage" class="mt-3"></div>

                </div>

            </div>

            {{-- GALLERY --}}
            @if ($auction->images->count())

                <div class="mt-8 bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8">

                    <h2 class="text-2xl font-bold text-slate-800 mb-6">

                        Gallery

                    </h2>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

                        @foreach ($auction->images as $image)
                            <img src="{{ asset('storage/' . $image->image) }}"
                                class="rounded-2xl h-40 w-full object-cover">
                        @endforeach

                    </div>

                </div>

            @endif

            {{-- RECENT BIDS --}}
            <div class="mt-8 bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8">

                <div class="flex items-center justify-between mb-6">

                    <h2 class="text-2xl font-bold text-slate-800">

                        📜 Recent Bids

                    </h2>

                    <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">

                        {{ $auction->bids->count() }} bids

                    </span>

                </div>

                <div id="recentBids">

                    @forelse($auction->bids->sortByDesc('created_at')->take(5) as $bid)
                        <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 mb-3">

                            <div>

                                <h3 class="font-semibold text-slate-800">

                                    {{ $bid->user->name }}

                                </h3>

                                <p class="text-sm text-slate-500">

                                    {{ $bid->created_at->diffForHumans() }}

                                </p>

                            </div>

                            <div class="text-right">

                                <p class="text-indigo-600 font-bold text-xl">

                                    ₱{{ number_format($bid->bid_amount, 2) }}

                                </p>

                                @if ($bid->is_winner)
                                    <span
                                        class="inline-block mt-2 bg-yellow-100 text-yellow-700 text-xs px-3 py-1 rounded-full">
                                        🏆 Winner
                                    </span>
                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="bg-slate-50 rounded-2xl p-8 text-center">

                            <h3 class="text-xl font-bold text-slate-700">

                                No bids yet

                            </h3>

                            <p class="text-slate-500 mt-2">

                                Be the first bidder.

                            </p>

                        </div>
                    @endforelse

                </div>

            </div>

        </div>

</x-layouts.user-layout>

<script>
    const countdown = document.getElementById('countdown');

    const endTime = new Date(
        "{{ $auction->end_time }}"
    ).getTime();

    function updateCountdown() {

        const now = new Date().getTime();

        const distance = endTime - now;

        if (distance <= 0) {

            countdown.innerHTML =
                "⛔ Auction Ended";

            return;
        }

        const days = Math.floor(
            distance /
            (1000 * 60 * 60 * 24)
        );

        const hours = Math.floor(
            (distance %
                (1000 * 60 * 60 * 24)) /
            (1000 * 60 * 60)
        );

        const minutes = Math.floor(
            (distance %
                (1000 * 60 * 60)) /
            (1000 * 60)
        );

        const seconds = Math.floor(
            (distance %
                (1000 * 60)) /
            1000
        );

        countdown.innerHTML =
            `${days}d ${hours}h ${minutes}m ${seconds}s`;

    }

    updateCountdown();

    setInterval(
        updateCountdown,
        1000
    );
</script>

<script>
    document
        .getElementById('bidForm')
        ?.addEventListener(
            'submit',
            function(e) {

                e.preventDefault();

                let form = this;

                let formData =
                    new FormData(form);

                fetch(
                        form.action, {

                            method: 'POST',

                            headers: {

                                'X-CSRF-TOKEN': document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    ).content,

                                'Accept': 'application/json'
                            },

                            body: formData
                        }
                    )

                    .then(
                        res => res.json()
                    )

                    .then(
                        data => {

                            let msg =
                                document
                                .getElementById(
                                    'bidMessage'
                                );

                            if (data.success) {

                                msg.innerHTML =
                                    `
                <div class="mb-4 bg-green-100 text-green-700 border border-green-200 rounded-2xl p-4">
                    ${data.message}
                </div>
                `;

                                document
                                    .getElementById(
                                        'currentPrice'
                                    )
                                    .innerText =
                                    '₱' + data.data.current_price;
                                document
                                    .getElementById(
                                        'bidCount'
                                    )
                                    .innerText =
                                    data.data.bid_count;

                                form.reset();

                            } else {

                                msg.innerHTML =
                                    `
                <div class="mb-4 bg-red-100 text-red-700 border border-red-200 rounded-2xl p-4">
                    ${data.message}
                </div>
                `;
                            }
                        }
                    )

                    .catch(async err => {

                        console.log(err);

                        let msg = document.getElementById('bidMessage');

                        msg.innerHTML = `
        <div class="mb-4 bg-red-100 text-red-700 border border-red-200 rounded-2xl p-4">
            Check browser console for exact error.
        </div>
    `;
                    });
</script>

<script>
    function loadLiveBids() {

        fetch(
                "{{ route('user.auctions.live', $auction) }}"
            )

            .then(
                res => res.json()
            )

            .then(
                data => {

                    // PRICE
                    document
                        .getElementById(
                            'currentPrice'
                        )
                        .innerText =
                        '₱' + data.price;

                    // BID COUNT
                    document
                        .getElementById(
                            'bidCount'
                        )
                        .innerText =
                        data.bid_count;

                    // RECENT BIDS
                    let html = '';

                    data.bids.forEach(
                        bid => {

                            html +=
                                `
                    <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50 mb-3">

                        <div>

                            <h3 class="font-semibold text-slate-800">

                                ${bid.user}

                            </h3>

                            <p class="text-sm text-slate-500">

                                ${bid.time}

                            </p>

                        </div>

                        <div>

                            <p class="text-indigo-600 font-bold text-xl">

                                ₱${bid.amount}

                            </p>

                        </div>

                    </div>
                    `;
                        }
                    );

                    document
                        .getElementById(
                            'recentBids'
                        )
                        .innerHTML =
                        html;
                });
    }

    // EVERY 5 SECONDS
    setInterval(
        loadLiveBids,
        5000
    );
</script>
<script>
    document
        .getElementById('watchlistForm')
        ?.addEventListener('submit', function(e) {

            e.preventDefault();

            fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document
                            .querySelector('meta[name="csrf-token"]')
                            .content,
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {

                    const button =
                        document.getElementById(
                            'watchlistButton'
                        );

                    const msg =
                        document.getElementById(
                            'watchlistMessage'
                        );

                    if (data.added) {

                        button.innerHTML =
                            '❌ Remove Watchlist';

                        button.classList.remove(
                            'bg-yellow-500'
                        );

                        button.classList.add(
                            'bg-red-500'
                        );

                    } else {

                        button.innerHTML =
                            '⭐ Add Watchlist';

                        button.classList.remove(
                            'bg-red-500'
                        );

                        button.classList.add(
                            'bg-yellow-500'
                        );
                    }

                    msg.innerHTML =
                        `<div class="mt-3 bg-green-100 text-green-700 border border-green-200 rounded-2xl p-3">
                    ${data.message}
                </div>`;
                });
        });
</script>
