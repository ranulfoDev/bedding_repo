<x-layouts.admin-layout>

    <div class="max-w-3xl mx-auto">

        <div class="bg-white rounded-2xl shadow p-8">

            <h1 class="text-2xl font-bold mb-6">
                Change Password
            </h1>

            <form method="POST" action="{{ route('admin.password.update') }}">

                @csrf

                <div class="space-y-5">

                    <div>

                        <label class="block mb-2">
                            Current Password
                        </label>

                        <input type="password" name="current_password" class="w-full border rounded-xl px-4 py-3">

                    </div>

                    <div>

                        <label class="block mb-2">
                            New Password
                        </label>

                        <input type="password" name="password" class="w-full border rounded-xl px-4 py-3">

                    </div>

                    <div>

                        <label class="block mb-2">
                            Confirm Password
                        </label>

                        <input type="password" name="password_confirmation" class="w-full border rounded-xl px-4 py-3">

                    </div>

                    <button class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl">

                        Update Password

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-layouts.admin-layout>
