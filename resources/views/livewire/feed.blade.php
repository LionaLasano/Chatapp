<div class="flex flex-col flex-1 bg-[var(--bg)]">
    <div class="backdrop-blur-md bg-[var(--header-bg)]/80 sticky top-0 border-b border-[#c6c6c8]/40 px-4 py-3 z-10">
        <h1 class="text-[17px] font-semibold text-center tracking-tight text-[var(--text-primary)]">Feed</h1>
    </div>

    <div class="p-3 border-b border-[#c6c6c8]/30 bg-[var(--bubble-other)]">
        <form wire:submit.prevent="post" class="flex gap-2">
            <textarea wire:model="content" placeholder="What's happening?" rows="2" class="flex-1 bg-[var(--tab-bg)] border-0 rounded-xl px-3 py-2 text-[15px] resize-none focus:ring-2 focus:ring-[var(--primary)] placeholder-[var(--text-secondary)] text-[var(--text-primary)]"></textarea>
            <button type="submit" class="self-end bg-[var(--primary)] text-white font-semibold text-[15px] px-5 py-1.5 rounded-full hover:opacity-90 transition-colors">Post</button>
        </form>
    </div>

    <div class="flex-1 overflow-y-auto bg-[var(--bubble-other)]">
        @forelse($posts as $post)
            <div class="px-4 py-3 border-b border-[#c6c6c8]/20 hover:bg-[var(--tab-bg)]/50 transition-colors">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-full bg-[var(--primary)] flex items-center justify-center text-white font-semibold text-[15px] shrink-0 overflow-hidden">
                        @php $avPath = $post->user->activeAvatar?->path; @endphp
                        <img src="{{ asset('storage/' . $avPath) }}?t={{ time() }}" class="w-full h-full object-cover" alt="avatar" onerror="this.style.display='none';this.parentElement.innerHTML='{{ strtoupper(substr($post->user->name, 0, 2)) }}'">
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center gap-1.5">
                            <span class="font-semibold text-[15px] text-[var(--text-primary)]">{{ $post->user->name }}</span>
                            <span class="text-[13px] text-[var(--text-secondary)]">{{ $post->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[15px] text-[var(--text-primary)] mt-0.5 leading-snug">{{ $post->content }}</p>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex items-center justify-center h-40 text-[var(--text-secondary)] text-[15px]">No posts yet</div>
        @endforelse
    </div>
</div>
