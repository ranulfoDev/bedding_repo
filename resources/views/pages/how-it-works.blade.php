<x-layouts.landing-layout>

    <!-- HERO -->
    <section class="bg-gradient-to-br from-indigo-50 via-white to-blue-50 border-b">

        <div class="max-w-7xl mx-auto px-6 py-16 text-center">

            <span class="inline-flex px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 text-sm font-semibold mb-5">

                📖 Auction Guide

            </span>

            <h1 class="text-5xl font-extrabold text-gray-900 mb-4">

                How
                <span class="text-indigo-600">
                    Bidding Works
                </span>

            </h1>

            <p class="text-lg text-gray-500 max-w-3xl mx-auto">

                Learn how to register, place bids,
                and win auctions using BidHub.

            </p>

        </div>

    </section>

    <!-- STEPS -->
    <section class="max-w-7xl mx-auto px-6 py-16">

        <div class="grid md:grid-cols-3 gap-8">

            <!-- STEP 1 -->
            <div class="bg-white rounded-3xl shadow-lg border p-8 text-center">

                <div
                    class="w-16 h-16 mx-auto rounded-2xl bg-indigo-100 flex items-center justify-center text-2xl font-bold text-indigo-600 mb-5">

                    1

                </div>

                <h3 class="text-2xl font-bold mb-3">

                    Register

                </h3>

                <p class="text-gray-500 leading-7">

                    Create your BidHub account
                    to access auctions.

                </p>

            </div>

            <!-- STEP 2 -->
            <div class="bg-white rounded-3xl shadow-lg border p-8 text-center">

                <div
                    class="w-16 h-16 mx-auto rounded-2xl bg-indigo-100 flex items-center justify-center text-2xl font-bold text-indigo-600 mb-5">

                    2

                </div>

                <h3 class="text-2xl font-bold mb-3">

                    Browse Auctions

                </h3>

                <p class="text-gray-500 leading-7">

                    Explore available listings
                    and choose your item.

                </p>

            </div>

            <!-- STEP 3 -->
            <div class="bg-white rounded-3xl shadow-lg border p-8 text-center">

                <div
                    class="w-16 h-16 mx-auto rounded-2xl bg-indigo-100 flex items-center justify-center text-2xl font-bold text-indigo-600 mb-5">

                    3

                </div>

                <h3 class="text-2xl font-bold mb-3">

                    Place Bid

                </h3>

                <p class="text-gray-500 leading-7">

                    Submit your bid and
                    compete fairly.

                </p>

            </div>

        </div>

    </section>

    <!-- RULES -->
    <section class="bg-gray-50 border-y">

        <div class="max-w-7xl mx-auto px-6 py-16">

            <div class="text-center mb-12">

                <h2 class="text-4xl font-extrabold text-gray-900 mb-3">

                    Auction Rules

                </h2>

                <p class="text-gray-500">

                    Important reminders before bidding.

                </p>

            </div>

            <div class="grid md:grid-cols-2 gap-8">

                <div class="bg-white rounded-3xl shadow-lg border p-8">

                    <h3 class="font-bold text-xl mb-3">

                        Highest Bid Wins

                    </h3>

                    <p class="text-gray-500">

                        The highest valid bid before
                        auction closing wins.

                    </p>

                </div>

                <div class="bg-white rounded-3xl shadow-lg border p-8">

                    <h3 class="font-bold text-xl mb-3">

                        Fair Competition

                    </h3>

                    <p class="text-gray-500">

                        Users must follow
                        auction rules honestly.

                    </p>

                </div>

            </div>

        </div>

    </section>

    <!-- CTA -->
    <section class="bg-indigo-600">

        <div class="max-w-7xl mx-auto px-6 py-16 text-center text-white">

            <h2 class="text-4xl font-extrabold mb-4">

                Ready to Join?

            </h2>

            <p class="text-indigo-100 mb-8">

                Start browsing auctions today.

            </p>

            <div class="flex justify-center gap-4 flex-col sm:flex-row">

                <a href="{{ route('auctions') }}"
                    class="px-8 py-4 bg-white text-indigo-600 rounded-2xl font-semibold hover:bg-gray-100 transition">

                    Browse Auctions

                </a>

                <a href="{{ route('register') }}"
                    class="px-8 py-4 border border-white rounded-2xl font-semibold hover:bg-indigo-700 transition">

                    Register

                </a>

            </div>

        </div>

    </section>

</x-layouts.landing-layout>
