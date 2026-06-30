<nav class="relative z-[9999] bg-white/80 backdrop-blur-xl border border-white/50 shadow-sm rounded-3xl m-6 mb-0">

    <div class="px-8 py-5 flex items-center justify-between">

        {{-- LEFT --}}
        <div>

            <h1 class="text-2xl font-bold text-slate-800">
                User Dashboard
            </h1>

            <p class="text-sm text-slate-500">
                Auction System
            </p>

        </div>

        {{-- RIGHT --}}
        <div class="relative">

            {{-- PROFILE BUTTON --}}
            <button id="profileBtn" class="flex items-center gap-3 hover:bg-slate-100 px-3 py-2 rounded-2xl transition">

                <div class="text-right">

                    <h3 class="font-semibold text-slate-700">
                        {{ auth()->user()->name }}
                    </h3>

                    <p class="text-sm text-slate-500">
                        User
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold shadow-lg">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

            </button>

            {{-- DROPDOWN --}}
            <div id="profileDropdown"
                class="hidden absolute right-0 top-16 w-60 bg-white rounded-2xl shadow-2xl border border-slate-100">

                <div class="px-4 py-4 border-b">

                    <p class="font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-sm text-slate-500">
                        {{ auth()->user()->email }}
                    </p>

                </div>

                {{-- PROFILE --}}
                <a href="{{ route('user.profile.index') }}"
                    class="block px-4 py-3 rounded-xl transition
                    {{ request()->routeIs('user.profile.*') ? 'bg-indigo-600 shadow-lg' : 'hover:bg-slate-800' }}">

                    👤 Profile
                </a>

                <a href="#" class="flex items-center gap-2 px-4 py-3 hover:bg-slate-50">

                    ⚙ Settings
                </a>

                <form method="POST" action="{{ route('logout') }}">

                    @csrf

                    <button type="submit"
                        class="w-full text-left flex items-center gap-2 px-4 py-3 text-red-600 hover:bg-red-50 rounded-b-2xl">

                        🚪 Logout
                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>

<script>
    const profileBtn =
        document.getElementById('profileBtn');

    const profileDropdown =
        document.getElementById('profileDropdown');

    profileBtn.addEventListener(
        'click',
        function(e) {

            e.stopPropagation();

            profileDropdown.classList.toggle(
                'hidden'
            );

        });

    window.addEventListener(
        'click',
        function() {

            profileDropdown.classList.add(
                'hidden'
            );

        });
</script>
