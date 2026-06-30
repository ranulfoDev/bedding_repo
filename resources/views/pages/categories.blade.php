<x-layouts.landing-layout>

    <!-- HERO -->
    <section class="bg-gradient-to-br from-indigo-50 via-white to-blue-50 border-b">

        <div class="max-w-7xl mx-auto px-6 py-16 text-center">

            <span class="inline-flex px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold mb-5">

                📂 Browse Categories

            </span>

            <h1 class="text-5xl font-extrabold text-gray-900 mb-4">

                Explore Auction
                <span class="text-indigo-600">
                    Categories
                </span>

            </h1>

            <p class="text-lg text-gray-500 max-w-2xl mx-auto">

                Discover auctions organized by category and
                find items that match your interests.

            </p>

        </div>

    </section>

    <!-- CATEGORIES -->
    <section class="max-w-7xl mx-auto px-6 py-14">

        <!-- HEADER -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-10 gap-4">

            <div>

                <h2 class="text-3xl font-extrabold text-gray-900">

                    Popular Categories

                </h2>

                <p class="text-gray-500 mt-2">

                    Browse categories and discover active listings.

                </p>

            </div>

            <div class="bg-indigo-100 text-indigo-700 px-4 py-2 rounded-2xl text-sm font-semibold">

                6 Categories

            </div>

        </div>

        <!-- GRID -->
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse($categories as $category)
                <a href="{{ route('categories.show', $category->id) }}"
                    class="group bg-white rounded-3xl border shadow-lg p-8 hover:-translate-y-2 hover:shadow-2xl transition duration-300">

                    <!-- ICON -->
                    <div class="w-16 h-16 rounded-2xl bg-indigo-100 flex items-center justify-center text-3xl mb-5">

                        📂

                    </div>

                    <!-- HEADER -->
                    <div class="flex justify-between items-center mb-3">

                        <h3 class="text-2xl font-bold text-gray-900 group-hover:text-indigo-600 transition">

                            {{ $category->name }}

                        </h3>

                        <span class="bg-indigo-100 text-indigo-700 text-xs px-3 py-1 rounded-full font-semibold">

                            {{ $category->auctions_count }}
                            Auctions

                        </span>

                    </div>

                    <!-- DESCRIPTION -->
                    <p class="text-gray-500 leading-7">

                        Browse auctions under
                        {{ $category->name }}.

                    </p>

                    <!-- FOOTER -->
                    <div class="mt-6 flex items-center text-indigo-600 font-semibold">

                        Explore →
                    </div>

                </a>

            @empty

                <div class="col-span-3 text-center py-20">

                    <h3 class="text-2xl font-bold text-gray-800 mb-3">

                        No Categories Found

                    </h3>

                    <p class="text-gray-500">

                        Please add categories first.

                    </p>

                </div>
            @endforelse

        </div>

    </section>

</x-layouts.landing-layout>
