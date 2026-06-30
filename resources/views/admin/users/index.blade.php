<x-layouts.admin-layout>

    {{-- HEADER --}}
    <div class="flex items-center justify-between mb-6">

        <div>

            <h1 class="text-3xl font-bold text-slate-800">
                Users
            </h1>

            <p class="text-slate-500">
                Manage registered users
            </p>

        </div>

    </div>

    {{-- TABLE --}}
    <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-50 border-b">

                    <tr>

                        <th class="px-6 py-4 text-left">
                            ID
                        </th>

                        <th class="px-6 py-4 text-left">
                            Name
                        </th>

                        <th class="px-6 py-4 text-left">
                            Email
                        </th>

                        <th class="px-6 py-4 text-left">
                            Role
                        </th>

                        <th class="px-6 py-4 text-left">
                            Joined
                        </th>

                        <th class="px-6 py-4 text-center">
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($users as $user)
                        <tr class="border-b hover:bg-slate-50">

                            <td class="px-6 py-4">

                                {{ $user->id }}

                            </td>

                            <td class="px-6 py-4 font-medium">

                                {{ $user->name }}

                            </td>

                            <td class="px-6 py-4 text-slate-500">

                                {{ $user->email }}

                            </td>

                            <td class="px-6 py-4">

                                <span
                                    class="px-3 py-1 rounded-full text-xs font-medium

                                    @if ($user->role == 'admin') bg-indigo-100 text-indigo-700
                                    @else
                                        bg-green-100 text-green-700 @endif">

                                    {{ ucfirst($user->role) }}

                                </span>

                            </td>

                            <td class="px-6 py-4 text-slate-500">

                                {{ $user->created_at->format('M d, Y') }}

                            </td>

                            <td class="px-6 py-4">

                                <div class="flex justify-center gap-2">

                                    {{-- VIEW --}}
                                    <a href="{{ route('admin.users.show', $user) }}"
                                        class="bg-sky-500 hover:bg-sky-600 text-white px-3 py-2 rounded-lg text-xs">

                                        View
                                    </a>

                                    {{-- DELETE --}}
                                    @if ($user->role !== 'admin')
                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST">

                                            @csrf
                                            @method('DELETE')

                                            <button onclick="return confirm('Delete user?')"
                                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-2 rounded-lg text-xs">

                                                Delete
                                            </button>

                                        </form>
                                    @endif

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="text-center py-8 text-slate-500">

                                No users found.

                            </td>

                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- PAGINATION --}}
    <div class="mt-6">

        {{ $users->links() }}

    </div>

</x-layouts.admin-layout>
