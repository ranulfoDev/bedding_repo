<x-layouts.admin-layout>

    <div class="max-w-4xl">

        <h1 class="text-3xl font-bold text-slate-800 mb-6">
            Edit Auction
        </h1>

        <div class="bg-white rounded-3xl shadow-xl border border-slate-200 p-8">


            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 p-4 rounded mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.auctions.update', $auction) }}" method="POST" enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="grid md:grid-cols-2 gap-6">

                    {{-- CATEGORY --}}
                    <div>

                        <label class="block mb-2 font-medium">
                            Category
                        </label>

                        <select name="category_id"
                            class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($auction->category_id == $category->id)>

                                    {{ $category->name }}

                                </option>
                            @endforeach

                        </select>

                    </div>

                    {{-- TITLE --}}
                    <div>

                        <label class="block mb-2 font-medium">
                            Title
                        </label>

                        <input type="text" name="title" value="{{ old('title', $auction->title) }}"
                            class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">

                    </div>

                    {{-- START PRICE --}}
                    <div>

                        <label class="block mb-2 font-medium">
                            Starting Price
                        </label>

                        <input type="number" step="0.01" name="starting_price"
                            value="{{ old('starting_price', $auction->starting_price) }}"
                            class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">

                    </div>

                    {{-- STATUS --}}
                    <div>

                        <label class="block mb-2 font-medium">
                            Status
                        </label>

                        <select name="status"
                            class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">

                            <option value="pending" @selected($auction->status == 'pending')>

                                Pending

                            </option>

                            <option value="approved" @selected($auction->status == 'approved')>

                                Approved

                            </option>

                            <option value="active" @selected($auction->status == 'active')>

                                Active

                            </option>

                            <option value="ended" @selected($auction->status == 'ended')>

                                Ended

                            </option>

                        </select>

                    </div>

                    {{-- START TIME --}}
                    <div>

                        <label class="block mb-2 font-medium">
                            Start Time
                        </label>

                        <input type="datetime-local" name="start_time"
                            value="{{ old('start_time', \Carbon\Carbon::parse($auction->start_time)->format('Y-m-d\TH:i')) }}"
                            class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">

                    </div>

                    {{-- END TIME --}}
                    <div>

                        <label class="block mb-2 font-medium">
                            End Time
                        </label>

                        <input type="datetime-local" name="end_time"
                            value="{{ old('end_time', \Carbon\Carbon::parse($auction->end_time)->format('Y-m-d\TH:i')) }}"
                            class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">

                    </div>

                </div>

                {{-- DESCRIPTION --}}
                <div class="mt-6">

                    <label class="block mb-2 font-medium">
                        Description
                    </label>

                    <textarea name="description" rows="5"
                        class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">{{ old('description', $auction->description) }}</textarea>

                </div>

                {{-- IMAGE --}}
                <div class="mt-6">

                    <label class="block mb-2 font-medium">
                        Auction Image
                    </label>

                    @if ($auction->image)
                        <img src="{{ asset('storage/' . $auction->image) }}"
                            class="w-40 h-40 object-cover rounded-xl mb-3">
                    @endif

                    <input type="file" name="image"
                        class="w-full border border-slate-300 rounded-2xl px-4 py-3 focus:ring-4 focus:ring-indigo-200 focus:border-indigo-500 outline-none transition">

                </div>

                {{-- FEATURED --}}
                <div class="mt-6 flex items-center gap-3">

                    <input type="checkbox" name="is_featured" value="1" @checked($auction->is_featured)>

                    <label>
                        Featured Auction
                    </label>

                </div>

                {{-- BUTTONS --}}
                <div class="flex gap-3 mt-8">

                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                        Update Auction

                    </button>

                    <a href="{{ route('admin.auctions.index') }}"
                        class="bg-slate-200 hover:bg-slate-300 px-6 py-3 rounded-xl">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin-layout>
