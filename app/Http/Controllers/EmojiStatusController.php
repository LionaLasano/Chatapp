<?php

namespace App\Http\Controllers;

use App\Models\EmojiStatus;
use Illuminate\Http\Request;

class EmojiStatusController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'emoji' => 'required|string|max:10',
            'expires_at' => 'nullable|date',
        ]);

        $status = request()->user()->emojiStatuses()->create($data);

        request()->user()->update([
            'status_emoji' => $data['emoji'],
            'status_expires_at' => $data['expires_at'] ?? null,
        ]);

        return response()->json($status, 201);
    }

    public function destroy()
    {
        request()->user()->update([
            'status_emoji' => null,
            'status_expires_at' => null,
        ]);

        request()->user()->emojiStatuses()->delete();

        return response()->noContent();
    }
}
