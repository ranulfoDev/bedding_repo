<x-layouts.admin-layout>

    <div class="max-w-4xl">

        <h1 class="text-3xl font-bold text-slate-800 mb-6">
            Create Auction
        </h1>

        <div class="bg-white rounded-2xl shadow p-6">

            <form action="{{ route('admin.auctions.store') }}" method="POST" enctype="multipart/form-data">

                @csrf

                @if ($errors->any())
                    <div class="mb-5 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid md:grid-cols-2 gap-6">

                    {{-- CATEGORY --}}
                    <div>
                        <label class="block mb-2 font-medium">Category</label>
                        <select name="category_id" class="w-full border rounded-xl px-4 py-3">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- TITLE --}}
                    <div>
                        <label class="block mb-2 font-medium">Title</label>
                        <input type="text" name="title" value="{{ old('title') }}"
                            class="w-full border rounded-xl px-4 py-3">
                    </div>

                    {{-- STARTING PRICE --}}
                    <div>
                        <label class="block mb-2 font-medium">Starting Price</label>
                        <input type="number" step="0.01" name="starting_price" value="{{ old('starting_price') }}"
                            class="w-full border rounded-xl px-4 py-3">
                    </div>

                    {{-- STATUS --}}
                    <div>
                        <label class="block mb-2 font-medium">Status</label>
                        <select name="status" class="w-full border rounded-xl px-4 py-3">
                            <option value="pending" @selected(old('status') == 'pending')>Pending</option>
                            <option value="approved" @selected(old('status') == 'approved')>Approved</option>
                            <option value="active" @selected(old('status') == 'active')>Active</option>
                        </select>
                    </div>

                    {{-- START TIME --}}
                    <div>
                        <label class="block mb-2 font-medium">Start Time</label>
                        <input type="datetime-local" name="start_time" value="{{ old('start_time') }}"
                            class="w-full border rounded-xl px-4 py-3">
                    </div>

                    {{-- END TIME --}}
                    <div>
                        <label class="block mb-2 font-medium">End Time</label>
                        <input type="datetime-local" name="end_time" value="{{ old('end_time') }}"
                            class="w-full border rounded-xl px-4 py-3">
                    </div>

                </div>

                {{-- DESCRIPTION (FULL WIDTH) --}}
                <div class="mt-6">
                    <label class="block mb-2 font-medium">Description</label>
                    <textarea name="description" rows="5" class="w-full border rounded-xl px-4 py-3">{{ old('description') }}</textarea>
                </div>

                {{-- IMAGE (FULL WIDTH) --}}
                <div class="mt-6">
                    <label class="block mb-2 font-medium">Auction Image</label>
                    <input type="file" name="image" class="w-full border rounded-xl px-4 py-3">
                </div>

                {{-- FEATURED CHECKBOX --}}
                <div class="mt-6 flex items-center gap-3">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured'))>
                    <label class="font-medium">Featured Auction</label>
                </div>

                {{-- BUTTONS --}}
                <div class="flex gap-3 mt-8">
                    <button type="submit" class="bg-indigo-600 text-white px-6 py-3 rounded-xl hover:bg-indigo-700">
                        Save Auction
                    </button>
                    <a href="{{ route('admin.auctions.index') }}"
                        class="bg-slate-200 px-6 py-3 rounded-xl hover:bg-slate-300">
                        Cancel
                    </a>
                </div>

            </form>

        </div>

    </div>

</x-layouts.admin-layout>
