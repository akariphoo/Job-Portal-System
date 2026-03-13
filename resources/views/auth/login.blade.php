<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-[#f9fafb] px-4 py-8">

        <div class="max-w-md w-full">
            <div class="bg-white p-6 sm:p-8 shadow-xl rounded-2xl border border-gray-100">

                <div class="text-center mb-6">
                    <div class="inline-flex items-center justify-center w-12 h-12 bg-indigo-600 rounded-xl shadow-lg mb-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-900">Welcome Back</h2>
                    <p class="text-xs text-gray-500 mt-1">Enter your credentials to continue</p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-gray-600 uppercase tracking-wider mb-1">Email Address</label>
                        <input id="email" type="email" name="email" :value="old('email')" required autofocus
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all text-sm outline-none"
                            placeholder="name@example.com">
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <div class="flex justify-between mb-1">
                            <label for="password" class="text-xs font-bold text-gray-600 uppercase tracking-wider">Password</label>
                            @if (Route::has('password.request'))
                                <a class="text-xs font-semibold text-indigo-600 hover:underline" href="{{ route('password.request') }}">Forgot?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required
                            class="w-full px-4 py-2.5 rounded-lg border border-gray-200 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100 transition-all text-sm outline-none"
                            placeholder="••••••••">
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    {{-- <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500 cursor-pointer">
                        <label for="remember_me" class="ml-2 text-xs text-gray-600 cursor-pointer">Remember me</label>
                    </div> --}}

                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2.5 rounded-lg shadow-md transition-all active:scale-[0.98]">
                        Sign In
                    </button>

                    <div class="relative flex items-center justify-center py-1">
                        <div class="flex-grow border-t border-gray-100"></div>
                        <span class="flex-shrink mx-3 text-gray-400 text-[10px] font-bold uppercase">Or</span>
                        <div class="flex-grow border-t border-gray-100"></div>
                    </div>

                    <a href="{{ route('register') }}" class="block w-full text-center py-2.5 rounded-lg border border-gray-200 text-gray-700 text-sm font-bold hover:bg-gray-50 transition-all">
                        Create Account
                    </a>
                </form>
            </div>

            <p class="text-center text-gray-400 text-[10px] mt-6 uppercase tracking-widest">
                &copy; {{ date('Y') }} JobPortal System
            </p>
        </div>
    </div>
</x-guest-layout>
