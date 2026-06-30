<x-layouts.auth-layout>

    <form method="POST" action="{{ route('register') }}">

        @csrf

        <!-- NAME -->
        <div class="mb-5">

            <label class="block text-white mb-2">
                Full Name
            </label>

            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                class="w-full rounded-xl border border-gray-600 bg-gray-900 text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500">

            @error('name')
                <p class="text-red-400 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- EMAIL -->
        <div class="mb-5">

            <label class="block text-white mb-2">
                Email
            </label>

            <input type="email" name="email" value="{{ old('email') }}" required
                class="w-full rounded-xl border border-gray-600 bg-gray-900 text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500">

            @error('email')
                <p class="text-red-400 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- PASSWORD -->
        <div class="mb-5">

            <label class="block text-white mb-2">
                Password
            </label>

            <input type="password" name="password" required
                class="w-full rounded-xl border border-gray-600 bg-gray-900 text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500">

        </div>

        <!-- CONFIRM -->
        <div class="mb-6">

            <label class="block text-white mb-2">
                Confirm Password
            </label>

            <input type="password" name="password_confirmation" required
                class="w-full rounded-xl border border-gray-600 bg-gray-900 text-white px-4 py-3 focus:ring-2 focus:ring-indigo-500">

        </div>

        <!-- BUTTON -->
        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition">
            Create Account
        </button>

        <!-- LOGIN -->
        <p class="text-center text-gray-300 mt-6 text-sm">

            Already have an account?

            <a href="{{ route('login') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">
                Login
            </a>

        </p>

    </form>

</x-layouts.auth-layout>
