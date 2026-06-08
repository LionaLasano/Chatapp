<section class="p-4">
    <header class="mb-4">
        <h2 class="text-[17px] font-semibold text-[#1c1c1e]">Update Password</h2>
        <p class="text-[13px] text-[#8e8e93] mt-0.5">Ensure your account is using a strong password.</p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Current Password</label>
            <input id="update_password_current_password" name="current_password" type="password" class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff]" autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">New Password</label>
            <input id="update_password_password" name="password" type="password" class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Confirm Password</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff]" autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-[#007aff] text-white font-semibold text-[15px] px-6 py-2 rounded-full hover:bg-[#0066d6] transition-colors">Save</button>
            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-[14px] text-[#34c759]">Saved.</p>
            @endif
        </div>
    </form>
</section>
