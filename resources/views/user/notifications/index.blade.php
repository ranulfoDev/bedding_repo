<x-layouts.user-layout>

    {{-- HEADER --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8 mb-8">

        <h1 class="text-3xl font-bold text-slate-800">

            🔔 Notifications

        </h1>

        <p class="text-slate-500 mt-2">

            Auction alerts and updates

        </p>

    </div>

    {{-- CARD --}}
    <div class="space-y-5">

        @forelse($notifications as $notification)
            <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-6">

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    {{-- LEFT --}}
                    <div>

                        <div class="flex items-center gap-3 mb-3">

                            <h2 class="font-bold text-lg text-slate-800">

                                {{ $notification->title }}

                            </h2>

                            {{-- BADGE --}}
                            @if (!$notification->is_read)
                                <span class="bg-red-100 text-red-600 text-xs px-3 py-1 rounded-full">

                                    Unread

                                </span>
                            @else
                                <span class="bg-green-100 text-green-600 text-xs px-3 py-1 rounded-full">

                                    Read

                                </span>
                            @endif

                        </div>

                        <p class="text-slate-600 mb-3">

                            {{ $notification->message }}

                        </p>

                        <p class="text-sm text-slate-400">

                            {{ $notification->created_at->diffForHumans() }}

                        </p>

                    </div>

                    {{-- RIGHT --}}
                    @if (!$notification->is_read)
                        <form method="POST" action="{{ route('user.notifications.read', $notification) }}">

                            @csrf
                            @method('PATCH')

                            <button
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-3 rounded-2xl shadow-lg transition">

                                Mark as Read

                            </button>

                        </form>
                    @endif

                </div>

            </div>

        @empty

            <div class="bg-white rounded-3xl shadow-xl p-12 text-center">

                <div class="text-5xl mb-3">

                    🔔

                </div>

                <h2 class="text-2xl font-bold text-slate-700">

                    No Notifications

                </h2>

                <p class="text-slate-500 mt-2">

                    Notifications will appear here.

                </p>

            </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="mt-8">

        {{ $notifications->links() }}

    </div>

</x-layouts.user-layout>
