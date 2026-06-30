<nav class="relative z-[9999] bg-white/80 backdrop-blur-xl border border-white/50 shadow-sm rounded-3xl mb-8">

    <div class="px-8 py-5 flex items-center justify-between">

        {{-- LEFT --}}
        <div>

            <h1 class="text-2xl font-bold text-slate-800">
                Admin Dashboard
            </h1>

            <p class="text-sm text-slate-500">
                Auction Management System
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
                        Administrator
                    </p>

                </div>

                <div
                    class="w-11 h-11 rounded-full bg-indigo-600 text-white flex items-center justify-center font-bold shadow-lg">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

            </button>

            {{-- DROPDOWN --}}
            <div id="profileDropdown"
                class="hidden absolute right-0 top-16 w-60 bg-white rounded-2xl shadow-2xl border border-slate-100 z-[99999]">

                {{-- USER INFO --}}
                <div class="px-4 py-4 border-b border-slate-100">

                    <p class="font-semibold text-slate-800">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-sm text-slate-500">
                        {{ auth()->user()->email }}
                    </p>

                </div>

                {{-- PROFILE --}}
                <a href="{{ route('admin.profile') }}"
                    class="flex items-center gap-2 px-4 py-3 hover:bg-slate-50 transition">

                    👤 Profile

                </a>

                {{-- SETTINGS --}}
                <a href="{{ route('admin.settings') }}"
                    class="flex items-center gap-2 px-4 py-3 hover:bg-slate-50 transition">

                    ⚙ Settings

                </a>

                {{-- LOGOUT --}}
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                        class="w-full text-left flex items-center gap-2 px-4 py-3 text-red-600 hover:bg-red-50 transition rounded-b-2xl">

                        🚪 Logout

                    </button>

                </form>

            </div>

        </div>

    </div>

</nav>

{{-- SCRIPT --}}
<script>
    const profileBtn = document.getElementById('profileBtn');
    const profileDropdown = document.getElementById('profileDropdown');

    profileBtn.addEventListener('click', function(e) {

        e.stopPropagation();

        profileDropdown.classList.toggle('hidden');

    });

    profileDropdown.addEventListener('click', function(e) {

        e.stopPropagation();

    });

    window.addEventListener('click', function() {

        profileDropdown.classList.add('hidden');

    });
</script>
