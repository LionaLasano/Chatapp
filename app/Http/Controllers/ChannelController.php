<?php

namespace App\Http\Controllers;

use App\Models\Channel;
use App\Models\ChannelInviteLink;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ChannelController extends Controller
{
    public function index()
    {
        $user = request()->user();
        return Channel::where('owner_id', $user->id)
            ->orWhereHas('subscribers', fn($q) => $q->where('user_id', $user->id))
            ->with('owner')
            ->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'nullable|string|unique:channels,username',
            'description' => 'nullable|string',
            'is_private' => 'boolean',
        ]);

        $channel = request()->user()->channels()->create($data);

        $channel->subscribers()->create([
            'user_id' => request()->user()->id,
            'role' => 'owner',
        ]);

        return response()->json($channel, 201);
    }

    public function show(Channel $channel)
    {
        $channel->load(['owner', 'posts' => fn($q) => $q->whereNotNull('published_at')->latest()]);
        return $channel;
    }

    public function update(Request $request, Channel $channel)
    {
        if ($channel->owner_id !== request()->user()->id) {
            abort(403);
        }

        $channel->update($request->validate([
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_private' => 'boolean',
            'protected_content' => 'boolean',
        ]));

        return response()->json($channel);
    }

    public function subscribe(Channel $channel)
    {
        $channel->subscribers()->firstOrCreate([
            'user_id' => request()->user()->id,
        ]);

        return response()->json(['message' => 'Subscribed']);
    }

    public function unsubscribe(Channel $channel)
    {
        $channel->subscribers()->where('user_id', request()->user()->id)->delete();

        return response()->json(['message' => 'Unsubscribed']);
    }

    public function generateInviteLink(Request $request, Channel $channel)
    {
        if ($channel->owner_id !== request()->user()->id) {
            abort(403);
        }

        $link = $channel->inviteLinks()->create([
            'code' => Str::random(16),
            'usage_limit' => $request->input('usage_limit'),
            'needs_admin_approval' => $request->boolean('needs_admin_approval'),
            'expires_at' => $request->input('expires_at'),
        ]);

        return response()->json($link, 201);
    }

    public function destroy(Channel $channel)
    {
        if ($channel->owner_id !== request()->user()->id) {
            abort(403);
        }

        $channel->delete();

        return response()->noContent();
    }
}
