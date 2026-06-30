<x-layouts.admin-layout>

    <div class="max-w-2xl">

        <h1 class="text-3xl font-bold text-slate-800 mb-6">
            Edit Category
        </h1>

        <div class="bg-white rounded-2xl shadow p-6">

            <form action="{{ route('admin.categories.update', $category) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-5">

                    <label class="block mb-2 font-medium">
                        Category Name
                    </label>

                    <input type="text" name="name" value="{{ old('name', $category->name) }}"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-indigo-500">

                    @error('name')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

                <div class="flex gap-3">

                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                        Update
                    </button>

                    <a href="{{ route('admin.categories.index') }}"
                        class="bg-slate-200 hover:bg-slate-300 px-6 py-3 rounded-xl">

                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin-layout>
