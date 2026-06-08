<section class="p-4">
    <header class="mb-4">
        <h2 class="text-[17px] font-semibold text-[#1c1c1e]">Profile Information</h2>
        <p class="text-[13px] text-[#8e8e93] mt-0.5">Update your account's profile information.</p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Name</label>
            <input id="name" name="name" type="text" class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff]" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <label for="email" class="block text-[13px] font-semibold text-[#8e8e93] uppercase tracking-wide mb-1.5">Email</label>
            <input id="email" name="email" type="email" class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#007aff]" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div class="flex items-center gap-4">
            <button type="submit" class="bg-[#007aff] text-white font-semibold text-[15px] px-6 py-2 rounded-full hover:bg-[#0066d6] transition-colors">Save</button>
            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-[14px] text-[#34c759]">Saved.</p>
            @endif
        </div>
    </form>
</section>
