<x-layouts.admin-layout>

    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Categories
            </h1>

            <p class="text-slate-500">
                Manage auction categories
            </p>

        </div>

        <a href="{{ route('admin.categories.create') }}"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-xl shadow">

            + Add Category
        </a>

    </div>

    <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-50">

                    <tr>

                        <th class="px-6 py-4 text-left">
                            ID
                        </th>

                        <th class="px-6 py-4 text-left">
                            Name
                        </th>

                        <th class="px-6 py-4 text-left">
                            Created
                        </th>

                        <th class="px-6 py-4 text-center">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($categories as $category)
                        <tr class="border-b border-slate-100 hover:bg-slate-50">

                            <td class="px-6 py-4">
                                {{ $category->id }}
                            </td>

                            <td class="px-6 py-4 font-medium">
                                {{ $category->name }}
                            </td>

                            <td class="px-6 py-4 text-slate-500">
                                {{ $category->created_at->format('M d, Y') }}
                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2 rounded-lg">

                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST">

                                        @csrf
                                        @method('DELETE')

                                        <button onclick="return confirm('Delete category?')"
                                            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">

                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="text-center py-8 text-slate-500">

                                No categories found.

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="mt-5">

        {{ $categories->links() }}

    </div>

</x-layouts.admin-layout>
