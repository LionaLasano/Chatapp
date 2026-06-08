<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\EmojiStatusController;
use App\Http\Controllers\ProfileDetailController;
use App\Http\Controllers\SecretChatController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\ChatFolderController;
use App\Http\Controllers\ChannelController;
use App\Http\Controllers\ChannelPostController;
use App\Http\Controllers\TweetController;
use App\Http\Controllers\FollowController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Timeline;
use App\Livewire\Feed;
use App\Livewire\ChatList;
use App\Livewire\ChatRoom;
use App\Livewire\ProfilePage;
use App\Livewire\ChannelsPage;
use App\Livewire\SettingsPage;

Route::get('/', function () {
    return auth()->check() ? redirect('/timeline') : view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/timeline', Timeline::class)->name('timeline');
    Route::get('/feed', Feed::class)->name('feed');
    Route::get('/chats', ChatList::class)->name('chat.list');
    Route::get('/chats/{conversation}', ChatRoom::class)->name('chat.room');
    Route::get('/my-profile', ProfilePage::class)->name('profile.page');
    Route::get('/channels', ChannelsPage::class)->name('channels');
    Route::get('/settings', SettingsPage::class)->name('settings');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::post('/heartbeat', function () {
        request()->user()->update(['last_seen_at' => now()]);
        return response()->json(['ok' => true]);
    })->name('heartbeat');

    // Profile & Identity
    Route::prefix('api/avatars')->group(function () {
        Route::get('/', [AvatarController::class, 'index']);
        Route::post('/', [AvatarController::class, 'store']);
        Route::post('/{avatar}/active', [AvatarController::class, 'setActive']);
        Route::delete('/{avatar}', [AvatarController::class, 'destroy']);
    });

    Route::prefix('api/privacy')->group(function () {
        Route::get('/', [PrivacyController::class, 'index']);
        Route::post('/', [PrivacyController::class, 'update']);
    });

    Route::post('api/emoji-status', [EmojiStatusController::class, 'store']);
    Route::delete('api/emoji-status', [EmojiStatusController::class, 'destroy']);

    Route::patch('api/bio', [ProfileDetailController::class, 'updateBio']);
    Route::patch('api/forwarded-link-restriction', [ProfileDetailController::class, 'updateForwardedLinkRestriction']);
    Route::post('api/alternative-pictures', [ProfileDetailController::class, 'storeAlternativePicture']);
    Route::delete('api/alternative-pictures/{picture}', [ProfileDetailController::class, 'destroyAlternativePicture']);

    // Chat & Communication
    Route::post('api/secret-chats', [SecretChatController::class, 'store']);
    Route::put('api/secret-chats/{secretChat}', [SecretChatController::class, 'update']);

    // Chat Customization
    Route::prefix('api/themes')->group(function () {
        Route::get('/', [ThemeController::class, 'index']);
        Route::post('/', [ThemeController::class, 'store']);
        Route::post('/{theme}/active', [ThemeController::class, 'setActive']);
        Route::delete('/{theme}', [ThemeController::class, 'destroy']);
    });

    Route::prefix('api/chat-folders')->group(function () {
        Route::get('/', [ChatFolderController::class, 'index']);
        Route::post('/', [ChatFolderController::class, 'store']);
        Route::post('/{folder}/conversations', [ChatFolderController::class, 'addConversation']);
        Route::delete('/{folder}/conversations/{conversation}', [ChatFolderController::class, 'removeConversation']);
        Route::delete('/{folder}', [ChatFolderController::class, 'destroy']);
    });

    // Channels
    Route::prefix('api/channels')->group(function () {
        Route::get('/', [ChannelController::class, 'index']);
        Route::post('/', [ChannelController::class, 'store']);
        Route::get('/{channel}', [ChannelController::class, 'show']);
        Route::put('/{channel}', [ChannelController::class, 'update']);
        Route::delete('/{channel}', [ChannelController::class, 'destroy']);
        Route::post('/{channel}/subscribe', [ChannelController::class, 'subscribe']);
        Route::post('/{channel}/unsubscribe', [ChannelController::class, 'unsubscribe']);
        Route::post('/{channel}/invite-links', [ChannelController::class, 'generateInviteLink']);
        Route::get('/{channel}/posts', [ChannelPostController::class, 'index']);
        Route::post('/{channel}/posts', [ChannelPostController::class, 'store']);
        Route::delete('/{channel}/posts/{post}', [ChannelPostController::class, 'destroy']);
    });

    // Twitter Timeline
    Route::prefix('api/tweets')->group(function () {
        Route::get('/', [TweetController::class, 'index']);
        Route::post('/', [TweetController::class, 'store']);
        Route::get('/{tweet}', [TweetController::class, 'show']);
        Route::delete('/{tweet}', [TweetController::class, 'destroy']);
        Route::post('/{tweet}/like', [TweetController::class, 'like']);
        Route::post('/{tweet}/unlike', [TweetController::class, 'unlike']);
        Route::post('/{tweet}/retweet', [TweetController::class, 'retweet']);
        Route::post('/{tweet}/bookmark', [TweetController::class, 'bookmark']);
    });

    // Follows
    Route::post('/api/users/{user}/follow', [FollowController::class, 'follow']);
    Route::post('/api/users/{user}/unfollow', [FollowController::class, 'unfollow']);
    Route::get('/api/users/{user}/followers', [FollowController::class, 'followers']);
    Route::get('/api/users/{user}/following', [FollowController::class, 'following']);
});

require __DIR__.'/auth.php';
