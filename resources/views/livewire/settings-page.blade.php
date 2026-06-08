<div class="flex flex-col flex-1 bg-[var(--bg)]">
    <div class="backdrop-blur-md bg-[var(--header-bg)]/80 sticky top-0 border-b border-[#c6c6c8]/40 z-10">
        <div class="flex items-center px-4 py-3">
            <a href="{{ route('profile.page') }}" class="text-[var(--primary)] text-[17px] mr-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <h1 class="text-[17px] font-semibold text-[var(--text-primary)]">Settings</h1>
        </div>
        <div class="flex border-b border-[#c6c6c8]/20">
            <button wire:click="switchSection('themes')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $activeSection === 'themes' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                Themes
                @if($activeSection === 'themes')<div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>@endif
            </button>
            <button wire:click="switchSection('folders')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $activeSection === 'folders' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                Chat Folders
                @if($activeSection === 'folders')<div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>@endif
            </button>
            <button wire:click="switchSection('stickers')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $activeSection === 'stickers' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                Stickers
                @if($activeSection === 'stickers')<div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>@endif
            </button>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto">
        @if($activeSection === 'themes')
            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">My Themes</p>
                </div>

                @if($user->themes->count() > 0)
                    @foreach($user->themes as $theme)
                        <div class="flex items-center justify-between px-4 py-3 border-b border-[#c6c6c8]/10">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg" style="background: {{ $theme->colors['primary'] ?? '#007aff' }}"></div>
                                <div>
                                    <p class="text-[15px] text-[var(--text-primary)] font-medium">{{ $theme->name }}</p>
                                    <p class="text-[12px] text-[var(--text-secondary)]">Font: {{ $theme->font_size }}px · Radius: {{ $theme->bubble_corner_radius }}px</p>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                @if(!$theme->is_active)
                                    <button wire:click="setActiveTheme({{ $theme->id }})" class="bg-[var(--primary)] text-white text-[12px] font-semibold px-3 py-1 rounded-full hover:opacity-90 transition-opacity">Apply</button>
                                @else
                                    <span class="bg-[var(--primary)]/10 text-[var(--primary)] text-[12px] font-semibold px-3 py-1 rounded-full">Active</span>
                                @endif
                                <button wire:click="deleteTheme({{ $theme->id }})" class="text-[#ff3b30] text-[12px] font-semibold px-3 py-1 rounded-full hover:bg-[#ff3b30]/10 transition-colors">Delete</button>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-[var(--text-secondary)] text-[14px] py-6">No themes yet. Create one below!</div>
                @endif
            </div>

            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm mb-4">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Create New Theme</p>
                </div>
                <form wire:submit.prevent="createTheme" class="p-4 space-y-4">
                    <input type="text" wire:model="themeName" placeholder="Theme name" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">

                    <div class="space-y-3">
                        <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">App Colors</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[12px] text-[var(--text-secondary)] mb-1">Primary Color</p>
                                <div class="flex items-center gap-2">
                                    <input type="color" wire:model="primaryColor" class="w-10 h-10 rounded-lg cursor-pointer border-0 p-0.5">
                                    <input type="text" wire:model="primaryColor" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-lg px-3 py-2 text-[13px] focus:ring-2 focus:ring-[var(--primary)] text-[var(--text-primary)]" maxlength="7">
                                </div>
                            </div>
                            <div>
                                <p class="text-[12px] text-[var(--text-secondary)] mb-1">Background</p>
                                <div class="flex items-center gap-2">
                                    <input type="color" wire:model="backgroundColor" class="w-10 h-10 rounded-lg cursor-pointer border-0 p-0.5">
                                    <input type="text" wire:model="backgroundColor" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-lg px-3 py-2 text-[13px] focus:ring-2 focus:ring-[var(--primary)] text-[var(--text-primary)]" maxlength="7">
                                </div>
                            </div>
                            <div>
                                <p class="text-[12px] text-[var(--text-secondary)] mb-1">My Bubble Color</p>
                                <div class="flex items-center gap-2">
                                    <input type="color" wire:model="bubbleMineColor" class="w-10 h-10 rounded-lg cursor-pointer border-0 p-0.5">
                                    <input type="text" wire:model="bubbleMineColor" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-lg px-3 py-2 text-[13px] focus:ring-2 focus:ring-[var(--primary)] text-[var(--text-primary)]" maxlength="7">
                                </div>
                            </div>
                            <div>
                                <p class="text-[12px] text-[var(--text-secondary)] mb-1">Their Bubble</p>
                                <div class="flex items-center gap-2">
                                    <input type="color" wire:model="bubbleOtherColor" class="w-10 h-10 rounded-lg cursor-pointer border-0 p-0.5">
                                    <input type="text" wire:model="bubbleOtherColor" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-lg px-3 py-2 text-[13px] focus:ring-2 focus:ring-[var(--primary)] text-[var(--text-primary)]" maxlength="7">
                                </div>
                            </div>
                            <div>
                                <p class="text-[12px] text-[var(--text-secondary)] mb-1">Header Background</p>
                                <div class="flex items-center gap-2">
                                    <input type="color" wire:model="headerBgColor" class="w-10 h-10 rounded-lg cursor-pointer border-0 p-0.5">
                                    <input type="text" wire:model="headerBgColor" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-lg px-3 py-2 text-[13px] focus:ring-2 focus:ring-[var(--primary)] text-[var(--text-primary)]" maxlength="7">
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-[12px] text-[var(--text-secondary)] mb-1">Font Size: {{ $fontSize }}px</p>
                            <input type="range" wire:model.live="fontSize" min="10" max="32" class="w-full accent-[var(--primary)]">
                        </div>
                        <div>
                            <p class="text-[12px] text-[var(--text-secondary)] mb-1">Bubble Radius: {{ $bubbleRadius }}px</p>
                            <input type="range" wire:model.live="bubbleRadius" min="0" max="30" class="w-full accent-[var(--primary)]">
                        </div>
                    </div>

                    <div class="flex gap-2">
                        <div class="flex-1 p-3 rounded-xl" style="background: {{ $backgroundColor }}; border: 1px solid #c6c6c8/30">
                            <p class="text-[11px] text-[var(--text-secondary)] mb-1">Preview</p>
                            <div class="flex flex-col gap-1.5">
                                <div class="self-end max-w-[70%] px-3 py-1.5 text-[12px] leading-tight rounded-lg" style="background: {{ $bubbleMineColor }}; color: white; border-radius: {{ $bubbleRadius }}px {{ $bubbleRadius }}px {{ $bubbleRadius }}px 6px">
                                    Hello!
                                </div>
                                <div class="self-start max-w-[70%] px-3 py-1.5 text-[12px] leading-tight rounded-lg" style="background: {{ $bubbleOtherColor }}; color: #1c1c1e; border-radius: {{ $bubbleRadius }}px {{ $bubbleRadius }}px 6px {{ $bubbleRadius }}px">
                                    Hi there!
                                </div>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[var(--primary)] text-white font-semibold text-[15px] py-3 rounded-xl hover:opacity-90 transition-opacity">Create Theme</button>
                </form>
            </div>
        @endif

        @if($activeSection === 'folders')
            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20 flex items-center justify-between">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Chat Folders</p>
                    <button wire:click="toggleFolderModal" class="text-[var(--primary)] text-[14px] font-semibold">+ New</button>
                </div>

                @if($user->chatFolders->count() > 0)
                    @foreach($user->chatFolders as $folder)
                        <div class="flex items-center justify-between px-4 py-3 border-b border-[#c6c6c8]/10">
                            <div>
                                <p class="text-[15px] text-[var(--text-primary)] font-medium">{{ $folder->name }}</p>
                                <p class="text-[12px] text-[var(--text-secondary)]">{{ $folder->conversations->count() }} conversations</p>
                            </div>
                            <button wire:click="deleteFolder({{ $folder->id }})" class="text-[#ff3b30] text-[12px] font-semibold px-3 py-1 rounded-full hover:bg-[#ff3b30]/10 transition-colors">Delete</button>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-[var(--text-secondary)] text-[14px] py-6">No folders yet</div>
                @endif
            </div>

            @if($showFolderModal)
                <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="$set('showFolderModal', false)">
                    <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl p-4">
                        <h3 class="text-[17px] font-semibold text-[var(--text-primary)] mb-3">New Folder</h3>
                        <form wire:submit.prevent="createFolder">
                            <input type="text" wire:model="folderName" placeholder="Folder name" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)] mb-3">
                            <div class="flex gap-2">
                                <button type="button" wire:click="$set('showFolderModal', false)" class="flex-1 py-3 rounded-xl bg-[var(--tab-bg)] text-[var(--text-primary)] font-semibold text-[15px]">Cancel</button>
                                <button type="submit" class="flex-1 py-3 rounded-xl bg-[var(--primary)] text-white font-semibold text-[15px]">Create</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif
        @endif

        @if($activeSection === 'stickers')
            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">My Sticker Packs</p>
                </div>

                @if($user->stickerPacks->count() > 0)
                    @foreach($user->stickerPacks as $pack)
                        <div class="px-4 py-3 border-b border-[#c6c6c8]/10">
                            <p class="text-[15px] text-[var(--text-primary)] font-medium">{{ $pack->title ?? $pack->name }}</p>
                            <div class="flex gap-1 mt-1 overflow-x-auto">
                                @foreach($pack->stickers->take(8) as $sticker)
                                    <div class="w-10 h-10 bg-[var(--tab-bg)] rounded-lg flex items-center justify-center text-[20px] shrink-0">{{ $sticker->emoji ?? '🎨' }}</div>
                                @endforeach
                                @if($pack->stickers->count() > 8)
                                    <div class="w-10 h-10 bg-[var(--tab-bg)] rounded-lg flex items-center justify-center text-[12px] text-[var(--text-secondary)] shrink-0">+{{ $pack->stickers->count() - 8 }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center text-[var(--text-secondary)] text-[14px] py-6">No sticker packs installed</div>
                @endif
            </div>
        @endif
    </div>
</div>
