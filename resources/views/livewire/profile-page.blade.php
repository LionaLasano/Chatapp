<div class="flex flex-col flex-1 bg-[var(--bg)]">
    <div class="backdrop-blur-md bg-[var(--header-bg)]/80 sticky top-0 border-b border-[#c6c6c8]/40 z-10">
        <div class="flex items-center justify-center px-4 py-3">
            <h1 class="text-[17px] font-semibold text-[var(--text-primary)]">Profile</h1>
        </div>
        <div class="flex border-b border-[#c6c6c8]/20">
            <button wire:click="switchTab('about')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $activeTab === 'about' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                About
                @if($activeTab === 'about')<div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>@endif
            </button>
            <button wire:click="switchTab('privacy')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $activeTab === 'privacy' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                Privacy
                @if($activeTab === 'privacy')<div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>@endif
            </button>
            <button wire:click="switchTab('settings')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $activeTab === 'settings' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                Settings
                @if($activeTab === 'settings')<div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>@endif
            </button>
            <button wire:click="switchTab('friends')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $activeTab === 'friends' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                Friends
                @if($activeTab === 'friends')<div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>@endif
            </button>
        </div>
    </div>

    <div class="flex-1 overflow-y-auto">
        @if($activeTab === 'about')
            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-6 flex flex-col items-center">
                    <div class="relative cursor-pointer" wire:click="togglePhoneModal">
                        <div class="w-28 h-28 rounded-full bg-[var(--primary)] flex items-center justify-center text-white text-[32px] font-semibold overflow-hidden ring-4 ring-[var(--primary)]/20" id="profile-avatar">
                            @php $activeAvatar = $user->avatars->firstWhere('is_active', true); @endphp
                            @if($activeAvatar)
                                <img src="{{ asset('storage/' . $activeAvatar->path) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.parentElement.innerHTML='{{ strtoupper(substr($user->name, 0, 2)) }}'">
                            @else
                                {{ strtoupper(substr($user->name, 0, 2)) }}
                            @endif
                        </div>
                        @if($user->status_emoji)
                            <div class="absolute -bottom-1 -right-1 w-9 h-9 bg-[var(--bubble-other)] rounded-full flex items-center justify-center text-[22px] shadow-sm border-2 border-[var(--bubble-other)]">
                                {{ $user->status_emoji }}
                            </div>
                        @endif
                    </div>
                    <h2 class="text-[22px] font-bold text-[var(--text-primary)] mt-3">{{ $user->name }}</h2>
                    <p class="text-[14px] text-[var(--text-secondary)]">@<span class="text-[var(--primary)]">{{ $user->username ?? 'no-username' }}</span></p>

                    @if($user->phone)
                        <p class="text-[14px] text-[var(--text-secondary)] mt-1">📞 {{ $user->phone }}</p>
                    @endif

                    <div class="flex gap-3 mt-4">
                        <button wire:click="toggleBioModal" class="bg-[var(--primary)] text-white text-[14px] font-semibold px-5 py-2 rounded-full hover:opacity-90 transition-opacity">
                            {{ $user->bio ? 'Edit Bio' : 'Add Bio' }}
                        </button>
                        <button wire:click="toggleStatusModal" class="bg-[var(--tab-bg)] text-[var(--text-primary)] text-[14px] font-semibold px-5 py-2 rounded-full hover:opacity-80 transition-opacity">
                            {{ $user->status_emoji ? 'Change Status' : 'Set Status' }}
                        </button>
                    </div>

                    @if($user->bio)
                        <div class="mt-4 px-4 py-3 bg-[var(--tab-bg)] rounded-xl w-full">
                            <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide mb-1">Bio</p>
                            <p class="text-[15px] text-[var(--text-primary)] break-words">{{ $user->bio }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Profile Photos</p>
                </div>
                <div class="px-4 py-3">
                    <div class="flex gap-3 overflow-x-auto pb-2">
                        <label class="w-20 h-20 rounded-full bg-[var(--tab-bg)] flex items-center justify-center cursor-pointer hover:opacity-80 transition-opacity shrink-0 border-2 border-dashed border-[var(--text-secondary)]/30">
                            <svg class="w-7 h-7 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            <input type="file" wire:model.live="newAvatar" class="hidden" accept="image/*">
                        </label>
                        @forelse($user->avatars as $avatar)
                            <div class="relative shrink-0" wire:click="viewAvatar({{ $avatar->id }})">
                                <div class="w-20 h-20 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold text-[20px] overflow-hidden {{ $avatar->is_active ? 'ring-3 ring-[var(--primary)] ring-offset-2' : 'opacity-70' }} cursor-pointer hover:opacity-90 transition-opacity">
                                    <img src="{{ asset('storage/' . $avatar->path) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.outerHTML='<span class=&quot;text-white text-[20px] font-semibold&quot;>' + '{{ strtoupper(substr($user->name, 0, 1)) }}' + '</span>'">
                                </div>
                                @if($avatar->is_active)
                                    <div class="absolute -top-1 -right-1 w-5 h-5 bg-[var(--primary)] rounded-full flex items-center justify-center">
                                        <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="text-center text-[var(--text-secondary)] text-[13px] py-4 w-full">Tap + to add a profile photo</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm mb-4">
                <div class="px-4 py-3 flex items-center justify-between">
                    <div>
                        <p class="text-[15px] text-[var(--text-primary)] font-medium">Forwarded Link Restriction</p>
                        <p class="text-[12px] text-[var(--text-secondary)]">Hide profile link when forwarded</p>
                    </div>
                    <button wire:click="toggleForwardRestriction" class="w-12 h-7 rounded-full {{ $forwardLinkRestriction ? 'bg-[var(--primary)]' : 'bg-[#c6c6c8]' }} relative transition-colors">
                        <div class="w-6 h-6 bg-white rounded-full shadow-sm absolute top-0.5 {{ $forwardLinkRestriction ? 'right-0.5' : 'left-0.5' }} transition-all"></div>
                    </button>
                </div>
                <div class="px-4 py-3 border-t border-[#c6c6c8]/20 flex items-center justify-between">
                    <div>
                        <p class="text-[15px] text-[var(--text-primary)] font-medium">Phone Number</p>
                        <p class="text-[12px] text-[var(--text-secondary)]">{{ $user->phone ?: 'Not set' }}</p>
                    </div>
                    <button wire:click="togglePhoneModal" class="text-[var(--primary)] text-[14px] font-semibold">Edit</button>
                </div>
                <div class="px-4 py-3 border-t border-[#c6c6c8]/20 flex items-center justify-between">
                    <div>
                        <p class="text-[15px] text-[var(--text-primary)] font-medium">Last Seen</p>
                        <p class="text-[12px] text-[var(--text-secondary)]">{{ $user->last_seen_at ? $user->last_seen_at->diffForHumans() : 'Recently' }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($activeTab === 'privacy')
            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Privacy Controls</p>
                </div>
                @php
                    $privacyItems = [
                        'profile_photo' => 'Profile Photo',
                        'phone' => 'Phone Number',
                        'online_status' => 'Online Status',
                        'last_seen' => 'Last Seen',
                        'forwarded_messages' => 'Forwarded Messages',
                        'bio' => 'Bio',
                    ];
                @endphp
                @foreach($privacyItems as $key => $label)
                    <div class="px-4 py-3 border-b border-[#c6c6c8]/10">
                        <p class="text-[15px] text-[var(--text-primary)] font-medium mb-2">{{ $label }}</p>
                        <div class="flex gap-2">
                            @foreach(['everyone' => 'Everyone', 'contacts' => 'Contacts', 'nobody' => 'Nobody'] as $val => $display)
                                <button wire:click="updatePrivacySetting('{{ $key }}', '{{ $val }}')" class="flex-1 py-2 rounded-lg text-[13px] font-medium transition-colors {{ ($privacySettings[$key] ?? 'everyone') === $val ? 'bg-[var(--primary)] text-white' : 'bg-[var(--tab-bg)] text-[var(--text-primary)] hover:opacity-80' }}">
                                    {{ $display }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @if($activeTab === 'settings')
            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Account</p>
                </div>
                <a href="{{ route('profile.edit') }}" class="flex items-center justify-between px-4 py-3 hover:bg-[var(--tab-bg)]/50 transition-colors">
                    <span class="text-[15px] text-[var(--text-primary)]">Edit Name & Email</span>
                    <svg class="w-4 h-4 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <button wire:click="togglePhoneModal" class="w-full flex items-center justify-between px-4 py-3 hover:bg-[var(--tab-bg)]/50 transition-colors text-left">
                    <span class="text-[15px] text-[var(--text-primary)]">Change Phone Number</span>
                    <svg class="w-4 h-4 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <button wire:click="toggleStatusModal" class="w-full flex items-center justify-between px-4 py-3 hover:bg-[var(--tab-bg)]/50 transition-colors text-left">
                    <span class="text-[15px] text-[var(--text-primary)]">Set Emoji Status</span>
                    <svg class="w-4 h-4 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
                <a href="{{ route('settings') }}" class="flex items-center justify-between px-4 py-3 hover:bg-[var(--tab-bg)]/50 transition-colors">
                    <span class="text-[15px] text-[var(--text-primary)]">Themes & App Customization</span>
                    <svg class="w-4 h-4 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
                <div class="border-t border-[#c6c6c8]/20">
                    <form method="POST" action="{{ route('logout') }}" class="px-4 py-3">
                        @csrf
                        <button type="submit" class="text-[15px] text-[#ff3b30] font-medium">Log Out</button>
                    </form>
                </div>
            </div>
        @endif

        @if($activeTab === 'friends')
            @php
                $friends = $user->friends;
                $pendingReceived = $user->pendingReceivedRequests;
                $pendingSent = $user->pendingSentRequests;
            @endphp
            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Friend Requests</p>
                </div>
                @forelse($pendingReceived as $req)
                    <div class="flex items-center justify-between px-4 py-3 border-b border-[#c6c6c8]/10">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[var(--primary)] flex items-center justify-center text-white text-[13px] font-semibold shrink-0 overflow-hidden">
                                @php $avPath = $req->sender->activeAvatar?->path; @endphp
                                <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($req->sender->name, 0, 2)) }}'">
                            </div>
                            <p class="text-[15px] text-[var(--text-primary)] font-medium">{{ $req->sender->name }}</p>
                        </div>
                        <div class="flex gap-2">
                            <button wire:click="acceptFriendRequest({{ $req->id }})" class="bg-[var(--primary)] text-white text-[12px] font-semibold px-3 py-1.5 rounded-full">Accept</button>
                            <button wire:click="rejectFriendRequest({{ $req->id }})" class="bg-[var(--tab-bg)] text-[var(--text-primary)] text-[12px] font-semibold px-3 py-1.5 rounded-full">Decline</button>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-[var(--text-secondary)] text-[14px] py-4">No pending requests</div>
                @endforelse
            </div>

            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Sent Requests</p>
                </div>
                @forelse($pendingSent as $req)
                    <div class="flex items-center justify-between px-4 py-3 border-b border-[#c6c6c8]/10">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[var(--primary)] flex items-center justify-center text-white text-[13px] font-semibold shrink-0 overflow-hidden">
                                @php $avPath = $req->receiver->activeAvatar?->path; @endphp
                                <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($req->receiver->name, 0, 2)) }}'">
                            </div>
                            <p class="text-[15px] text-[var(--text-primary)] font-medium">{{ $req->receiver->name }}</p>
                        </div>
                        <span class="text-[12px] text-[var(--text-secondary)]">Pending</span>
                    </div>
                @empty
                    <div class="text-center text-[var(--text-secondary)] text-[14px] py-4">No sent requests</div>
                @endforelse
            </div>

            <div class="bg-[var(--bubble-other)] mt-2 mx-2 rounded-2xl shadow-sm mb-4">
                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">My Friends ({{ $friends->count() }})</p>
                </div>
                @forelse($friends as $friend)
                    <div class="flex items-center justify-between px-4 py-3 border-b border-[#c6c6c8]/10">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[var(--primary)] flex items-center justify-center text-white text-[13px] font-semibold shrink-0 overflow-hidden">
                                @php $avPath = $friend->activeAvatar?->path; @endphp
                                @if($avPath)
                                    <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($friend->name, 0, 2)) }}'">
                                @else
                                    {{ strtoupper(substr($friend->name, 0, 2)) }}
                                @endif
                            </div>
                            <div>
                                <p class="text-[15px] text-[var(--text-primary)] font-medium">{{ $friend->name }}</p>
                                @if($friend->username)
                                    <p class="text-[12px] text-[var(--text-secondary)]">@<span class="text-[var(--primary)]">{{ $friend->username }}</span></p>
                                @endif
                            </div>
                        </div>
                        <button wire:click="removeFriend({{ $friend->id }})" class="text-[#ff3b30] text-[12px] font-semibold px-3 py-1.5 rounded-full hover:bg-[#ff3b30]/10 transition-colors">Remove</button>
                    </div>
                @empty
                    <div class="text-center text-[var(--text-secondary)] text-[14px] py-4">No friends yet</div>
                @endforelse
            </div>
        @endif
    </div>

    @if($showBioModal)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="$set('showBioModal', false)">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl p-4">
                <h3 class="text-[17px] font-semibold text-[var(--text-primary)] mb-1">Edit Bio</h3>
                <p class="text-[12px] text-[var(--text-secondary)] mb-3">Max 120 words · <span class="{{ $bioWordCount > 120 ? 'text-[#ff3b30] font-semibold' : '' }}">{{ $bioWordCount }}</span>/120 words</p>
                <form wire:submit.prevent="updateBio">
                    <textarea wire:model.live="bio" rows="4" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)] resize-none" placeholder="Tell us about yourself..."></textarea>
                    <div class="flex gap-2 mt-3">
                        <button type="button" wire:click="$set('showBioModal', false)" class="flex-1 py-3 rounded-xl bg-[var(--tab-bg)] text-[var(--text-primary)] font-semibold text-[15px]">Cancel</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-[var(--primary)] text-white font-semibold text-[15px]">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($showPhoneModal)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="$set('showPhoneModal', false)">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl p-4">
                <h3 class="text-[17px] font-semibold text-[var(--text-primary)] mb-3">{{ $user->phone ? 'Change' : 'Add' }} Phone Number</h3>
                <form wire:submit.prevent="updatePhone">
                    <input type="text" wire:model="newPhone" placeholder="+1 234 567 890" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)] mb-3" maxlength="20">
                    <div class="flex gap-2">
                        <button type="button" wire:click="$set('showPhoneModal', false)" class="flex-1 py-3 rounded-xl bg-[var(--tab-bg)] text-[var(--text-primary)] font-semibold text-[15px]">Cancel</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-[var(--primary)] text-white font-semibold text-[15px]">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($showStatusModal)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="$set('showStatusModal', false)">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-[17px] font-semibold text-[var(--text-primary)]">Set Status Emoji</h3>
                    @if($user->status_emoji)
                        <button type="button" wire:click="clearStatus" class="text-[#ff3b30] text-[14px] font-medium">Clear</button>
                    @endif
                </div>
                <form wire:submit.prevent="updateStatus">
                    <div class="flex flex-wrap gap-2 mb-3">
                        @foreach(['😊','😂','❤️','🔥','👍','🎉','😢','😡','😍','🙏','💀','🤣','💯','✨','🥺','😅','🤔','💪','🤗','😎','🥳','😴','🤩','😭','🤯'] as $emoji)
                            <button type="button" wire:click="$set('statusEmoji', '{{ $emoji }}')" class="w-10 h-10 flex items-center justify-center text-[22px] rounded-full {{ $statusEmoji === $emoji ? 'bg-[var(--primary)]/10 ring-2 ring-[var(--primary)]' : 'hover:bg-[var(--tab-bg)]' }} transition-colors">{{ $emoji }}</button>
                        @endforeach
                    </div>
                    <input type="text" wire:model="statusEmoji" placeholder="Or type emoji" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)] mb-2" maxlength="10">
                    <input type="datetime-local" wire:model="statusExpiry" class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-3 text-[15px] focus:ring-2 focus:ring-[var(--primary)] text-[var(--text-primary)] mb-3">
                    <div class="flex gap-2">
                        <button type="button" wire:click="$set('showStatusModal', false)" class="flex-1 py-3 rounded-xl bg-[var(--tab-bg)] text-[var(--text-primary)] font-semibold text-[15px]">Cancel</button>
                        <button type="submit" class="flex-1 py-3 rounded-xl bg-[var(--primary)] text-white font-semibold text-[15px]">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    @if($showAvatarViewer && $viewingAvatar)
        <div class="fixed inset-0 bg-black/80 z-50 flex items-center justify-center" wire:click.self="closeAvatarViewer">
            <div class="relative w-full max-w-[400px] mx-4">
                <button wire:click="closeAvatarViewer" class="absolute -top-10 right-0 text-white/80 text-[15px]">Close</button>
                <div class="w-full aspect-square rounded-2xl overflow-hidden bg-[var(--primary)] flex items-center justify-center">
                    <img src="{{ asset('storage/' . $viewingAvatar->path) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar preview" onerror="this.outerHTML='<span class=&quot;text-white text-[64px] font-semibold&quot;>' + '{{ strtoupper(substr($user->name, 0, 2)) }}' + '</span>'">
                </div>
                <div class="flex justify-center gap-3 mt-4">
                    @if(!$viewingAvatar->is_active)
                        <button wire:click="setActiveAvatar({{ $viewingAvatar->id }})" class="bg-[var(--primary)] text-white text-[14px] font-semibold px-5 py-2 rounded-full">Set as Main</button>
                    @endif
                    <button wire:click="deleteAvatar({{ $viewingAvatar->id }})" class="bg-[#ff3b30] text-white text-[14px] font-semibold px-5 py-2 rounded-full">Delete</button>
                </div>
            </div>
        </div>
    @endif
</div>
