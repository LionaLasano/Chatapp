<div class="flex flex-col flex-1 bg-[var(--bg)]">
    @if($view === 'index')
        <div class="backdrop-blur-md bg-[var(--header-bg)]/80 sticky top-0 border-b border-[#c6c6c8]/40 z-10">
            <div class="flex items-center justify-between px-4 py-3">
                <h1 class="text-[17px] font-semibold text-[var(--text-primary)]">Channels</h1>
                <button wire:click="toggleCreateModal" class="bg-[var(--primary)] text-white w-8 h-8 rounded-full flex items-center justify-center hover:opacity-90 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto">
            @if($myChannels->count() > 0)
                <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                    <div class="px-4 py-2">
                        <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">My Channels</p>
                    </div>
                    @foreach($myChannels as $channel)
                        <button wire:click="selectChannel({{ $channel->id }})" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-[var(--tab-bg)]/50 transition-colors">
                            <div class="w-11 h-11 rounded-full bg-[#ff9500] flex items-center justify-center text-white font-semibold text-[17px] shrink-0 overflow-hidden">
                                @if($channel->avatar_path)
                                    <img src="{{ asset('storage/' . $channel->avatar_path) }}?t={{ time() }}" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($channel->name, 0, 2)) }}'">
                                @else
                                    {{ strtoupper(substr($channel->name, 0, 2)) }}
                                @endif
                            </div>
                            <div class="flex-1 text-left">
                                <p class="font-semibold text-[16px] text-[var(--text-primary)]">{{ $channel->name }}</p>
                                <p class="text-[13px] text-[var(--text-secondary)]">{{ $channel->subscribers_count ?? $channel->subscribers()->count() }} subscribers</p>
                            </div>
                            <svg class="w-4 h-4 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    @endforeach
                </div>
            @endif

            @if($subscribedChannels->count() > 0)
                <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                    <div class="px-4 py-2">
                        <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Subscribed</p>
                    </div>
                    @foreach($subscribedChannels as $channel)
                        <button wire:click="selectChannel({{ $channel->id }})" class="w-full flex items-center gap-3 px-4 py-3 hover:bg-[var(--tab-bg)]/50 transition-colors">
                            <div class="w-11 h-11 rounded-full bg-[#5856d6] flex items-center justify-center text-white font-semibold text-[17px] shrink-0 overflow-hidden">
                                @if($channel->avatar_path)
                                    <img src="{{ asset('storage/' . $channel->avatar_path) }}?t={{ time() }}" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($channel->name, 0, 2)) }}'">
                                @else
                                    {{ strtoupper(substr($channel->name, 0, 2)) }}
                                @endif
                            </div>
                            <div class="flex-1 text-left">
                                <p class="font-semibold text-[16px] text-[var(--text-primary)]">{{ $channel->name }}</p>
                                <p class="text-[13px] text-[var(--text-secondary)]">{{ $channel->subscribers_count }} subscribers</p>
                            </div>
                            <svg class="w-4 h-4 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    @endforeach
                </div>
            @endif

            @if($discoverChannels->count() > 0)
                <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm mb-4">
                    <div class="px-4 py-2">
                        <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Discover</p>
                    </div>
                    @foreach($discoverChannels as $channel)
                        <div class="flex items-center gap-3 px-4 py-3">
                            <div class="w-11 h-11 rounded-full bg-[#34c759] flex items-center justify-center text-white font-semibold text-[17px] shrink-0 overflow-hidden">
                                @if($channel->avatar_path)
                                    <img src="{{ asset('storage/' . $channel->avatar_path) }}?t={{ time() }}" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($channel->name, 0, 2)) }}'">
                                @else
                                    {{ strtoupper(substr($channel->name, 0, 2)) }}
                                @endif
                            </div>
                            <div class="flex-1 text-left">
                                <p class="font-semibold text-[16px] text-[var(--text-primary)]">{{ $channel->name }}</p>
                                <p class="text-[13px] text-[var(--text-secondary)]">{{ $channel->subscribers_count }} subscribers</p>
                            </div>
                            <button wire:click="subscribe({{ $channel->id }})" class="bg-[var(--primary)] text-white text-[13px] font-semibold px-4 py-1.5 rounded-full hover:opacity-90 transition-colors">+ Follow</button>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="h-4"></div>
        </div>
    @else
        <div class="backdrop-blur-md bg-[var(--header-bg)]/80 border-b border-[#c6c6c8]/40 z-10 shrink-0">
            <div class="flex items-center gap-3 px-4 py-3">
                <button wire:click="backToList" class="text-[var(--primary)] text-[17px]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <div class="w-9 h-9 rounded-full bg-[#ff9500] flex items-center justify-center text-white font-semibold text-[14px] shrink-0 overflow-hidden">
                    @if($channel->avatar_path)
                        <img src="{{ asset('storage/' . $channel->avatar_path) }}?t={{ time() }}" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($channel->name, 0, 2)) }}'">
                    @else
                        {{ strtoupper(substr($channel->name, 0, 2)) }}
                    @endif
                </div>
                <div class="flex-1 min-w-0">
                    <h1 class="text-[16px] font-semibold text-[var(--text-primary)] truncate">{{ $channel->name }}</h1>
                    <p class="text-[12px] text-[var(--text-secondary)]">{{ $channel->subscribers()->count() }} subscribers</p>
                </div>
                @if(!$isOwner)
                    @if(!$isSubscribed)
                        <button wire:click="subscribe({{ $channel->id }})" class="bg-[var(--primary)] text-white text-[12px] font-semibold px-3 py-1.5 rounded-full hover:opacity-90 transition-colors">Follow</button>
                    @else
                        <button wire:click="unsubscribe({{ $channel->id }})" class="bg-[var(--tab-bg)] text-[#ff3b30] text-[12px] font-semibold px-3 py-1.5 rounded-full hover:opacity-80 transition-colors">Unfollow</button>
                    @endif
                @endif
            </div>
        </div>

        @if($channel->description)
            <div class="bg-[var(--bubble-other)] px-4 py-2 border-b border-[#c6c6c8]/20 text-[13px] text-[var(--text-secondary)] shrink-0">
                {{ $channel->description }}
            </div>
        @endif

        <div class="flex-1 min-h-0 overflow-y-auto px-3 py-2 space-y-2" wire:poll.5s="$refresh">
            @forelse($channel->posts->sortBy('created_at') as $post)
                @if($editPostId === $post->id)
                    <div class="bg-[var(--bubble-other)] rounded-[18px] p-2 shadow-sm border border-[#c6c6c8]/30">
                        <form wire:submit.prevent="saveEditedPost">
                            <textarea wire:model="editPostContent" rows="2" class="w-full bg-transparent border-0 text-[15px] resize-none focus:ring-0 text-[var(--text-primary)]"></textarea>
                            <div class="flex justify-end gap-2 mt-1">
                                <button type="button" wire:click="cancelEditPost" class="text-[var(--text-secondary)] text-[13px] font-medium px-3 py-1">Cancel</button>
                                <button type="submit" class="text-[var(--primary)] text-[13px] font-semibold px-3 py-1">Save</button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="flex {{ $isOwner ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[85%] {{ $isOwner ? 'bg-[var(--bubble-mine)] text-white' : 'bg-[var(--bubble-other)] text-[var(--text-primary)] shadow-[0_1px_2px_rgba(0,0,0,0.06)]' }} px-3.5 py-2 leading-snug" style="font-size: var(--font-size); border-radius: var(--bubble-radius)">
                            @if(!$isOwner)
                                <p class="text-[12px] font-semibold text-[var(--primary)] mb-0.5">{{ $channel->name }}</p>
                            @endif
                            <p style="font-size: var(--font-size)">{{ $post->content }}</p>
                            <div class="flex items-center justify-end gap-1 mt-0.5">
                                <span class="text-[11px] {{ $isOwner ? 'text-white/60' : 'text-[var(--text-secondary)]' }}">
                                    {{ $post->created_at->format('H:i') }}
                                </span>
                                @if($isOwner)
                                    <button wire:click="startEditPost({{ $post->id }})" class="text-[11px] {{ $isOwner ? 'text-white/50' : 'text-[var(--text-secondary)]' }} hover:opacity-80 ml-2">Edit</button>
                                    <button wire:click="deletePost({{ $post->id }})" class="text-[11px] text-[#ff3b30] hover:opacity-80">Delete</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="flex flex-col items-center justify-center h-40 text-[var(--text-secondary)] text-[14px]">
                    <p>No messages yet</p>
                </div>
            @endforelse
        </div>

        @if($isOwner)
            <div class="px-3 py-2 bg-[var(--header-bg)] border-t border-[#c6c6c8]/30 shrink-0">
                <form wire:submit.prevent="sendPost" class="flex items-center gap-2">
                    <input type="text" wire:model="newPostContent" placeholder="Send a message to subscribers..." autocomplete="off"
                           class="flex-1 bg-[var(--tab-bg)] border-0 rounded-full px-4 py-2.5 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">
                    <button type="submit" class="bg-[var(--primary)] text-white w-9 h-9 rounded-full flex items-center justify-center hover:opacity-90 transition-colors shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </button>
                </form>
            </div>
        @endif
    @endif

    @if($showCreateModal)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="$set('showCreateModal', false)">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl p-4">
                <h3 class="text-[17px] font-semibold text-[var(--text-primary)] mb-3">Create Channel</h3>
                <form wire:submit.prevent="createChannel" class="space-y-3">
                    <div class="flex items-center gap-3">
                        <label class="w-16 h-16 rounded-full bg-[var(--tab-bg)] flex items-center justify-center cursor-pointer hover:opacity-80 transition-opacity shrink-0 overflow-hidden border-2 border-dashed border-[var(--text-secondary)]/30">
                            @if($channelAvatar)
                                <img src="{{ $channelAvatar->temporaryUrl() }}" class="w-full h-full object-cover rounded-full">
                            @else
                                <svg class="w-6 h-6 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            @endif
                            <input type="file" wire:model.live="channelAvatar" class="hidden" accept="image/*">
                        </label>
                        <input type="text" wire:model="name" placeholder="Channel name" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">
                    </div>
                    @error('name') <p class="text-[#ff3b30] text-[13px]"> {{ $message }} </p> @enderror
                    @error('channelAvatar') <p class="text-[#ff3b30] text-[13px]"> {{ $message }} </p> @enderror
                    <input type="text" wire:model="username" placeholder="Username (optional)" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">
                    <textarea wire:model="description" placeholder="Description" rows="3" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]"></textarea>
                    <label class="flex items-center gap-2">
                        <input type="checkbox" wire:model="isPrivate" class="rounded border-[#c6c6c8] text-[var(--primary)] focus:ring-[var(--primary)]">
                        <span class="text-[14px] text-[var(--text-primary)]">Private channel</span>
                    </label>
                    <div class="flex gap-2">
                        <button type="button" wire:click="$set('showCreateModal', false)" class="flex-1 py-3 rounded-xl bg-[var(--tab-bg)] text-[var(--text-primary)] font-semibold text-[15px]">Cancel</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-[var(--primary)] text-white font-semibold text-[15px]">Create</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
