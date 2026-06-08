<x-app-layout>
    <div class="h-full overflow-y-auto bg-[#f2f2f7]">
        <div class="backdrop-blur-md bg-white/80 sticky top-0 border-b border-[#c6c6c8]/40 px-4 py-3 z-10">
            <h1 class="text-[17px] font-semibold text-center tracking-tight text-[#1c1c1e]">Profile</h1>
        </div>

        <div class="p-4 space-y-4">
            <div class="flex flex-col items-center py-6">
                <div class="w-20 h-20 rounded-full bg-[#007aff] flex items-center justify-center text-white text-[28px] font-semibold mb-3">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <h2 class="text-[20px] font-semibold text-[#1c1c1e]">{{ auth()->user()->name }}</h2>
                <p class="text-[14px] text-[#8e8e93]">{{ auth()->user()->email }}</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm divide-y divide-[#c6c6c8]/30 overflow-hidden">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="bg-white rounded-2xl shadow-sm divide-y divide-[#c6c6c8]/30 overflow-hidden">
                @include('profile.partials.update-password-form')
            </div>

            <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                @include('profile.partials.delete-user-form')
            </div>

            <form method="POST" action="{{ route('logout') }}" class="pt-2">
                @csrf
                <button type="submit" class="w-full bg-white rounded-2xl shadow-sm py-3.5 text-[#ff3b30] text-[16px] font-semibold hover:bg-[#f2f2f7] transition-colors">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
