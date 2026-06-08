<div class="flex flex-col flex-1 bg-[var(--bg)]" wire:poll.10s="$refresh">
    <div class="backdrop-blur-md bg-[var(--header-bg)]/80 sticky top-0 border-b border-[#c6c6c8]/40 px-4 py-3 z-10">
        <h1 class="text-[17px] font-semibold text-center tracking-tight text-[var(--text-primary)]">Chats</h1>
    </div>

    <div class="px-3 pt-2 pb-1 bg-[var(--header-bg)] flex gap-2">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search users..."
               class="flex-1 bg-[var(--tab-bg)] border-0 rounded-lg px-3 py-2 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">
        <button wire:click="$set('showGroupModal', true)" class="bg-[var(--tab-bg)] px-3 rounded-lg text-[var(--primary)] font-semibold text-[14px] hover:opacity-80 transition-opacity">+ New Group</button>
    </div>

    <div class="flex-1 overflow-y-auto">
        @if($search)
            <div class="bg-[var(--bubble-other)] mx-2 mt-2 rounded-2xl shadow-sm">
                <div class="px-3 pt-2 pb-1">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide px-2 py-1">Users</p>
                </div>
                @forelse($searchResults as $user)
                    <button wire:click="startConversation({{ $user->id }})" class="w-full flex items-center gap-3 px-4 py-2.5 hover:bg-[var(--tab-bg)]/50 transition-colors text-left">
                        <div class="w-11 h-11 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold text-[17px] shrink-0 overflow-hidden">
                            @php $avPath = $user->activeAvatar?->path; @endphp
                            <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($user->name, 0, 2)) }}'">
                        </div>
                        <div>
                            <p class="font-semibold text-[16px] text-[var(--text-primary)]">{{ $user->name }}</p>
                            <p class="text-[13px] text-[var(--text-secondary)]">@<span class="text-[var(--primary)]">{{ $user->username ?? 'no-username' }}</span></p>
                        </div>
                    </button>
                @empty
                    <div class="text-center text-[var(--text-secondary)] text-[15px] py-8">No users found</div>
                @endforelse
            </div>
            <div class="h-2"></div>
        @endif

        <div class="bg-[var(--bubble-other)] mx-2 mt-2 rounded-2xl shadow-sm">
            <div class="px-3 pt-2 pb-1">
                <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide px-2 py-1">Conversations</p>
            </div>

            @foreach($conversations as $conv)
                @php
                    $isSaved = $conv->type === 'saved';
                    $isGroup = $conv->type === 'group';
                    $other = $conv->users->where('id', '!=', auth()->id())->first();
                    $name = $isSaved ? 'Saved Messages' : ($isGroup ? $conv->name : ($other?->name ?? 'Unknown'));
                    $avatarBg = $isSaved ? '#ff9500' : ($isGroup ? '#5856d6' : 'var(--primary)');
                    $avatarText = $isSaved ? '📁' : ($isGroup ? strtoupper(substr($conv->name, 0, 2)) : ($other ? strtoupper(substr($other->name, 0, 2)) : '?'));
                @endphp
                <a href="{{ route('chat.room', $conv->id) }}" class="flex items-center gap-3 px-4 py-2.5 hover:bg-[var(--tab-bg)]/50 transition-colors">
                    <div class="w-11 h-11 rounded-full flex items-center justify-center text-white font-semibold text-[17px] shrink-0 overflow-hidden" style="background: {{ $isSaved ? '#ff9500' : ($isGroup ? '#5856d6' : '') }}; {{ !$isSaved && !$isGroup ? 'background: var(--primary)' : '' }}">
                        @php $avPath = $other?->activeAvatar?->path; @endphp
                        @if($isSaved)
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                        @else
                            <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ $avatarText }}'">
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-center">
                            <p class="font-semibold text-[16px] text-[var(--text-primary)]">{{ $name }}</p>
                            @if($conv->lastMessage)
                                <span class="text-[13px] text-[var(--text-secondary)] shrink-0">{{ \Carbon\Carbon::parse($conv->lastMessage->created_at)->format('H:i') }}</span>
                            @endif
                        </div>
                        <div class="flex justify-between items-center">
                            <p class="text-[14px] text-[var(--text-secondary)] truncate">
                                @if($conv->lastMessage)
                                    {{ $conv->lastMessage->username }}: {{ $conv->lastMessage->message ?: '📷 Photo' }}
                                @else
                                    No messages yet
                                @endif
                            </p>
                            @if($other && $other->last_seen_at)
                                <span class="text-[11px] text-[var(--text-secondary)] shrink-0 ml-2">
                                    {{ $other->last_seen_at->diffForHumans() }}
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>

    @if($showGroupModal)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="$set('showGroupModal', false)">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl p-4 max-h-[70vh] overflow-y-auto">
                <h3 class="text-[17px] font-semibold text-[var(--text-primary)] mb-3">New Group</h3>
                <form wire:submit.prevent="createGroup" class="space-y-3">
                    <input type="text" wire:model="groupName" placeholder="Group name" autocomplete="off"
                           class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Add members ({{ count($selectedMembers) }})</p>
                    <div class="max-h-40 overflow-y-auto space-y-1">
                        @foreach($allUsers as $user)
                            <button type="button" wire:click="toggleMember({{ $user->id }})" class="w-full flex items-center gap-3 py-2 px-2 rounded-xl hover:bg-[var(--tab-bg)] transition-colors">
                                <div class="w-5 h-5 rounded border-2 {{ in_array($user->id, $selectedMembers) ? 'bg-[var(--primary)] border-[var(--primary)]' : 'border-[#c6c6c8]' }} flex items-center justify-center shrink-0">
                                    @if(in_array($user->id, $selectedMembers))
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    @endif
                                </div>
                                <div class="w-9 h-9 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold text-[14px] shrink-0 overflow-hidden">
                                    @php $avPath = $user->activeAvatar?->path; @endphp
                                    <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($user->name, 0, 2)) }}'">
                                </div>
                                <span class="text-[15px] text-[var(--text-primary)]">{{ $user->name }}</span>
                            </button>
                        @endforeach
                    </div>
                    <button type="submit" class="w-full bg-[var(--primary)] text-white font-semibold text-[16px] py-3 rounded-xl hover:opacity-90 transition-colors">Create Group</button>
                </form>
            </div>
        </div>
    @endif
</div>
