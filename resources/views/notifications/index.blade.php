<x-layouts.app-layout>

    <div class="max-w-3xl mx-auto p-6">

        <h1 class="text-3xl font-bold mb-6">
            Notifications
        </h1>

        <div class="bg-white rounded-2xl shadow overflow-hidden">

            @forelse($notifications as $notification)
                <div class="p-4 border-b">

                    <h3 class="font-bold text-slate-800">
                        {{ $notification->title }}
                    </h3>

                    <p class="text-slate-600 mt-1">
                        {{ $notification->message }}
                    </p>

                    <div class="text-sm text-gray-400 mt-2">
                        {{ $notification->created_at->diffForHumans() }}
                    </div>

                </div>

            @empty

                <div class="p-6 text-center text-gray-500">

                    No notifications found.

                </div>
            @endforelse

        </div>

    </div>

</x-layouts.app-layout>
