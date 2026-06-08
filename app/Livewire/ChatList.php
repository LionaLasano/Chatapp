<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Conversation;
use App\Models\User;

class ChatList extends Component
{
    public $search = '';
    public $showGroupModal = false;
    public $groupName = '';
    public $selectedMembers = [];

    public function startConversation($userId)
    {
        $otherUser = User::findOrFail($userId);
        if ($otherUser->id === auth()->id()) {
            $saved = auth()->user()->conversations()
                ->where('type', 'saved')
                ->first();
            if ($saved) return redirect()->route('chat.room', $saved->id);

            $conv = Conversation::create(['type' => 'saved', 'name' => 'Saved Messages']);
            $conv->users()->attach(auth()->id());
            return redirect()->route('chat.room', $conv->id);
        }

        $existing = auth()->user()->conversations()
            ->where('type', 'private')
            ->whereHas('users', fn($q) => $q->where('user_id', $otherUser->id))
            ->first();

        if ($existing) {
            return redirect()->route('chat.room', $existing->id);
        }

        $conversation = Conversation::create(['type' => 'private']);
        $conversation->users()->attach([auth()->id(), $otherUser->id]);

        return redirect()->route('chat.room', $conversation->id);
    }

    public function createGroup()
    {
        $this->validate(['groupName' => 'required|min:2|max:50']);
        if (count($this->selectedMembers) < 1) return;

        $memberIds = array_merge([auth()->id()], $this->selectedMembers);

        $conversation = Conversation::create([
            'type' => 'group',
            'name' => $this->groupName,
        ]);
        $conversation->users()->attach($memberIds);

        $this->showGroupModal = false;
        $this->groupName = '';
        $this->selectedMembers = [];

        return redirect()->route('chat.room', $conversation->id);
    }

    public function toggleMember($userId)
    {
        if (in_array($userId, $this->selectedMembers)) {
            $this->selectedMembers = array_diff($this->selectedMembers, [$userId]);
        } else {
            $this->selectedMembers[] = $userId;
        }
    }

    public function render()
    {
        $conversations = auth()->user()->conversations()
            ->with(['users.activeAvatar', 'lastMessage'])
            ->get()
            ->sortByDesc(function ($c) {
                return $c->lastMessage?->created_at ?? $c->created_at;
            });

        $searchResults = User::with('activeAvatar')->where('id', '!=', auth()->id())
            ->when($this->search, fn($q) => $q->where(function($q) {
                $q->where('name', 'like', "%{$this->search}%")
                  ->orWhere('username', 'like', "%{$this->search}%");
            }))
            ->get();

        $allUsers = User::with('activeAvatar')->where('id', '!=', auth()->id())->get();

        return view('livewire.chat-list', compact('conversations', 'searchResults', 'allUsers'));
    }
}
