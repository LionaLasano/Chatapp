<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\On;
use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;

class ChatRoom extends Component
{
    use WithFileUploads;

    public Conversation $conversation;
    public $newMessage = '';
    public $otherUser;
    public $messages = [];

    public $replyToId = null;
    public $replyToMessage = null;

    public $editMessageId = null;
    public $editContent = '';

    public $forwardMode = false;
    public $selectedMessages = [];
    public $forwardConversationId = null;
    public $showForwardModal = false;
    public $userConversations;

    public $showEmojiPicker = false;
    public $showMenuId = null;

    public $newImage;

    public function mount(Conversation $conversation)
    {
        $this->conversation = $conversation;
        $this->conversation->load('users.activeAvatar');
        $this->otherUser = $conversation->users->where('id', '!=', auth()->id())->first();
        $this->loadMessages();
    }

    public function loadMessages()
    {
        $this->messages = $this->conversation->messages()
            ->with(['user', 'replyTo.user'])
            ->latest()
            ->take(50)
            ->get()
            ->reverse()
            ->toArray();
    }

    public function sendMessage()
    {
        $data = [
            'username' => auth()->user()->name,
            'message' => $this->newMessage,
            'conversation_id' => $this->conversation->id,
            'user_id' => auth()->id(),
        ];

        if ($this->replyToId) {
            $data['reply_to_id'] = $this->replyToId;
        }

        if ($this->newImage) {
            $data['image'] = $this->newImage->store('chat-images', 'public');
        }

        if (trim($this->newMessage) || isset($data['image'])) {
            $message = auth()->user()->messages()->create($data);
            MessageSent::dispatch($message);
        }

        $this->newMessage = '';
        $this->newImage = null;
        $this->replyToId = null;
        $this->replyToMessage = null;
        $this->showEmojiPicker = false;
        $this->loadMessages();
    }

    public function setReply($messageId)
    {
        $this->replyToId = $messageId;
        $this->replyToMessage = Message::with('user')->find($messageId);
        $this->editMessageId = null;
    }

    public function cancelReply()
    {
        $this->replyToId = null;
        $this->replyToMessage = null;
    }

    public function startEdit($messageId)
    {
        $msg = Message::findOrFail($messageId);
        if ($msg->user_id !== auth()->id()) return;
        $this->editMessageId = $messageId;
        $this->editContent = $msg->message;
    }

    public function cancelEdit()
    {
        $this->editMessageId = null;
        $this->editContent = '';
    }

    public function saveEdit()
    {
        if (!$this->editMessageId || !trim($this->editContent)) return;
        $msg = Message::findOrFail($this->editMessageId);
        if ($msg->user_id !== auth()->id()) return;
        $msg->update([
            'message' => $this->editContent,
            'edited_at' => now(),
        ]);
        $this->cancelEdit();
        $this->loadMessages();
    }

    public function deleteMessage($messageId)
    {
        $msg = Message::findOrFail($messageId);
        if ($msg->user_id !== auth()->id()) return;
        $msg->delete();
        $this->loadMessages();
    }

    public function toggleForwardMode()
    {
        $this->forwardMode = !$this->forwardMode;
        $this->selectedMessages = [];
        $this->showForwardModal = false;
    }

    public function toggleSelectMessage($messageId)
    {
        if (in_array($messageId, $this->selectedMessages)) {
            $this->selectedMessages = array_diff($this->selectedMessages, [$messageId]);
        } else {
            $this->selectedMessages[] = $messageId;
        }
    }

    public function openForwardModal()
    {
        $this->userConversations = auth()->user()->conversations()
            ->with('users')->get();
        $this->showForwardModal = true;
    }

    public function forwardToConversation($convId)
    {
        if (empty($this->selectedMessages)) return;

        $messages = Message::whereIn('id', $this->selectedMessages)->get();

        foreach ($messages as $msg) {
            $message = Message::create([
                'username' => auth()->user()->name,
                'message' => $msg->message,
                'image' => $msg->image,
                'user_id' => auth()->id(),
                'conversation_id' => $convId,
            ]);
            MessageSent::dispatch($message);
        }

        $this->forwardMode = false;
        $this->selectedMessages = [];
        $this->showForwardModal = false;
        $this->loadMessages();
    }

    public function toggleEmojiPicker()
    {
        $this->showEmojiPicker = !$this->showEmojiPicker;
    }

    public function addEmoji($emoji)
    {
        $this->newMessage .= $emoji;
        $this->showEmojiPicker = false;
    }

    public function updatedNewImage()
    {
        $this->validate(['newImage' => 'image|max:5120']);
    }

    public function removeImage()
    {
        $this->newImage = null;
    }

    #[On('echo-private:conversation.{conversation.id},MessageSent')]
    public function handleNewMessage($payload)
    {
        if ($payload['message']['user_id'] !== auth()->id()) {
            $this->loadMessages();
        }
    }

    public function render()
    {
        return view('livewire.chat-room');
    }
}
