<x-layouts.admin-layout>

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-2xl shadow p-8">

            <div class="flex items-center gap-5 mb-8">

                <div
                    class="w-20 h-20 rounded-full bg-indigo-600 text-white flex items-center justify-center text-3xl font-bold">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div>

                    <h1 class="text-2xl font-bold text-slate-800">
                        {{ auth()->user()->name }}
                    </h1>

                    <p class="text-slate-500">
                        {{ auth()->user()->email }}
                    </p>

                    <span class="inline-block mt-2 bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-sm">

                        Administrator

                    </span>

                </div>

            </div>

            <form method="POST" action="{{ route('admin.profile.update') }}">

                @csrf

                <div class="space-y-5">

                    <div>

                        <label class="block mb-2">
                            Name
                        </label>

                        <input type="text" name="name" value="{{ auth()->user()->name }}"
                            class="w-full border rounded-xl px-4 py-3">

                    </div>

                    <div>

                        <label class="block mb-2">
                            Email
                        </label>

                        <input type="email" name="email" value="{{ auth()->user()->email }}"
                            class="w-full border rounded-xl px-4 py-3">

                    </div>

                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                        Update Profile

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin-layout>
