<x-layouts.admin-layout>

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                User Details
            </h1>

            <p class="text-slate-500">
                View user activity
            </p>

        </div>

        <a href="{{ route('admin.users.index') }}" class="bg-slate-200 hover:bg-slate-300 px-5 py-3 rounded-xl">

            ← Back

        </a>

    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- PROFILE --}}
        <div class="bg-white rounded-2xl shadow border border-slate-100 p-6">

            <div class="flex items-center gap-4 mb-4">

                <div
                    class="w-16 h-16 rounded-full bg-indigo-100 flex items-center justify-center text-xl font-bold text-indigo-700">

                    {{ strtoupper(substr($user->name, 0, 1)) }}

                </div>

                <div>

                    <h2 class="text-xl font-bold">

                        {{ $user->name }}

                    </h2>

                    <p class="text-slate-500">

                        {{ $user->email }}

                    </p>

                </div>

            </div>

            <div class="space-y-3">

                <div>

                    <p class="text-sm text-slate-500">
                        Role
                    </p>

                    <p class="font-medium">
                        {{ ucfirst($user->role) }}
                    </p>

                </div>

                <div>

                    <p class="text-sm text-slate-500">
                        Joined
                    </p>

                    <p class="font-medium">
                        {{ $user->created_at->format('M d, Y') }}
                    </p>

                </div>

            </div>

        </div>

        {{-- USER ACTIVITY --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- BID HISTORY --}}
            <div class="bg-white rounded-2xl shadow border border-slate-100 p-6">

                <h2 class="font-semibold text-lg mb-4">
                    Bid History
                </h2>

                @forelse($user->bids as $bid)
                    <div class="border-b py-3">

                        <div class="font-medium">

                            {{ $bid->auction->title }}

                        </div>

                        <div class="text-sm text-slate-500">

                            ₱{{ number_format($bid->bid_amount, 2) }}

                        </div>

                    </div>

                @empty

                    <p class="text-slate-500">
                        No bids yet.
                    </p>
                @endforelse

            </div>

            {{-- WATCHLIST --}}
            <div class="bg-white rounded-2xl shadow border border-slate-100 p-6">

                <h2 class="font-semibold text-lg mb-4">
                    Watchlist
                </h2>

                @forelse($user->watchlists as $watch)
                    <div class="border-b py-3">

                        {{ $watch->auction->title }}

                    </div>

                @empty

                    <p class="text-slate-500">
                        Empty watchlist.
                    </p>
                @endforelse

            </div>

            {{-- WON AUCTIONS --}}
            <div class="bg-white rounded-2xl shadow border border-slate-100 p-6">

                <h2 class="font-semibold text-lg mb-4">
                    Won Auctions
                </h2>

                @forelse($user->wonAuctions as $auction)
                    <div class="border-b py-3">

                        {{ $auction->title }}

                    </div>

                @empty

                    <p class="text-slate-500">
                        No won auctions.
                    </p>
                @endforelse

            </div>

        </div>

    </div>

</x-layouts.admin-layout>
