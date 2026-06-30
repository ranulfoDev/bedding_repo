<x-layouts.user-layout>

    {{-- HEADER --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8 mb-8">

        <h1 class="text-3xl font-bold text-slate-800">

            👤 My Profile

        </h1>

        <p class="text-slate-500 mt-2">

            Manage your account details

        </p>

    </div>

    {{-- PROFILE CARD --}}
    <div class="bg-white/80 backdrop-blur-xl rounded-3xl border border-white/60 shadow-xl p-8">

        <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data">

            @csrf

            <div class="grid lg:grid-cols-3 gap-8">

                {{-- AVATAR --}}
                <div class="flex flex-col items-center">

                    @if (auth()->user()->avatar)
                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}"
                            class="w-40 h-40 rounded-full object-cover shadow-xl border-4 border-white">
                    @else
                        <div
                            class="w-40 h-40 rounded-full bg-indigo-600 text-white flex items-center justify-center text-5xl font-bold shadow-xl">

                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                        </div>
                    @endif

                    <input type="file" name="avatar" class="mt-5 w-full rounded-2xl border-slate-200">

                </div>

                {{-- INFO --}}
                <div class="lg:col-span-2 space-y-5">

                    {{-- NAME --}}
                    <div>

                        <label class="block text-sm text-slate-600 mb-2">

                            Full Name

                        </label>

                        <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}"
                            class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500">

                    </div>

                    {{-- EMAIL --}}
                    <div>

                        <label class="block text-sm text-slate-600 mb-2">

                            Email

                        </label>

                        <input type="email" value="{{ auth()->user()->email }}" disabled
                            class="w-full rounded-2xl bg-slate-100 border-slate-200">

                    </div>

                    {{-- PHONE --}}
                    <div>

                        <label class="block text-sm text-slate-600 mb-2">

                            Phone

                        </label>

                        <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone) }}"
                            class="w-full rounded-2xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500">

                    </div>

                    {{-- BUTTON --}}
                    <div>

                        <button
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3 rounded-2xl shadow-lg transition">

                            Save Changes

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>

</x-layouts.user-layout>
