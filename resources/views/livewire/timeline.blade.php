<div class="flex flex-col flex-1 bg-[var(--bubble-other)]">
    <div class="backdrop-blur-md bg-[var(--header-bg)]/80 sticky top-0 border-b border-[#c6c6c8]/40 z-10">
        <div class="flex items-center justify-between px-4 py-3">
            <h1 class="text-[17px] font-semibold text-[var(--text-primary)]">Timeline</h1>
            <div class="flex items-center gap-2">
                <button wire:click="$toggle('showSearch')" class="text-[var(--text-secondary)] hover:text-[var(--primary)] transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
                <button wire:click="toggleCompose" class="bg-[var(--primary)] text-white w-8 h-8 rounded-full flex items-center justify-center hover:opacity-90 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                </button>
            </div>
        </div>
        <div class="flex border-b border-[#c6c6c8]/20">
            <button wire:click="switchTab('for-you')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $tab === 'for-you' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                For You
                @if($tab === 'for-you')
                    <div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>
                @endif
            </button>
            <button wire:click="switchTab('following')" class="flex-1 py-2.5 text-[14px] font-semibold relative {{ $tab === 'following' ? 'text-[var(--primary)]' : 'text-[var(--text-secondary)]' }}">
                Following
                @if($tab === 'following')
                    <div class="absolute bottom-0 left-1/4 right-1/4 h-0.5 bg-[var(--primary)] rounded-full"></div>
                @endif
            </button>
        </div>
    </div>

    @if($showCompose)
        <div class="p-3 border-b border-[#c6c6c8]/20 bg-[var(--bubble-other)]">
            <form wire:submit.prevent="postTweet" class="flex gap-2">
                <textarea wire:model="content" placeholder="What is happening?!" rows="3" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-xl px-3 py-2.5 text-[15px] resize-none focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]" maxlength="280"></textarea>
                <button type="submit" class="self-end bg-[var(--primary)] text-white font-semibold text-[14px] px-4 py-1.5 rounded-full hover:opacity-90 transition-colors">Post</button>
            </form>
            <div class="text-right text-[12px] text-[var(--text-secondary)] mt-1">{{ 280 - strlen($content) }}</div>
        </div>
    @endif

    @if($showSearch)
        <div class="px-3 py-2 bg-[var(--bubble-other)] border-b border-[#c6c6c8]/20">
            <div class="relative">
                <input type="text" wire:model.live="searchQuery" placeholder="Search users..."
                       class="w-full bg-[var(--tab-bg)] border-0 rounded-xl px-4 py-2.5 pl-10 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-[var(--text-secondary)]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
            @if(count($searchResults) > 0)
                <div class="mt-2 bg-[var(--bubble-other)] rounded-xl border border-[#c6c6c8]/20 divide-y divide-[#c6c6c8]/10">
                    @foreach($searchResults as $result)
                        <button wire:click="viewUserProfile({{ $result['id'] }})" class="w-full flex items-center gap-3 px-3 py-2.5 hover:bg-[var(--tab-bg)]/50 transition-colors">
                            <div class="w-9 h-9 rounded-full bg-[var(--primary)] flex items-center justify-center text-white text-[13px] font-semibold shrink-0 overflow-hidden">
                                @php $avPath = $result['active_avatar'] ?? null; @endphp
                                @if($avPath)
                                    <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($result['name'], 0, 2)) }}'">
                                @else
                                    {{ strtoupper(substr($result['name'], 0, 2)) }}
                                @endif
                            </div>
                            <div class="text-left">
                                <p class="text-[15px] font-semibold text-[var(--text-primary)]">{{ $result['name'] }}</p>
                                @if($result['username'])
                                    <p class="text-[12px] text-[var(--text-secondary)]">@<span class="text-[var(--primary)]">{{ $result['username'] }}</span></p>
                                @endif
                            </div>
                            <svg class="w-4 h-4 text-[var(--text-secondary)] ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <div class="flex-1 overflow-y-auto">
        @forelse($tweets as $tweet)
            <div class="px-4 py-3 border-b border-[#c6c6c8]/20 hover:bg-[var(--tab-bg)]/30 transition-colors cursor-pointer" wire:click="viewTweet({{ $tweet->id }})">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold text-[15px] shrink-0 overflow-hidden">
                        @php $avPath = $tweet->user->activeAvatar?->path; @endphp
                        <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($tweet->user->name, 0, 2)) }}'">
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="font-semibold text-[15px] text-[var(--text-primary)]">{{ $tweet->user->name }}</span>
                            <span class="text-[13px] text-[var(--text-secondary)]">@<span class="text-[var(--primary)]">{{ $tweet->user->username ?? 'user' }}</span></span>
                            <span class="text-[13px] text-[var(--text-secondary)]">· {{ $tweet->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[15px] text-[var(--text-primary)] mt-0.5 leading-snug">{{ $tweet->content }}</p>
                        @if($tweet->media->count() > 0)
                            <div class="grid grid-cols-2 gap-1 mt-2 rounded-xl overflow-hidden">
                                @foreach($tweet->media as $media)
                                    <div class="bg-[var(--tab-bg)] h-32 flex items-center justify-center text-[var(--text-secondary)] text-[12px]">{{ $media->type }}</div>
                                @endforeach
                            </div>
                        @endif
                        <div class="flex items-center gap-6 mt-2">
                            <span class="flex items-center gap-1 text-[var(--text-secondary)] text-[13px]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                {{ $tweet->replies_count ?? $tweet->replies()->count() }}
                            </span>
                            <button wire:click.stop="toggleRetweet({{ $tweet->id }})" class="flex items-center gap-1 text-[var(--text-secondary)] text-[13px] hover:text-[#34c759] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                {{ $tweet->retweets()->count() }}
                            </button>
                            <button wire:click.stop="toggleLike({{ $tweet->id }})" class="flex items-center gap-1 text-[var(--text-secondary)] text-[13px] hover:text-[#ff2d55] transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                                {{ $tweet->likes()->count() }}
                            </button>
                            <span class="flex items-center gap-1 text-[var(--text-secondary)] text-[13px]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                                {{ $tweet->bookmarks()->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-col items-center justify-center h-60 text-[var(--text-secondary)] text-[15px]">
                <svg class="w-12 h-12 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                <p>No tweets yet</p>
                <p class="text-[12px] mt-1">Be the first to tweet!</p>
            </div>
        @endforelse
    </div>

    @if($selectedTweet)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="closeTweet">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl max-h-[85vh] overflow-y-auto" wire:click.stop>
                <div class="sticky top-0 bg-[var(--bubble-other)]/80 backdrop-blur-md px-4 py-3 border-b border-[#c6c6c8]/20 flex items-center">
                    <button wire:click="closeTweet" class="text-[var(--primary)] text-[17px]">Close</button>
                    <span class="flex-1 text-center text-[16px] font-semibold text-[var(--text-primary)]">Tweet</span>
                    <div class="w-12"></div>
                </div>

                @if($selectedTweet->parent)
                    <div class="px-4 pt-3 pb-1 opacity-60">
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-full bg-[var(--text-secondary)] flex items-center justify-center text-white text-[11px] shrink-0 overflow-hidden">
                                @php $avPath = $selectedTweet->parent->user->activeAvatar?->path; @endphp
                                <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($selectedTweet->parent->user->name, 0, 2)) }}'">
                            </div>
                            <div>
                                <span class="font-semibold text-[14px] text-[var(--text-primary)]">{{ $selectedTweet->parent->user->name }}</span>
                                <p class="text-[14px] text-[var(--text-primary)]">{{ $selectedTweet->parent->content }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="border-l-2 border-[#c6c6c8] ml-[22px] h-4"></div>
                @endif

                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold text-[15px] shrink-0 overflow-hidden">
                            @php $avPath = $selectedTweet->user->activeAvatar?->path; @endphp
                            <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($selectedTweet->user->name, 0, 2)) }}'">
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center gap-1.5">
                                <span class="font-semibold text-[16px] text-[var(--text-primary)]">{{ $selectedTweet->user->name }}</span>
                                <span class="text-[14px] text-[var(--text-secondary)]">@<span class="text-[var(--primary)]">{{ $selectedTweet->user->username ?? 'user' }}</span></span>
                            </div>
                            <p class="text-[16px] text-[var(--text-primary)] mt-1 leading-snug">{{ $selectedTweet->content }}</p>
                            @if($selectedTweet->location || $selectedTweet->device)
                                <p class="text-[13px] text-[var(--text-secondary)] mt-2">
                                    @if($selectedTweet->location)📍 {{ $selectedTweet->location }} @endif
                                    @if($selectedTweet->device)· {{ $selectedTweet->device }} @endif
                                </p>
                            @endif
                            <p class="text-[13px] text-[var(--text-secondary)] mt-1">{{ $selectedTweet->created_at->isoFormat('h:mm A · MMM D, YYYY') }}</p>
                        </div>
                    </div>
                </div>

                <div class="px-4 py-3 border-b border-[#c6c6c8]/20">
                    <div class="flex items-center gap-2 text-[14px] text-[var(--text-secondary)]">
                        <span><strong class="text-[var(--text-primary)]">{{ $selectedTweet->replies()->count() }}</strong> Replies</span>
                        <span><strong class="text-[var(--text-primary)]">{{ $selectedTweet->retweets()->count() }}</strong> Retweets</span>
                        <span><strong class="text-[var(--text-primary)]">{{ $selectedTweet->likes()->count() }}</strong> Likes</span>
                        <span><strong class="text-[var(--text-primary)]">{{ $selectedTweet->bookmarks()->count() }}</strong> Bookmarks</span>
                    </div>
                </div>

                <div class="p-3 border-b border-[#c6c6c8]/20 flex gap-2">
                    @php $hasLiked = $selectedTweet->likes->contains('user_id', auth()->id()); @endphp
                    <button wire:click="toggleLike({{ $selectedTweet->id }})" class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-full text-[14px] {{ $hasLiked ? 'text-[#ff2d55] bg-[#ff2d55]/10' : 'text-[var(--text-secondary)] hover:bg-[var(--tab-bg)]' }} transition-colors">
                        <svg class="w-4 h-4" fill="{{ $hasLiked ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                        Like
                    </button>
                    @php $hasRetweeted = $selectedTweet->retweets->contains('user_id', auth()->id()); @endphp
                    <button wire:click="toggleRetweet({{ $selectedTweet->id }})" class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-full text-[14px] {{ $hasRetweeted ? 'text-[#34c759] bg-[#34c759]/10' : 'text-[var(--text-secondary)] hover:bg-[var(--tab-bg)]' }} transition-colors">
                        <svg class="w-4 h-4" fill="{{ $hasRetweeted ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                        Retweet
                    </button>
                    @php $hasBookmarked = $selectedTweet->bookmarks->contains('user_id', auth()->id()); @endphp
                    <button wire:click="toggleBookmark({{ $selectedTweet->id }})" class="flex-1 flex items-center justify-center gap-1.5 py-2 rounded-full text-[14px] {{ $hasBookmarked ? 'text-[#007aff] bg-[#007aff]/10' : 'text-[var(--text-secondary)] hover:bg-[var(--tab-bg)]' }} transition-colors">
                        <svg class="w-4 h-4" fill="{{ $hasBookmarked ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/></svg>
                        Bookmark
                    </button>
                </div>

                <div class="p-3">
                    <p class="text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide mb-2">Replies</p>
                    @forelse($selectedTweet->replies as $reply)
                        <div class="flex items-start gap-2 py-2 ml-1">
                            <div class="w-7 h-7 rounded-full bg-[var(--primary)] flex items-center justify-center text-white text-[10px] shrink-0 mt-0.5 overflow-hidden">
                                @php $avPath = $reply->user->activeAvatar?->path; @endphp
                                <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($reply->user->name, 0, 2)) }}'">
                            </div>
                            <div>
                                <span class="font-semibold text-[13px] text-[var(--text-primary)]">{{ $reply->user->name }}</span>
                                <p class="text-[14px] text-[var(--text-primary)]">{{ $reply->content }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-[14px] text-[var(--text-secondary)] text-center py-4">No replies yet</p>
                    @endforelse
                </div>
                <div class="p-3 border-t border-[#c6c6c8]/20">
                    <form wire:submit.prevent="replyToTweet({{ $selectedTweet->id }})" class="flex gap-2">
                        <input type="text" wire:model="replyContent" placeholder="Tweet your reply..." autocomplete="off"
                               class="flex-1 bg-[var(--tab-bg)] border-0 rounded-full px-4 py-2.5 text-[15px] focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]">
                        <button type="submit" class="bg-[var(--primary)] text-white w-9 h-9 rounded-full flex items-center justify-center hover:opacity-90 shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 12h14M12 5l7 7-7 7"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if($previewUser)
        <div class="fixed inset-0 bg-black/40 z-50 flex items-end justify-center" wire:click.self="closeUserPreview">
            <div class="bg-[var(--bubble-other)] w-full max-w-[430px] rounded-t-2xl max-h-[85vh] overflow-y-auto" wire:click.stop>
                <div class="sticky top-0 bg-[var(--bubble-other)]/80 backdrop-blur-md px-4 py-3 border-b border-[#c6c6c8]/20 flex items-center">
                    <button wire:click="closeUserPreview" class="text-[var(--primary)] text-[17px]">Close</button>
                    <span class="flex-1 text-center text-[16px] font-semibold text-[var(--text-primary)]">Profile</span>
                    <div class="w-12"></div>
                </div>
                <div class="px-4 py-6 flex flex-col items-center">
                    <div class="w-24 h-24 rounded-full bg-[var(--primary)] flex items-center justify-center text-white text-[28px] font-semibold overflow-hidden">
                        @php $avPath = $previewUser->activeAvatar?->path; @endphp
                        @if($avPath)
                            <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($previewUser->name, 0, 2)) }}'">
                        @else
                            {{ strtoupper(substr($previewUser->name, 0, 2)) }}
                        @endif
                    </div>
                    <h2 class="text-[20px] font-bold text-[var(--text-primary)] mt-3">{{ $previewUser->name }}</h2>
                    @if($previewUser->username)
                        <p class="text-[14px] text-[var(--text-secondary)]">@<span class="text-[var(--primary)]">{{ $previewUser->username }}</span></p>
                    @endif
                    @if($previewUser->bio)
                        <p class="text-[14px] text-[var(--text-primary)] mt-2 text-center">{{ $previewUser->bio }}</p>
                    @endif
                    @if($previewUser->id !== auth()->id())
                        @php
                            $isFriend = auth()->user()->isFriendWith($previewUser->id);
                            $hasPendingRequest = auth()->user()->hasFriendRequestFrom($previewUser->id);
                            $hasSentRequest = $previewUser->hasFriendRequestFrom(auth()->id());
                        @endphp
                        <div class="flex gap-2 mt-4">
                            @if($isFriend)
                                <button wire:click="removeFriend({{ $previewUser->id }})" class="bg-[var(--tab-bg)] text-[#ff3b30] text-[14px] font-semibold px-5 py-2 rounded-full hover:opacity-80 transition-colors">
                                    Unfriend
                                </button>
                            @elseif($hasPendingRequest)
                                <span class="bg-[var(--tab-bg)] text-[var(--text-secondary)] text-[14px] font-semibold px-5 py-2 rounded-full">Request Received</span>
                            @elseif($hasSentRequest)
                                <span class="bg-[var(--tab-bg)] text-[var(--text-secondary)] text-[14px] font-semibold px-5 py-2 rounded-full">Request Sent</span>
                            @else
                                <button wire:click="sendFriendRequest({{ $previewUser->id }})" class="bg-[var(--primary)] text-white text-[14px] font-semibold px-5 py-2 rounded-full hover:opacity-90 transition-opacity">
                                    Add Friend
                                </button>
                            @endif
                            <button wire:click="dmUser({{ $previewUser->id }})" class="bg-[var(--primary)] text-white text-[14px] font-semibold px-5 py-2 rounded-full hover:opacity-90 transition-opacity">
                                Message
                            </button>
                        </div>
                    @endif
                </div>
                @if($previewUser->tweets && $previewUser->tweets->count() > 0)
                    <div class="border-t border-[#c6c6c8]/20">
                        <p class="px-4 py-2 text-[13px] font-semibold text-[var(--text-secondary)] uppercase tracking-wide">Posts</p>
                        @foreach($previewUser->tweets as $tweet)
                            <div class="px-4 py-3 border-b border-[#c6c6c8]/10">
                                <p class="text-[15px] text-[var(--text-primary)]">{{ $tweet->content }}</p>
                                <p class="text-[12px] text-[var(--text-secondary)] mt-1">{{ $tweet->created_at->diffForHumans() }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif
</div>
