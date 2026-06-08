<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Tweet;
use App\Models\User;
use App\Models\Friend;

class Timeline extends Component
{
    public $tab = 'for-you';
    public $content = '';
    public $showCompose = false;
    public $selectedTweet = null;
    public $searchQuery = '';
    public $searchResults = [];
    public $previewUser = null;
    public $replyContent = '';
    public $showSearch = false;

    public function switchTab($tab)
    {
        $this->tab = $tab;
    }

    public function toggleCompose()
    {
        $this->showCompose = !$this->showCompose;
    }

    public function postTweet()
    {
        $this->validate(['content' => 'required|max:280']);

        auth()->user()->tweets()->create([
            'content' => $this->content,
        ]);

        $this->content = '';
        $this->showCompose = false;
    }

    public function viewTweet($tweetId)
    {
        $this->selectedTweet = Tweet::with([
            'user.activeAvatar', 
            'media', 
            'likes' => fn($q) => $q->where('user_id', auth()->id()),
            'retweets' => fn($q) => $q->where('user_id', auth()->id()),
            'bookmarks' => fn($q) => $q->where('user_id', auth()->id()),
            'replies.user.activeAvatar', 
            'parent.user.activeAvatar'
        ])->find($tweetId);
    }

    public function closeTweet()
    {
        $this->selectedTweet = null;
    }

    public function toggleLike($tweetId)
    {
        $existing = auth()->user()->tweetLikes()->where('tweet_id', $tweetId)->first();
        if ($existing) {
            $existing->delete();
        } else {
            auth()->user()->tweetLikes()->create(['tweet_id' => $tweetId]);
        }
        if ($this->selectedTweet && $this->selectedTweet->id == $tweetId) {
            $this->viewTweet($tweetId);
        }
    }

    public function toggleRetweet($tweetId)
    {
        $existing = auth()->user()->tweetRetweets()->where('tweet_id', $tweetId)->first();
        if ($existing) {
            $existing->delete();
        } else {
            auth()->user()->tweetRetweets()->create(['tweet_id' => $tweetId, 'type' => 'retweet']);
        }
        if ($this->selectedTweet && $this->selectedTweet->id == $tweetId) {
            $this->viewTweet($tweetId);
        }
    }

    public function toggleBookmark($tweetId)
    {
        $existing = auth()->user()->tweetBookmarks()->where('tweet_id', $tweetId)->first();
        if ($existing) {
            $existing->delete();
        } else {
            auth()->user()->tweetBookmarks()->create(['tweet_id' => $tweetId]);
        }
        if ($this->selectedTweet && $this->selectedTweet->id == $tweetId) {
            $this->viewTweet($tweetId);
        }
    }

    public function updatedSearchQuery()
    {
        $query = trim($this->searchQuery);
        if (strlen($query) < 2) {
            $this->searchResults = [];
            return;
        }
        $this->searchResults = User::with('activeAvatar')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('username', 'like', "%{$query}%")
            ->take(5)
            ->get()
            ->map(fn($u) => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'bio' => $u->bio,
                'active_avatar' => $u->activeAvatar?->path,
            ])
            ->toArray();
    }

    public function viewUserProfile($userId)
    {
        $this->previewUser = User::with(['activeAvatar', 'tweets' => function($q) {
            $q->whereNull('parent_id')->latest()->take(20);
        }])->findOrFail($userId);
    }

    public function closeUserPreview()
    {
        $this->previewUser = null;
    }

    public function sendFriendRequest($userId)
    {
        $existing = Friend::where(function ($q) use ($userId) {
            $q->where('sender_id', auth()->id())->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->where('receiver_id', auth()->id());
        })->first();

        if (!$existing) {
            Friend::create(['sender_id' => auth()->id(), 'receiver_id' => $userId, 'status' => 'pending']);
            $this->viewUserProfile($userId);
        }
    }

    public function removeFriend($userId)
    {
        Friend::where(function ($q) use ($userId) {
            $q->where('sender_id', auth()->id())->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->where('receiver_id', auth()->id());
        })->where('status', 'accepted')->delete();
        $this->viewUserProfile($userId);
    }

    public function replyToTweet($tweetId)
    {
        $this->validate(['replyContent' => 'required|max:280']);
        auth()->user()->tweets()->create([
            'content' => $this->replyContent,
            'parent_id' => $tweetId,
            'audience' => 'public',
        ]);
        $this->replyContent = '';
        $this->viewTweet($tweetId);
    }

    public function dmUser($userId)
    {
        $conversation = \App\Models\Conversation::whereHas('users', function($q) use ($userId) {
            $q->where('user_id', auth()->id());
        })->whereHas('users', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->first();
        
        if (!$conversation) {
            $conversation = \App\Models\Conversation::create();
            $conversation->users()->attach([auth()->id(), $userId]);
        }
        
        return redirect()->route('chat.room', $conversation);
    }

    public function render()
    {
        $query = Tweet::with(['user.activeAvatar', 'media', 'likes', 'retweets'])
            ->whereNull('parent_id')
            ->where('audience', 'public');

        if ($this->tab === 'following') {
            $followingIds = auth()->user()->following()->pluck('users.id');
            $query->whereIn('user_id', $followingIds);
        }

        $tweets = $query->latest()->paginate(20);

        return view('livewire.timeline', [
            'tweets' => $tweets,
        ]);
    }
}
