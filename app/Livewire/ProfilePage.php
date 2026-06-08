<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\UserAvatar;
use App\Models\Friend;
use Livewire\WithFileUploads;

class ProfilePage extends Component
{
    use WithFileUploads;

    public $bio;
    public $phone;
    public $statusEmoji = '';
    public $statusExpiry = '';
    public $forwardLinkRestriction = false;
    public $newAvatar;
    public $privacySettings = [];

    public $activeTab = 'about';

    public $showBioModal = false;
    public $showPhoneModal = false;
    public $showStatusModal = false;
    public $showPrivacyModal = false;
    public $newPhone = '';
    public $showAvatarViewer = false;
    public $viewingAvatar = null;

    public $bioWordCount = 0;

    public function mount()
    {
        $user = auth()->user();
        $this->bio = $user->bio;
        $this->phone = $user->phone;
        $this->statusEmoji = $user->status_emoji ?? '';
        $this->forwardLinkRestriction = $user->forwarded_link_restriction;
        $this->privacySettings = $user->privacySettings->pluck('value', 'setting')->toArray();
        $this->updateBioWordCount();
    }

    public function updatedBio()
    {
        $this->updateBioWordCount();
    }

    protected function updateBioWordCount()
    {
        $this->bioWordCount = $this->bio ? str_word_count($this->bio) : 0;
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function toggleBioModal()
    {
        $this->showBioModal = !$this->showBioModal;
    }

    public function togglePhoneModal()
    {
        $this->newPhone = $this->phone;
        $this->showPhoneModal = !$this->showPhoneModal;
    }

    public function toggleStatusModal()
    {
        $this->showStatusModal = !$this->showStatusModal;
    }

    public function viewAvatar($avatarId)
    {
        $this->viewingAvatar = auth()->user()->avatars()->find($avatarId);
        $this->showAvatarViewer = true;
    }

    public function closeAvatarViewer()
    {
        $this->showAvatarViewer = false;
        $this->viewingAvatar = null;
    }

    public function updateBio()
    {
        $this->validate([
            'bio' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    if ($value && str_word_count($value) > 120) {
                        $fail('Bio cannot exceed 120 words.');
                    }
                },
            ],
        ]);
        auth()->user()->update(['bio' => $this->bio]);
        $this->showBioModal = false;
    }

    public function updatePhone()
    {
        $this->validate(['newPhone' => 'nullable|string|max:20']);
        auth()->user()->update(['phone' => $this->newPhone]);
        $this->phone = $this->newPhone;
        $this->showPhoneModal = false;
    }

    public function updateStatus()
    {
        $this->validate(['statusEmoji' => 'nullable|string|max:10']);
        auth()->user()->update([
            'status_emoji' => $this->statusEmoji ?: null,
            'status_expires_at' => $this->statusExpiry ?: null,
        ]);
        if ($this->statusEmoji) {
            auth()->user()->emojiStatuses()->create([
                'emoji' => $this->statusEmoji,
                'expires_at' => $this->statusExpiry ?: null,
            ]);
        }
        $this->showStatusModal = false;
    }

    public function clearStatus()
    {
        auth()->user()->update(['status_emoji' => null, 'status_expires_at' => null]);
        $this->statusEmoji = '';
        $this->statusExpiry = '';
    }

    public function toggleForwardRestriction()
    {
        $this->forwardLinkRestriction = !$this->forwardLinkRestriction;
        auth()->user()->update(['forwarded_link_restriction' => $this->forwardLinkRestriction]);
    }

    public function updatePrivacySetting($setting, $value)
    {
        auth()->user()->privacySettings()->updateOrCreate(
            ['setting' => $setting],
            ['value' => $value]
        );
        $this->privacySettings[$setting] = $value;
    }

    public function updatedNewAvatar()
    {
        $this->validate(['newAvatar' => 'image|mimes:jpeg,png,jpg,gif,webp|max:10240']);
        $path = $this->newAvatar->store('avatars', 'public');
        auth()->user()->avatars()->update(['is_active' => false]);
        auth()->user()->avatars()->create([
            'path' => $path,
            'type' => 'image',
            'is_active' => true,
        ]);
        $this->newAvatar = null;
    }

    public function deleteAvatar($avatarId)
    {
        $avatar = auth()->user()->avatars()->find($avatarId);
        if ($avatar) {
            $avatar->delete();
        }
    }

    public function setActiveAvatar($avatarId)
    {
        auth()->user()->avatars()->update(['is_active' => false]);
        auth()->user()->avatars()->where('id', $avatarId)->update(['is_active' => true]);
    }

    // --- Friends ---
    public function sendFriendRequest($userId)
    {
        $existing = Friend::where(function ($q) use ($userId) {
            $q->where('sender_id', auth()->id())->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->where('receiver_id', auth()->id());
        })->first();

        if (!$existing) {
            Friend::create(['sender_id' => auth()->id(), 'receiver_id' => $userId, 'status' => 'pending']);
        }
    }

    public function acceptFriendRequest($requestId)
    {
        $request = Friend::findOrFail($requestId);
        if ($request->receiver_id === auth()->id()) {
            $request->update(['status' => 'accepted']);
        }
    }

    public function rejectFriendRequest($requestId)
    {
        $request = Friend::findOrFail($requestId);
        if ($request->receiver_id === auth()->id()) {
            $request->delete();
        }
    }

    public function removeFriend($userId)
    {
        Friend::where(function ($q) use ($userId) {
            $q->where('sender_id', auth()->id())->where('receiver_id', $userId);
        })->orWhere(function ($q) use ($userId) {
            $q->where('sender_id', $userId)->where('receiver_id', auth()->id());
        })->where('status', 'accepted')->delete();
    }

    public function render()
    {
        $user = auth()->user()->load([
            'avatars', 'activeEmojiStatus', 'privacySettings', 'activeTheme',
            'sentFriendRequests.receiver', 'receivedFriendRequests.sender',
        ]);
        return view('livewire.profile-page', compact('user'));
    }
}
