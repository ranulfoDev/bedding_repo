<x-layouts.admin-layout>

    <x-slot name="title">
        Bids
    </x-slot>

    <!-- SEARCH -->
    <div class="mb-6">

        <form method="GET" action="{{ route('admin.bids.index') }}">

            <div class="flex gap-3">

                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search user or auction..."
                    class="w-full border rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500">

                <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 rounded-xl">

                    Search

                </button>

            </div>

        </form>

    </div>

    <div class="p-6">

        <!-- HEADER -->
        <div class="flex justify-between items-center mb-6">

            <div>

                <h1 class="text-3xl font-bold text-slate-800">
                    💰 All Bids
                </h1>

                <p class="text-slate-500 mt-1">
                    Monitor all auction bids
                </p>

            </div>

        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow overflow-hidden border">

            <table class="w-full">

                <thead class="bg-slate-100 text-slate-700">

                    <tr>

                        <th class="p-4 text-left">
                            User
                        </th>

                        <th class="p-4 text-left">
                            Auction
                        </th>

                        <th class="p-4 text-left">
                            Bid Amount
                        </th>

                        <th class="p-4 text-left">
                            Winning Bidder
                        </th>

                        <th class="p-4 text-left">
                            Date
                        </th>

                        <th class="p-4 text-left">
                            Action
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($bids as $bid)
                        @php
                            $winner = $bid->auction->winningBid;
                        @endphp

                        <tr class="border-t hover:bg-slate-50 transition">

                            <!-- USER -->
                            <td class="p-4 font-medium text-slate-700">
                                {{ $bid->user->name }}
                            </td>

                            <!-- AUCTION -->
                            <td class="p-4">
                                {{ $bid->auction->title }}
                            </td>

                            <!-- BID -->
                            <td class="p-4 text-indigo-600 font-bold">
                                ₱{{ number_format($bid->bid_amount, 2) }}
                            </td>

                            <!-- WINNER -->
                            <td class="p-4">

                                @if ($winner)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-bold">

                                        {{ $winner->user->name }}

                                    </span>
                                @else
                                    <span class="text-gray-400">
                                        No Winner
                                    </span>
                                @endif

                            </td>

                            <!-- DATE -->
                            <td class="p-4 text-slate-500">
                                {{ $bid->created_at->format('M d, Y h:i A') }}
                            </td>

                            <!-- ACTION -->
                            <td class="p-4">

                                <form action="{{ route('admin.bids.destroy', $bid) }}" method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Delete this bid?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">

                                        Delete

                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="p-6 text-center text-slate-500">

                                No bids found.

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-layouts.admin-layout>
