<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="email" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Email</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                       class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff] placeholder-[#8e8e93]">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Password</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                       class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff] placeholder-[#8e8e93]">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember"
                       class="rounded border-[#c6c6c8] text-[#007aff] focus:ring-[#007aff]">
                <label for="remember_me" class="ml-2 text-[14px] text-[#3a3a3c]">Remember me</label>
            </div>

            <button type="submit" class="w-full bg-[#007aff] text-white font-semibold text-[16px] py-3 rounded-xl hover:bg-[#0066d6] transition-colors">
                Log In
            </button>

            @if (Route::has('password.request'))
                <div class="text-center">
                    <a href="{{ route('password.request') }}" class="text-[14px] text-[#007aff] hover:underline">Forgot password?</a>
                </div>
            @endif

            <div class="text-center border-t border-[#c6c6c8]/30 pt-4">
                <span class="text-[14px] text-[#8e8e93]">Don't have an account?</span>
                <a href="{{ route('register') }}" class="text-[14px] text-[#007aff] font-semibold ml-1">Sign Up</a>
            </div>
        </div>
    </form>
</x-guest-layout>
