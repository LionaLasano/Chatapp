<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Channel;
use App\Models\ChannelPost;

class ChannelsPage extends Component
{
    use WithFileUploads;

    public $showCreateModal = false;
    public $name = '';
    public $username = '';
    public $description = '';
    public $isPrivate = false;
    public $channelAvatar;

    public $selectedChannelId = null;

    public $newPostContent = '';
    public $editPostId = null;
    public $editPostContent = '';

    public function toggleCreateModal()
    {
        $this->showCreateModal = !$this->showCreateModal;
    }

    public function createChannel()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|unique:channels,username',
        ]);

        $data = [
            'name' => $this->name,
            'username' => $this->username ?: null,
            'description' => $this->description,
            'is_private' => $this->isPrivate,
        ];

        if ($this->channelAvatar) {
            $this->validate(['channelAvatar' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240']);
            $data['avatar_path'] = $this->channelAvatar->store('channel-avatars', 'public');
        }

        $channel = auth()->user()->channels()->create($data);

        $channel->subscribers()->create([
            'user_id' => auth()->id(),
            'role' => 'owner',
        ]);

        $this->reset(['name', 'username', 'description', 'isPrivate', 'channelAvatar', 'showCreateModal']);
    }

    public function selectChannel($channelId)
    {
        $this->selectedChannelId = $channelId;
        $this->editPostId = null;
    }

    public function backToList()
    {
        $this->selectedChannelId = null;
        $this->editPostId = null;
    }

    public function subscribe($channelId)
    {
        $channel = Channel::findOrFail($channelId);
        $channel->subscribers()->firstOrCreate(['user_id' => auth()->id()]);
    }

    public function unsubscribe($channelId)
    {
        $channel = Channel::findOrFail($channelId);
        $channel->subscribers()->where('user_id', auth()->id())->delete();
    }

    public function sendPost()
    {
        if (!$this->selectedChannelId) return;

        $this->validate(['newPostContent' => 'required|string|max:4096']);

        $channel = Channel::findOrFail($this->selectedChannelId);
        if ($channel->owner_id !== auth()->id()) return;

        $channel->posts()->create([
            'user_id' => auth()->id(),
            'content' => $this->newPostContent,
            'published_at' => now(),
        ]);

        $this->newPostContent = '';
    }

    public function startEditPost($postId)
    {
        $post = ChannelPost::findOrFail($postId);
        if ($post->channel->owner_id !== auth()->id()) return;
        $this->editPostId = $postId;
        $this->editPostContent = $post->content;
    }

    public function saveEditedPost()
    {
        if (!$this->editPostId) return;

        $this->validate(['editPostContent' => 'required|string|max:4096']);

        $post = ChannelPost::findOrFail($this->editPostId);
        if ($post->channel->owner_id !== auth()->id()) return;

        $post->update(['content' => $this->editPostContent]);
        $this->editPostId = null;
        $this->editPostContent = '';
    }

    public function cancelEditPost()
    {
        $this->editPostId = null;
        $this->editPostContent = '';
    }

    public function deletePost($postId)
    {
        $post = ChannelPost::findOrFail($postId);
        if ($post->channel->owner_id !== auth()->id()) return;
        $post->delete();
    }

    public function render()
    {
        $user = auth()->user();

        if ($this->selectedChannelId) {
            $channel = Channel::with(['owner', 'posts.user', 'posts' => fn($q) => $q->latest()->take(50)])
                ->withCount('subscribers')
                ->findOrFail($this->selectedChannelId);
            $isSubscribed = $channel->subscribers()->where('user_id', $user->id)->exists();
            $isOwner = $channel->owner_id === $user->id;

            return view('livewire.channels-page', [
                'view' => 'show',
                'channel' => $channel,
                'isSubscribed' => $isSubscribed,
                'isOwner' => $isOwner,
            ]);
        }

        $myChannels = $user->channels()->withCount('subscribers')->get();
        $subscribedChannels = Channel::whereHas('subscribers', fn($q) => $q->where('user_id', $user->id))
            ->where('owner_id', '!=', $user->id)
            ->withCount('subscribers')
            ->get();
        $discoverChannels = Channel::where('is_private', false)
            ->where('owner_id', '!=', $user->id)
            ->whereDoesntHave('subscribers', fn($q) => $q->where('user_id', $user->id))
            ->withCount('subscribers')
            ->take(10)
            ->get();

        return view('livewire.channels-page', [
            'view' => 'index',
            'myChannels' => $myChannels,
            'subscribedChannels' => $subscribedChannels,
            'discoverChannels' => $discoverChannels,
        ]);
    }
}
