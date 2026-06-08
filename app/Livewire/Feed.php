<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class Feed extends Component
{
    public $content = '';

    public function post()
    {
        $this->validate(['content' => 'required|max:280']);

        auth()->user()->posts()->create([
            'content' => $this->content,
        ]);

        $this->content = '';
    }

    public function render()
    {
        return view('livewire.feed', [
            'posts' => Post::with('user.activeAvatar')->latest()->get(),
        ]);
    }
}
