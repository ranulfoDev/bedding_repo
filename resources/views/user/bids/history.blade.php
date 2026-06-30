<x-layouts.user-layout>

    {{-- HEADER --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8 mb-8">

        <h1 class="text-3xl font-bold text-slate-800">

            📜 Bid History

        </h1>

        <p class="text-slate-500 mt-2">

            Track all your placed bids

        </p>

    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-slate-100">

                    <tr>

                        <th class="px-6 py-4 text-left text-slate-600 font-semibold">

                            Auction
                        </th>

                        <th class="px-6 py-4 text-left text-slate-600 font-semibold">

                            Category
                        </th>

                        <th class="px-6 py-4 text-left text-slate-600 font-semibold">

                            Bid Amount
                        </th>

                        <th class="px-6 py-4 text-left text-slate-600 font-semibold">

                            Date
                        </th>

                        <th class="px-6 py-4 text-left text-slate-600 font-semibold">

                            Status
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($bids as $bid)
                        <tr class="border-t border-slate-100 hover:bg-slate-50 transition">

                            {{-- AUCTION --}}
                            <td class="px-6 py-5">

                                <div class="font-semibold text-slate-800">

                                    {{ $bid->auction->title }}

                                </div>

                            </td>

                            {{-- CATEGORY --}}
                            <td class="px-6 py-5">

                                <span class="bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs">

                                    {{ $bid->auction->category->name }}

                                </span>

                            </td>

                            {{-- BID --}}
                            <td class="px-6 py-5 font-bold text-indigo-600">

                                ₱{{ number_format($bid->bid_amount, 2) }}

                            </td>

                            {{-- DATE --}}
                            <td class="px-6 py-5 text-slate-500">

                                {{ $bid->created_at->format('M d, Y h:i A') }}

                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-5">

                                @if ($bid->is_winner)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">

                                        Winner

                                    </span>
                                @else
                                    <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">

                                        Active

                                    </span>
                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="5" class="text-center py-12">

                                <div class="text-5xl mb-3">

                                    📜

                                </div>

                                <h2 class="text-xl font-bold text-slate-700">

                                    No Bid History

                                </h2>

                                <p class="text-slate-500 mt-2">

                                    Your bids will appear here.

                                </p>

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-8">

        {{ $bids->links() }}

    </div>

</x-layouts.user-layout>
