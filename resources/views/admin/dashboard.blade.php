<x-layouts.admin-layout>

    {{-- HEADER --}}
    <div class="mb-8 bg-white/80 backdrop-blur-xl rounded-3xl p-8 shadow-xl border border-white/60">
        <h1 class="text-3xl font-bold text-slate-800">
            Admin Dashboard
        </h1>

        <p class="text-slate-500 mt-1">
            Welcome back, Admin 👋
        </p>
    </div>

    {{-- STATS --}}
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

        {{-- USERS --}}
        <div class="bg-white rounded-3xl shadow-xl border p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Users</p>
                <div class="w-10 h-10 rounded-2xl bg-indigo-100 flex items-center justify-center">
                    👤
                </div>
            </div>

            <h2 class="text-4xl font-black mt-4">
                {{ $totalUsers }}
            </h2>
        </div>

        {{-- AUCTIONS --}}
        <div class="bg-white rounded-3xl shadow-xl border p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Auctions</p>
                <div class="w-10 h-10 rounded-2xl bg-blue-100 flex items-center justify-center">
                    🏷️
                </div>
            </div>

            <h2 class="text-4xl font-black mt-4">
                {{ $totalAuctions }}
            </h2>
        </div>

        {{-- BIDS --}}
        <div class="bg-white rounded-3xl shadow-xl border p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Bids</p>
                <div class="w-10 h-10 rounded-2xl bg-indigo-100 flex items-center justify-center">
                    💰
                </div>
            </div>

            <h2 class="text-4xl font-black mt-4 text-indigo-600">
                {{ $totalBids }}
            </h2>
        </div>

        {{-- REVENUE --}}
        <div class="bg-white rounded-3xl shadow-xl border p-6">
            <div class="flex items-center justify-between">
                <p class="text-sm text-slate-500">Total Revenue</p>
                <div class="w-10 h-10 rounded-2xl bg-emerald-100 flex items-center justify-center">
                    💵
                </div>
            </div>

            <h2 class="text-3xl font-black mt-4 text-emerald-600">
                ₱{{ number_format($totalRevenue, 2) }}
            </h2>
        </div>

    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8 mb-8">

        {{-- BAR CHART --}}
        <div class="bg-white rounded-3xl shadow-xl border p-6">

            <h2 class="text-xl font-bold text-slate-800 mb-4">
                System Statistics
            </h2>

            <canvas id="statsChart"></canvas>

        </div>

        {{-- PIE CHART --}}
        <div class="bg-white rounded-3xl shadow-xl border p-6">

            <h2 class="text-xl font-bold text-slate-800 mb-4">
                Auction Status
            </h2>

            <canvas id="statusChart"></canvas>

        </div>

    </div>

    {{-- TABLES --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">

        {{-- RECENT BIDS --}}
        <div class="bg-white rounded-3xl shadow-xl border overflow-hidden">

            <div class="px-6 py-5 border-b">
                <h2 class="text-xl font-bold text-slate-800">
                    Recent Bids
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">

                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left">User</th>
                            <th class="px-6 py-4 text-left">Auction</th>
                            <th class="px-6 py-4 text-left">Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentBids as $bid)
                            <tr class="border-b">

                                <td class="px-6 py-4">
                                    {{ $bid->user->name }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $bid->auction->title }}
                                </td>

                                <td class="px-6 py-4 text-indigo-600 font-semibold">
                                    ₱{{ number_format($bid->bid_amount, 2) }}
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-6 text-slate-500">
                                    No bids found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

        {{-- RECENT AUCTIONS --}}
        <div class="bg-white rounded-3xl shadow-xl border overflow-hidden">

            <div class="px-6 py-5 border-b">
                <h2 class="text-xl font-bold text-slate-800">
                    Recent Auctions
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm">

                    <thead class="bg-slate-100">
                        <tr>
                            <th class="px-6 py-4 text-left">Title</th>
                            <th class="px-6 py-4 text-left">Category</th>
                            <th class="px-6 py-4 text-left">Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentAuctions as $auction)
                            <tr class="border-b">

                                <td class="px-6 py-4 font-semibold">
                                    {{ $auction->title }}
                                </td>

                                <td class="px-6 py-4">
                                    {{ $auction->category->name ?? 'N/A' }}
                                </td>

                                <td class="px-6 py-4">

                                    <span
                                        class="
                                        px-3 py-1 rounded-full text-xs font-semibold

                                        @if ($auction->status == 'active') bg-green-100 text-green-700
                                        @elseif($auction->status == 'ended')
                                            bg-red-100 text-red-700
                                        @elseif($auction->status == 'pending')
                                            bg-yellow-100 text-yellow-700
                                        @else
                                            bg-gray-100 text-gray-700 @endif
                                    ">
                                        {{ ucfirst($auction->status) }}
                                    </span>

                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-6 text-slate-500">
                                    No auctions found.
                                </td>
                            </tr>
                        @endforelse

                    </tbody>

                </table>
            </div>

        </div>

    </div>

</x-layouts.admin-layout>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    new Chart(document.getElementById('statsChart'), {
        type: 'bar',

        data: {
            labels: [
                'Users',
                'Auctions',
                'Active',
                'Ended',
                'Pending',
                'Featured',
                'Bids'
            ],

            datasets: [{
                data: [
                    {{ $chartData['users'] }},
                    {{ $chartData['auctions'] }},
                    {{ $chartData['active'] }},
                    {{ $chartData['ended'] }},
                    {{ $chartData['pending'] }},
                    {{ $chartData['featured'] }},
                    {{ $chartData['bids'] }}
                ]
            }]
        },

        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'pie',

        data: {
            labels: [
                'Active',
                'Ended',
                'Pending'
            ],

            datasets: [{
                data: [
                    {{ $activeAuctions }},
                    {{ $endedAuctions }},
                    {{ $pendingAuctions }}
                ]
            }]
        },

        options: {
            responsive: true
        }
    });
</script>
