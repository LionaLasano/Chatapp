<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\ChannelPost;
use Illuminate\Http\Request;

class ChannelPostController extends Controller
{
    public function index(Channel $channel)
    {
        return $channel->posts()
            ->whereNotNull('published_at')
            ->with('user')
            ->latest()
            ->paginate(20);
    }

    public function store(Request $request, Channel $channel)
    {
        if ($channel->owner_id !== request()->user()->id) {
            abort(403);
        }

        $data = $request->validate([
            'content' => 'required|string',
            'media' => 'nullable|array',
            'scheduled_at' => 'nullable|date',
            'silent' => 'boolean',
        ]);

        $post = $channel->posts()->create([
            'user_id' => request()->user()->id,
            'content' => $data['content'],
            'media' => $data['media'] ?? null,
            'scheduled_at' => $data['scheduled_at'] ?? null,
            'silent' => $data['silent'] ?? false,
            'published_at' => $data['scheduled_at'] ?? now(),
        ]);

        return response()->json($post, 201);
    }

    public function destroy(Channel $channel, ChannelPost $post)
    {
        if ($channel->owner_id !== request()->user()->id) {
            abort(403);
        }

        $post->delete();

        return response()->noContent();
    }
}
