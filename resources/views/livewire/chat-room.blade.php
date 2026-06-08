<div class="flex flex-col flex-1 min-h-0 bg-[var(--bg)]">
    <div class="backdrop-blur-md bg-[var(--header-bg)]/80 border-b border-[#c6c6c8]/40 px-4 py-3 flex items-center gap-3 z-10 shrink-0" style="font-size: var(--font-size)">
        @if($forwardMode)
            <button wire:click="toggleForwardMode" class="text-[var(--primary)] text-[17px]">Cancel</button>
            <span class="text-[16px] font-semibold text-[var(--text-primary)]">{{ count($selectedMessages) }} selected</span>
            @if(count($selectedMessages) > 0)
                <button wire:click="openForwardModal" class="ml-auto text-[var(--primary)] font-semibold text-[15px]">Forward</button>
            @endif
        @else
            <a href="{{ route('chat.list') }}" class="text-[var(--primary)] text-[17px]">Back</a>
            <div class="w-9 h-9 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold text-[14px] shrink-0 overflow-hidden">
                @php $avPath = $otherUser?->activeAvatar?->path; @endphp
                <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ $otherUser ? strtoupper(substr($otherUser->name ?? '?', 0, 2)) : '?' }}'">
            </div>
            <div class="flex-1">
                <h1 class="text-[16px] font-semibold text-[var(--text-primary)]">{{ $otherUser['name'] ?? 'Chat' }}</h1>
                <p class="text-[12px] text-[var(--primary)] font-medium">Online</p>
            </div>
            <button wire:click="toggleForwardMode" class="text-[var(--primary)] text-[13px] font-medium">Select</button>
            <a href="{{ route('settings') }}" class="text-[var(--text-secondary)] hover:text-[var(--primary)] transition-colors" title="Themes & Customization">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
            </a>
        @endif
    </div>

    <div class="flex-1 min-h-0 overflow-y-auto px-3 py-2 space-y-1" x-data="{ shouldScroll: true }" x-ref="chatbox" x-init="$nextTick(() => $el.scrollTop = $el.scrollHeight); $watch('$wire.messages', () => { $nextTick(() => { if (shouldScroll) $el.scrollTop = $el.scrollHeight }) }); $el.addEventListener('scroll', () => { shouldScroll = $el.scrollTop + $el.clientHeight >= $el.scrollHeight - 50 })" style="font-size: var(--font-size)">
        @foreach($messages as $msg)
            @php $isMine = $msg['user_id'] === auth()->id(); @endphp
            <div class="flex flex-col {{ $isMine ? 'items-end' : 'items-start' }} relative group">
                @if($forwardMode)
                    <button wire:click="toggleSelectMessage({{ $msg['id'] }})" class="absolute {{ $isMine ? 'left-[-32px]' : 'right-[-32px]' }} top-3 z-10">
                        <div class="w-5 h-5 rounded border-2 {{ in_array($msg['id'], $selectedMessages) ? 'bg-[var(--primary)] border-[var(--primary)]' : 'border-[#c6c6c8] bg-white' }} flex items-center justify-center">
                            @if(in_array($msg['id'], $selectedMessages))
                                <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                            @endif
                        </div>
                    </button>
                @endif

                @if(!$forwardMode && $isMine)
                    <div class="relative">
                        <button wire:click="$set('showMenuId', {{ $showMenuId === $msg['id'] ? 'null' : $msg['id'] }})" class="opacity-0 group-hover:opacity-100 transition-opacity text-[var(--text-secondary)] p-1">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 16 16"><circle cx="8" cy="3" r="1.5"/><circle cx="8" cy="8" r="1.5"/><circle cx="8" cy="13" r="1.5"/></svg>
                        </button>
                        @if($showMenuId === $msg['id'])
                            <div class="absolute right-0 top-7 bg-[var(--bubble-other)] rounded-xl shadow-lg border border-[#c6c6c8]/30 py-1 z-20 min-w-[120px]">
                                <button wire:click="startEdit({{ $msg['id'] }})" wire:click="$set('showMenuId', null)" class="w-full text-left px-4 py-2 text-[15px] text-[var(--text-primary)] hover:bg-[var(--tab-bg)]">Edit</button>
                                <button wire:click="deleteMessage({{ $msg['id'] }})" wire:click="$set('showMenuId', null)" class="w-full text-left px-4 py-2 text-[15px] text-[#ff3b30] hover:bg-[var(--tab-bg)]">Delete</button>
                            </div>
                        @endif
                    </div>
                @endif

                @if($editMessageId === $msg['id'])
                    <div class="max-w-[85%] w-full">
                        <form wire:submit.prevent="saveEdit" class="bg-[var(--bubble-other)] rounded-[18px] p-2 shadow-sm border border-[#c6c6c8]/30">
                            <textarea wire:model="editContent" rows="2" class="w-full bg-transparent border-0 text-[15px] resize-none focus:ring-0 text-[var(--text-primary)]"></textarea>
                            <div class="flex justify-end gap-2 mt-1">
                                <button type="button" wire:click="cancelEdit" class="text-[var(--text-secondary)] text-[13px] font-medium px-3 py-1">Cancel</button>
                                <button type="submit" class="text-[var(--primary)] text-[13px] font-semibold px-3 py-1">Save</button>
                            </div>
                        </form>
                    </div>
                @else
                    <div class="max-w-[78%] {{ $isMine ? 'order-2' : '' }}">
                        @if($msg['reply_to_id'] && $msg['reply_to'])
                            <div class="{{ $isMine ? 'bg-[var(--primary)]/10 rounded-t-[var(--bubble-radius)]' : 'bg-[var(--tab-bg)] rounded-t-[var(--bubble-radius)]' }} px-3 py-1.5 -mb-1">
                                <p class="text-[12px] font-semibold {{ $isMine ? 'text-white/80' : 'text-[var(--text-secondary)]' }}">
                                    {{ $msg['reply_to']['user']['name'] ?? 'Unknown' }}
                                </p>
                                <p class="text-[12px] {{ $isMine ? 'text-white/70' : 'text-[var(--text-secondary)]' }} truncate">{{ $msg['reply_to']['message'] ?? '' }}</p>
                            </div>
                        @endif
                        <div class="{{ $isMine ? 'bg-[var(--bubble-mine)] text-white' : 'bg-[var(--bubble-other)] text-[var(--text-primary)] shadow-[0_1px_2px_rgba(0,0,0,0.06)]' }} px-3.5 py-2 text-[15px] leading-snug" style="border-radius: {{ $isMine ? 'var(--bubble-radius) var(--bubble-radius) var(--bubble-radius) 6px' : 'var(--bubble-radius) var(--bubble-radius) 6px var(--bubble-radius)' }}">
                            @if($msg['image'])
                                <img src="{{ asset('storage/' . $msg['image']) }}" class="max-w-full rounded-lg mb-1" alt="image">
                            @endif
                            @if($msg['message'])
                                <p style="font-size: var(--font-size)">{{ $msg['message'] }}</p>
                            @endif
                            <div class="flex items-center justify-end gap-1 mt-0.5">
                                <span class="text-[11px] {{ $isMine ? 'text-white/60' : 'text-[var(--text-secondary)]' }}">
                                    {{ \Carbon\Carbon::parse($msg['created_at'])->format('H:i') }}
                                </span>
                                @if($msg['edited_at'])
                                    <span class="text-[10px] {{ $isMine ? 'text-white/50' : 'text-[var(--text-secondary)]' }} italic">edited</span>
                                @endif
                                @if($isMine)
                                    <svg class="w-3.5 h-3.5 text-white/60" fill="currentColor" viewBox="0 0 16 11"><path d="M11.071.653a.457.457 0 00-.304-.102.493.493 0 00-.381.178l-6.19 7.636-2.011-2.095a.463.463 0 00-.336-.157.46.46 0 00-.34.149.526.526 0 00-.134.355c0 .136.049.258.145.362l2.394 2.495a.507.507 0 00.361.166c.148 0 .275-.054.381-.166L11.22 1.384a.506.506 0 00.142-.368.486.486 0 00-.124-.323.453.453 0 00-.167-.04z"/></svg>
                                @endif
                            </div>
                        </div>
                    </div>
                    @if(!$isMine && !$forwardMode)
                        <button wire:click="setReply({{ $msg['id'] }})" class="opacity-0 group-hover:opacity-100 transition-opacity text-[var(--text-secondary)] text-[11px] px-1 mt-0.5">Reply</button>
                    @endif
                @endif
            </div>
        @endforeach
    </div>

    @if($replyToMessage)
        <div class="bg-[var(--tab-bg)]/80 backdrop-blur-md px-4 py-2 flex items-center gap-2 border-t border-[#c6c6c8]/30 shrink-0">
            <div class="w-0.5 h-8 bg-[var(--primary)] rounded-full shrink-0"></div>
            <div class="flex-1 min-w-0">
                <p class="text-[13px] font-semibold text-[var(--primary)]">{{ $replyToMessage->user->name }}</p>
                <p class="text-[13px] text-[var(--text-primary)]/70 truncate">{{ $replyToMessage->message ?: 'Photo' }}</p>
            </div>
            <button wire:click="cancelReply" class="text-[var(--text-secondary)] p-1">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <div class="px-3 py-2 bg-[var(--header-bg)] border-t border-[#c6c6c8]/30 shrink-0">
        <form wire:submit.prevent="sendMessage" class="flex items-center gap-2">
            <button type="button" wire:click="toggleEmojiPicker" class="text-[var(--text-secondary)] p-1.5 hover:text-[var(--primary)] transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </button>
            <label class="text-[var(--text-secondary)] p-1.5 hover:text-[var(--primary)] transition-colors cursor-pointer">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <input type="file" wire:model.live="newImage" class="hidden" accept="image/*">
            </label>
            <input type="text" wire:model="newMessage" placeholder="Message" autocomplete="off"
                   class="flex-1 bg-[var(--tab-bg)] border-0 rounded-full px-4 py-2.5 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]" style="font-size: var(--font-size)">
            @if($newImage)
                <div class="relative">
                    <span class="text-[11px] text-[var(--primary)]">📷 1</span>
                    <button type="button" wire:click="removeImage" class="absolute -top-2 -right-2 text-[#ff3b30] text-[14px]">×</button>
                </div>
            @endif
            <button type="submit" class="bg-[var(--primary)] text-white w-9 h-9 rounded-full flex items-center justify-center hover:opacity-90 transition-colors shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </form>

        @if($showEmojiPicker)
            <div class="flex flex-wrap gap-1.5 p-2 mt-2 bg-[var(--tab-bg)] rounded-xl max-h-32 overflow-y-auto">
                @foreach(['😊','😂','❤️','🔥','👍','🎉','😢','😡','😍','🙏','💀','🤣','💯','✨','🥺','😅','🤔','🙄','👀','💪','🤗','😎','🥳','😴','🤩','😭','😤','🤯','😱','🤮','💩','👻'] as $emoji)
                    <button type="button" wire:click="addEmoji('{{ $emoji }}')" class="text-[24px] hover:scale-125 transition-transform">{{ $emoji }}</button>
                @endforeach
            </div>
        @endif
    </div>

    @if($showForwardModal)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="$set('showForwardModal', false)">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl p-4 max-h-[50vh] overflow-y-auto">
                <h3 class="text-[17px] font-semibold text-[var(--text-primary)] mb-3">Forward to...</h3>
                @foreach($userConversations as $conv)
                    @php $convOther = $conv->users->where('id', '!=', auth()->id())->first(); @endphp
                    <button wire:click="forwardToConversation({{ $conv->id }})" class="w-full flex items-center gap-3 py-2.5 hover:bg-[var(--tab-bg)] rounded-xl px-2 transition-colors">
                        <div class="w-10 h-10 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold shrink-0 overflow-hidden">
                            @php $avPath = $convOther?->activeAvatar?->path; @endphp
                            <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ $convOther ? strtoupper(substr($convOther->name, 0, 2)) : '?' }}'">
                        </div>
                        <span class="text-[15px] font-medium text-[var(--text-primary)]">{{ $convOther?->name ?? 'Unknown' }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif
</div>
