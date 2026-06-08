<x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="space-y-4">
            <div>
                <label for="name" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Name</label>
                <input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name"
                       class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff] placeholder-[#8e8e93]">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <label for="email" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Email</label>
                <input id="email" type="email" name="email" :value="old('email')" required autocomplete="username"
                       class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff] placeholder-[#8e8e93]">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff] placeholder-[#8e8e93]">
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <label for="password_confirmation" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff] placeholder-[#8e8e93]">
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <button type="submit" class="w-full bg-[#007aff] text-white font-semibold text-[16px] py-3 rounded-xl hover:bg-[#0066d6] transition-colors">
                Create Account
            </button>

            <div class="text-center border-t border-[#c6c6c8]/30 pt-4">
                <span class="text-[14px] text-[#8e8e93]">Already have an account?</span>
                <a href="{{ route('login') }}" class="text-[14px] text-[#007aff] font-semibold ml-1">Log In</a>
            </div>
        </div>
    </form>
</x-guest-layout>
