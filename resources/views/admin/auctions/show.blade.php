<x-layouts.admin-layout>

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Auction Details
            </h1>

            <p class="text-slate-500">
                View and manage auction
            </p>

        </div>

        <a href="{{ route('admin.auctions.index') }}" class="bg-slate-200 hover:bg-slate-300 px-5 py-3 rounded-xl">

            ← Back
        </a>

    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        {{-- LEFT --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- AUCTION CARD --}}
            <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">

                @if ($auction->image)
                    <img src="{{ asset('storage/' . $auction->image) }}" class="w-full h-96 object-cover">
                @else
                    <div class="w-full h-96 bg-slate-200 flex items-center justify-center text-slate-500">

                        No Image

                    </div>
                @endif

                <div class="p-6">

                    <div class="flex flex-wrap items-center gap-3 mb-4">

                        {{-- STATUS --}}
                        <span
                            class="px-3 py-1 rounded-full text-xs font-medium

                            @if ($auction->status == 'active') bg-green-100 text-green-700
                            @elseif($auction->status == 'pending')
                                bg-yellow-100 text-yellow-700
                            @elseif($auction->status == 'approved')
                                bg-blue-100 text-blue-700
                            @elseif($auction->status == 'rejected')
                                bg-red-100 text-red-700
                            @elseif($auction->status == 'ended')
                                bg-slate-200 text-slate-700 @endif">

                            {{ ucfirst($auction->status) }}

                        </span>

                        {{-- FEATURED --}}
                        @if ($auction->is_featured)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-indigo-100 text-indigo-700">

                                Featured

                            </span>
                        @endif

                    </div>

                    <h2 class="text-3xl font-bold text-slate-800 mb-2">

                        {{ $auction->title }}

                    </h2>

                    <p class="text-slate-500 mb-6">

                        {{ $auction->category->name ?? 'N/A' }}

                    </p>

                    <div class="grid md:grid-cols-2 gap-6 mb-6">

                        <div>

                            <p class="text-sm text-slate-500">
                                Starting Price
                            </p>

                            <h3 class="text-xl font-bold text-slate-700">

                                ₱{{ number_format($auction->starting_price, 2) }}

                            </h3>

                        </div>

                        <div>

                            <p class="text-sm text-slate-500">
                                Current Price
                            </p>

                            <h3 class="text-xl font-bold text-indigo-600">

                                ₱{{ number_format($auction->current_price, 2) }}

                            </h3>

                        </div>

                        <div>

                            <p class="text-sm text-slate-500">
                                Start Time
                            </p>

                            <p class="font-medium">

                                {{ $auction->start_time }}

                            </p>

                        </div>

                        <div>

                            <p class="text-sm text-slate-500">
                                End Time
                            </p>

                            <p class="font-medium">

                                {{ $auction->end_time }}

                            </p>

                        </div>

                    </div>

                    <div>

                        <h3 class="font-semibold text-lg mb-2">
                            Description
                        </h3>

                        <p class="text-slate-600 leading-relaxed">

                            {{ $auction->description }}

                        </p>

                    </div>

                </div>

            </div>

            @if ($auction->winner)
                <div class="mt-6 bg-green-100 border border-green-300 rounded-xl p-4">

                    <h3 class="font-bold text-green-700 mb-2">
                        🏆 Winner Information
                    </h3>

                    <p>
                        <strong>Winner:</strong>
                        {{ $auction->winner->name }}
                    </p>

                    <p>
                        <strong>Winning Bid:</strong>
                        ₱{{ number_format($auction->current_price, 2) }}
                    </p>

                </div>
            @endif

            {{-- BIDS TABLE --}}
            <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">

                <div class="px-6 py-4 border-b">

                    <h2 class="font-semibold text-lg">
                        Bid History
                    </h2>

                </div>

                <div class="overflow-x-auto">

                    <table class="w-full text-sm">

                        <thead class="bg-slate-50">

                            <tr>

                                <th class="px-6 py-4 text-left">
                                    User
                                </th>

                                <th class="px-6 py-4 text-left">
                                    Amount
                                </th>

                                <th class="px-6 py-4 text-left">
                                    Date
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($auction->bids as $bid)
                                <tr class="border-b">

                                    <td class="px-6 py-4">

                                        {{ $bid->user->name }}

                                    </td>

                                    <td class="px-6 py-4 text-indigo-600 font-medium">

                                        ₱{{ number_format($bid->bid_amount, 2) }}

                                    </td>

                                    <td class="px-6 py-4">

                                        {{ $bid->created_at->format('M d, Y h:i A') }}

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="3" class="text-center py-8 text-slate-500">

                                        No bids yet.

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        {{-- RIGHT ACTION PANEL --}}
        <div>

            <div class="bg-white rounded-2xl shadow border border-slate-100 p-6 space-y-3">

                <h2 class="font-semibold text-lg mb-4">
                    Actions
                </h2>


                {{-- APPROVE --}}
                <form action="{{ route('admin.auctions.approve', $auction) }}" method="POST" style="width: 100%;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl">
                        Approve
                    </button>
                </form>

                {{-- REJECT --}}
                <form action="{{ route('admin.auctions.reject', $auction) }}" method="POST" style="width: 100%;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-xl">
                        Reject
                    </button>
                </form>

                {{-- START --}}
                <form action="{{ route('admin.auctions.start', $auction) }}" method="POST" style="width: 100%;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-xl">
                        Start Auction
                    </button>
                </form>

                {{-- END --}}
                <form action="{{ route('admin.auctions.end', $auction) }}" method="POST" style="width: 100%;">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="w-full bg-slate-700 hover:bg-slate-800 text-white py-3 rounded-xl">
                        End Auction
                    </button>
                </form>

                {{-- EDIT --}}
                <a href="{{ route('admin.auctions.edit', $auction) }}"
                    class="block text-center bg-yellow-500 hover:bg-yellow-600 text-white py-3 rounded-xl">

                    Edit Auction
                </a>

            </div>

        </div>

    </div>

</x-layouts.admin-layout>
