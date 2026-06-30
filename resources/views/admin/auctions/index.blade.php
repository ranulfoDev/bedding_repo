@php
    use Illuminate\Support\Str;
@endphp

<x-layouts.admin-layout>

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Auctions
            </h1>

            <p class="text-slate-500">
                Manage all auction listings
            </p>

        </div>

        <a href="{{ route('admin.auctions.create') }}"
            class="bg-gradient-to-r from-indigo-600 to-blue-600 hover:scale-105 transition text-white px-6 py-3 rounded-2xl shadow-lg inline-block">

            + Create Auction
        </a>

    </div>

    {{-- SEARCH & FILTER --}}
    <div class="bg-white p-4 rounded-2xl shadow mb-6">

        <form method="GET">

            <div class="flex flex-col md:flex-row gap-3">

                {{-- SEARCH --}}
                <input type="text" name="search" placeholder="Search auction..." value="{{ request('search') }}"
                    class="border border-slate-300 rounded-xl px-4 py-2 w-full">

                {{-- STATUS FILTER --}}
                <select name="status" class="border border-slate-300 rounded-xl px-4 py-2">

                    <option value="">
                        All Status
                    </option>

                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                        Active
                    </option>

                    <option value="ended" {{ request('status') == 'ended' ? 'selected' : '' }}>
                        Ended
                    </option>

                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                    <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                        Cancelled
                    </option>

                </select>

                {{-- BUTTON --}}
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-xl">
                    Search
                </button>

            </div>

        </form>

    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                {{-- TABLE HEAD --}}
                <thead class="bg-slate-50 border-b border-slate-100">

                    <tr>

                        <th class="px-6 py-4 text-left">
                            Image
                        </th>

                        <th class="px-6 py-4 text-left">
                            Title
                        </th>

                        <th class="px-6 py-4 text-left">
                            Category
                        </th>

                        <th class="px-6 py-4 text-left">
                            Price
                        </th>

                        <th class="px-6 py-4 text-left">
                            Status
                        </th>

                        <th class="px-6 py-4 text-left">
                            Winner
                        </th>

                        <th class="px-6 py-4 text-center">
                            Actions
                        </th>

                    </tr>

                </thead>

                {{-- TABLE BODY --}}
                <tbody>

                    @forelse($auctions as $auction)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">

                            {{-- IMAGE --}}
                            <td class="px-6 py-4">

                                @if ($auction->image)
                                    <img src="{{ asset('storage/' . $auction->image) }}"
                                        class="w-16 h-16 rounded-xl object-cover">
                                @else
                                    <div
                                        class="w-16 h-16 rounded-xl bg-slate-200 flex items-center justify-center text-slate-500">

                                        No Image

                                    </div>
                                @endif

                            </td>

                            {{-- TITLE --}}
                            <td class="px-6 py-4">

                                <div class="font-semibold text-slate-700">

                                    {{ $auction->title }}

                                </div>

                                <div class="text-xs text-slate-500">

                                    {{ Str::limit($auction->description, 40) }}

                                </div>

                            </td>

                            {{-- CATEGORY --}}
                            <td class="px-6 py-4">

                                {{ $auction->category->name ?? 'N/A' }}

                            </td>

                            {{-- PRICE --}}
                            <td class="px-6 py-4 font-medium text-indigo-600">

                                ₱{{ number_format($auction->current_price, 2) }}

                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">

                                <span
                                    class="px-4 py-1.5 rounded-full text-xs font-semibold shadow-sm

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

                            </td>

                            {{-- WINNER --}}
                            <td class="px-6 py-4">

                                @if ($auction->winner)
                                    <span class="font-semibold text-green-600">
                                        {{ $auction->winner->name }}
                                    </span>
                                @else
                                    -
                                @endif

                            </td>

                            {{-- ACTIONS --}}
                            <td class="px-6 py-4">

                                <div class="flex flex-wrap justify-center gap-2">

                                    {{-- VIEW --}}
                                    <a href="{{ route('admin.auctions.show', $auction) }}"
                                        class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-2 rounded-lg text-xs">

                                        View
                                    </a>

                                    {{-- EDIT --}}
                                    <a href="{{ route('admin.auctions.edit', $auction) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded-lg text-xs">

                                        Edit
                                    </a>

                                    {{-- DELETE --}}
                                    <form action="{{ route('admin.auctions.destroy', $auction) }}" method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Delete auction?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs">

                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="py-10 text-center text-slate-500">

                                No auctions found.

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">

        {{ $auctions->links() }}

    </div>

</x-layouts.admin-layout>
