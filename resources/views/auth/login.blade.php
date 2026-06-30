<x-layouts.auth-layout>

    <form method="POST" action="{{ route('login') }}">

        @csrf

        <!-- EMAIL -->
        <div class="mb-5">

            <label class="block text-white mb-2">
                Email
            </label>

            <input type="email" name="email" value="{{ old('email') }}" required autofocus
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

            @error('password')
                <p class="text-red-400 text-sm mt-2">
                    {{ $message }}
                </p>
            @enderror

        </div>

        <!-- REMEMBER -->
        <div class="flex items-center justify-between mb-6">

            <label class="flex items-center text-gray-300 text-sm">

                <input type="checkbox" name="remember" class="mr-2">

                Remember me

            </label>

            <a href="{{ route('password.request') }}" class="text-indigo-400 text-sm hover:text-indigo-300">
                Forgot Password?
            </a>

        </div>

        <!-- BUTTON -->
        <button type="submit"
            class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl transition">
            Login
        </button>

        <!-- REGISTER -->
        <p class="text-center text-gray-300 mt-6 text-sm">

            Don't have an account?

            <a href="{{ route('register') }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">
                Register
            </a>

        </p>

    </form>

</x-layouts.auth-layout>
