<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-50 to-indigo-100">
        <div class="max-w-md w-full bg-white shadow-xl rounded-xl p-8">
            <!-- Header -->
            <h2 class="text-3xl font-bold text-center text-indigo-700 mb-6">Create Your Account</h2>
            <p class="text-center text-gray-500 mb-8">Register as a Job Seeker, Employer, or Recruiter</p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Register Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <x-input-label for="name" :value="__('Name')" class="text-gray-700" />
                    <x-text-input
                        id="name"
                        class="block mt-1 w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg shadow-sm"
                        type="text"
                        name="name"
                        placeholder="Your full name"
                        :value="old('name')"
                        required
                        autofocus
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Email -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Email')" class="text-gray-700" />
                    <x-text-input
                        id="email"
                        class="block mt-1 w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg shadow-sm"
                        type="email"
                        name="email"
                        placeholder="you@example.com"
                        :value="old('email')"
                        required
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Password')" class="text-gray-700" />
                    <x-text-input
                        id="password"
                        class="block mt-1 w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg shadow-sm"
                        type="password"
                        name="password"
                        placeholder="Enter password"
                        required
                        autocomplete="new-password"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-700" />
                    <x-text-input
                        id="password_confirmation"
                        class="block mt-1 w-full border-gray-300 focus:ring-indigo-500 focus:border-indigo-500 rounded-lg shadow-sm"
                        type="password"
                        name="password_confirmation"
                        placeholder="Re-enter password"
                        required
                    />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Role Selection -->
                <div class="mb-6">
                    <x-input-label for="role_id" :value="__('Select Role')" class="text-gray-700" />
                    <select
                        id="role_id"
                        name="role_id"
                        required
                        class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="">-- Select Role --</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('role_id')" class="mt-2 text-sm text-red-600" />
                </div>

                <!-- Submit Button -->
                <div class="flex flex-col sm:flex-row sm:justify-between gap-3 items-center">
                    <x-primary-button class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700">
                        {{ __('Register') }}
                    </x-primary-button>

                    <a href="{{ route('login') }}" class="w-full sm:w-auto inline-block text-center px-4 py-2 border border-indigo-600 rounded-lg text-indigo-600 hover:bg-indigo-50 transition">
                        {{ __('Already have an account? Login') }}
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
