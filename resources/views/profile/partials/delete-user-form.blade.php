<section class="p-4 space-y-4">
    <header>
        <h2 class="text-[17px] font-semibold text-[#ff3b30]">Delete Account</h2>
        <p class="text-[13px] text-[#8e8e93] mt-0.5">Once deleted, all data will be permanently removed.</p>
    </header>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-[#ff3b30] text-white font-semibold text-[15px] px-6 py-2 rounded-full hover:bg-[#d63031] transition-colors"
    >Delete Account</x-danger-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <h2 class="text-[17px] font-semibold text-[#1c1c1e]">Are you sure?</h2>
            <p class="text-[14px] text-[#8e8e93] mt-2">Enter your password to confirm deletion.</p>

            <div class="mt-4">
                <input id="password" name="password" type="password" class="w-full bg-[#f2f2f7] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[#ff3b30]" placeholder="Password" />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" x-on:click="$dispatch('close')" class="text-[#8e8e93] text-[15px] font-semibold px-4 py-2">Cancel</button>
                <button type="submit" class="bg-[#ff3b30] text-white font-semibold text-[15px] px-6 py-2 rounded-full">Delete</button>
            </div>
        </form>
    </x-modal>
</section>
