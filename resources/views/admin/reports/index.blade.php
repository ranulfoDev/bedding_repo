<x-layouts.admin-layout>

    {{-- HEADER --}}
    <div class="space-y-8 w-full max-w-full overflow-hidden">
        <div class="fixed inset-0 -z-10 bg-gradient-to-br from-slate-50 via-indigo-50 to-blue-50"></div>
        <div
            class="bg-gradient-to-r from-indigo-600 via-blue-600 to-cyan-500 rounded-3xl p-8 text-white shadow-2xl relative overflow-hidden">

            <div class="absolute inset-0 opacity-10">
                <div class="absolute -top-20 -right-20 w-72 h-72 bg-white rounded-full"></div>
                <div class="absolute bottom-0 left-0 w-52 h-52 bg-white rounded-full"></div>
            </div>

            <div class="relative">
                <h1 class="text-2xl sm:text-3xl lg:text-4xl xl:text-5xl font-black">
                    Reports & Analytics
                </h1>
                <p class="mt-2 text-indigo-100 text-sm sm:text-base lg:text-lg">
                    Professional auction statistics and revenue overview
                </p>
            </div>
        </div>

        {{-- DATE RANGE FILTER  --}}

        <div class="bg-white/80 backdrop-blur-xl rounded-3xl p-6 shadow-xl border border-slate-100">
            <form method="GET">

                <div class="grid md:grid-cols-4 gap-4">

                    <div>
                        <label class="block text-sm mb-2">Start Date</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="w-full rounded-2xl border border-slate-200 p-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div>
                        <label class="block text-sm mb-2">End Date</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="w-full rounded-2xl border border-slate-200 p-3 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200">
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-gradient-to-r from-indigo-600 to-blue-600 text-white rounded-2xl p-3 font-semibold shadow-lg transition">
                            Filter
                        </button>
                    </div>

                    <div class="flex items-end">
                        <a href="{{ route('admin.reports.index') }}"
                            class="w-full text-center bg-slate-100 hover:bg-slate-200 rounded-2xl p-3 font-semibold transition">
                            Reset
                        </a>
                    </div>

                </div>

            </form>
        </div>


        {{-- QUICK INFO --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-2 2xl:grid-cols-4 gap-6 mb-8">
            <div
                class="bg-gradient-to-br from-indigo-600 via-blue-600 to-cyan-500 text-white rounded-3xl p-6 shadow-2xl relative overflow-hidden">

                <div class="absolute -right-10 -top-10 w-40 h-40 bg-white/10 rounded-full"></div>
                <div class="absolute -left-10 -bottom-10 w-32 h-32 bg-white/10 rounded-full"></div>
                <p class="text-sm opacity-80">Total Revenue</p>
                <h2 class="text-4xl font-black mt-2">
                    ₱{{ number_format($totalSales, 2) }}
                </h2>
                <p class="mt-3 text-sm opacity-80">Revenue from completed auctions</p>
            </div>

            <div
                class="bg-white rounded-3xl p-6 border border-slate-100 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">
                <p class="text-sm text-slate-500">Revenue This Month</p>
                <h2 class="text-4xl font-black text-indigo-600 mt-2">
                    ₱{{ number_format($revenueThisMonth, 2) }}
                </h2>
                <div class="mt-4 flex items-center gap-2">
                    <span>📊</span>
                    <span class="text-sm text-slate-500">{{ now()->format('F Y') }}</span>
                </div>
            </div>
            <div class="bg-white rounded-3xl p-6 shadow-xl min-w-0">
                <p class="text-sm text-slate-500">Growth Percentage</p>
                <h2 class="text-4xl font-black text-emerald-600 mt-2">
                    {{ number_format($growthPercentage, 1) }}%
                </h2>
                <div class="mt-4 flex items-center gap-2">
                    <span>📈</span>
                    <span class="text-sm text-slate-500">Compared to last month</span>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-xl min-w-0">
                <p class="text-slate-500 text-sm">🏆 Top Bidder</p>
                <h2 class="text-2xl font-black mt-2 break-words">
                    {{ $topBidder->name ?? 'N/A' }}
                </h2>
                <p class="text-slate-500 mt-2">
                    {{ $topBidder->bids_count ?? 0 }} bids placed
                </p>
            </div>

        </div>

        {{-- STATS ROW --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-3xl p-6 shadow-xl min-w-0">
                <p class="text-slate-500 text-sm">🔥 Most Active Auction</p>
                <h2 class="text-xl font-black mt-2 break-words">
                    {{ $mostActiveAuction->title ?? 'N/A' }}
                </h2>
                <p class="text-slate-500 mt-2">
                    {{ $mostActiveAuction->bids_count ?? 0 }} bids
                </p>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-xl flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Users</p>
                    <h2 class="text-3xl font-black mt-2">{{ $totalUsers }}</h2>
                </div>
                <div class="text-3xl">👥</div>
            </div>

            <div class="bg-white rounded-3xl p-6 shadow-xl flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total Bids</p>
                    <h2 class="text-3xl font-black text-indigo-600 mt-2">{{ $totalBids }}</h2>
                </div>
                <div class="text-3xl">💰</div>
            </div>

        </div>

        {{-- CHARTS --}}
        <div class="grid lg:grid-cols-2 gap-8 mb-8">
            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-lg hover:shadow-xl transition">
                <h2 class="text-xl font-black mb-6">Revenue Analytics</h2>
                <div class="relative h-64 sm:h-72 lg:h-80 w-full"><canvas id="revenueChart"></canvas></div>
            </div>

            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-lg hover:shadow-xl transition">
                <h2 class="text-xl font-black mb-6">User Growth</h2>
                <div class="relative h-64 sm:h-72 lg:h-80 w-full"><canvas id="userChart"></canvas></div>
            </div>

        </div>

        <div class="grid lg:grid-cols-2 gap-8 mb-8">

            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-lg hover:shadow-xl transition">
                <h2 class="text-xl font-black mb-6">Category Distribution</h2>
                <div class="relative h-64 sm:h-72 lg:h-80 w-full"><canvas id="categoryChart"></canvas></div>
            </div>

            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-lg hover:shadow-xl transition">
                <h2 class="text-xl font-black mb-6">Bid Activity Graph</h2>
                <div class="relative h-64 sm:h-72 lg:h-80 w-full"><canvas id="bidChart"></canvas></div>
            </div>

        </div>

        {{-- TOP DATA --}}
        <div class="grid lg:grid-cols-2 gap-8 mb-8">

            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-lg hover:shadow-xl transition">
                <h2 class="font-black text-xl mb-6">Top Categories</h2>

                @if ($topCategories->count())
                    @foreach ($topCategories as $category)
                        <div class="mb-5">
                            <div class="flex justify-between mb-2">
                                <span>{{ $category->name }}</span>
                                <span>{{ $category->auctions_count }}</span>
                            </div>
                            <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                                <div class="h-3 rounded-full bg-gradient-to-r from-indigo-500 to-blue-500"
                                    style="width: {{ $maxCategory > 0 ? ($category->auctions_count / $maxCategory) * 100 : 0 }}%">
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-slate-500">No categories found.</p>
                @endif
            </div>

            <div class="bg-white rounded-3xl p-8 border border-slate-100 shadow-lg hover:shadow-xl transition">
                <h2 class="font-black text-xl mb-6">Highest Selling Auctions</h2>

                @foreach ($topAuctions as $auction)
                    <div class="p-4 rounded-2xl bg-slate-50 mb-4 flex flex-col sm:flex-row gap-2 sm:justify-between">
                        <span class="font-semibold break-words">{{ $auction->title }}</span>
                        <span class="font-black text-green-600">
                            ₱{{ number_format($auction->current_price, 2) }}
                        </span>
                    </div>
                @endforeach

            </div>

        </div>

        {{-- SUMMARY + WINNERS --}}
        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

            <div class="bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl border border-white/50 p-8">

                <div class="flex items-center justify-between mb-6">
                    <h2 class="font-black text-2xl text-slate-800">Auction Summary</h2>
                    <span class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-600 text-xs font-bold">LIVE</span>
                </div>

                <div class="space-y-5">

                    <div class="flex justify-between p-4 rounded-2xl bg-slate-50">
                        <span>Active Auctions</span>
                        <span class="font-black text-green-600">{{ $activeAuctions }}</span>
                    </div>

                    <div class="flex justify-between p-4 rounded-2xl bg-slate-50">
                        <span>Ended Auctions</span>
                        <span class="font-black text-red-500">{{ $endedAuctions }}</span>
                    </div>

                    <div class="flex justify-between p-4 rounded-2xl bg-slate-50">
                        <span>Total Bids</span>
                        <span class="font-black text-indigo-600">{{ $totalBids }}</span>
                    </div>

                    <div class="flex justify-between p-4 rounded-2xl bg-amber-50 border border-amber-100">
                        <span>Total Revenue</span>
                        <span class="font-black text-amber-600">₱{{ number_format($totalSales, 2) }}</span>
                    </div>

                </div>
            </div>

            <div
                class="xl:col-span-2 bg-white/90 backdrop-blur-xl rounded-3xl shadow-xl border border-white/50 overflow-hidden">

                <div class="px-8 py-5 border-b bg-gradient-to-r from-slate-50 to-white flex justify-between">
                    <div>
                        <h2 class="font-black text-2xl text-slate-800">Recent Winners</h2>
                        <p class="text-sm text-slate-500 mt-1">Latest completed auction winners</p>
                    </div>
                    <div class="text-sm text-slate-500">{{ now()->format('F d, Y') }}</div>
                </div>
                <div class="overflow-x-auto w-full">
                    <table class="min-w-[700px] w-full text-sm">

                        <thead class="bg-gradient-to-r from-slate-100 to-slate-50 border-b sticky top-0 z-10">
                            <tr>
                                <th class="px-6 py-4 text-left">Auction</th>
                                <th class="px-6 py-4 text-left">Winner</th>
                                <th class="px-6 py-4 text-left">Category</th>
                                <th class="px-6 py-4 text-left">Final Price</th>
                                <th class="px-6 py-4 text-left">Status</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($winners as $auction)
                                <tr class="border-b border-slate-100 hover:bg-indigo-50/50 transition">
                                    <td class="px-6 py-5 font-bold text-slate-700">{{ $auction->title }}</td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="px-4 py-2 rounded-full bg-green-100 text-green-700 text-xs font-bold">
                                            {{ $auction->winner->name ?? 'N/A' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5">{{ $auction->category->name ?? 'N/A' }}</td>
                                    <td class="px-6 py-5 font-black text-amber-600">
                                        ₱{{ number_format($auction->current_price, 2) }}
                                    </td>
                                    <td class="px-6 py-5">
                                        <span
                                            class="px-3 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold">
                                            Completed
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-16 text-slate-500">
                                        No completed auction winners yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

            </div>

        </div>

        {{-- CHART JS --}}
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            new Chart(document.getElementById('revenueChart'), {
                type: 'line',
                data: {
                    labels: @json($monthlyRevenue->pluck('month')),
                    datasets: [{
                        label: 'Revenue',
                        data: @json($monthlyRevenue->pluck('revenue')),
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            new Chart(document.getElementById('userChart'), {
                type: 'bar',
                data: {
                    labels: @json($monthlyUsers->pluck('month')),
                    datasets: [{
                        label: 'Users',
                        data: @json($monthlyUsers->pluck('total')),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            new Chart(document.getElementById('categoryChart'), {
                type: 'doughnut',
                data: {
                    labels: @json($categoryLabels),
                    datasets: [{
                        data: @json($categoryData)
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            new Chart(document.getElementById('bidChart'), {
                type: 'line',
                data: {
                    labels: @json($monthlyBids->pluck('month')),
                    datasets: [{
                        label: 'Bids',
                        data: @json($monthlyBids->pluck('total')),
                        borderWidth: 3,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        </script>

    </div>

</x-layouts.admin-layout>
