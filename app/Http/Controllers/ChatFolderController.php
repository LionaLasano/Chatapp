<?php

namespace App\Http\Controllers;

use App\Models\ChatFolder;
use Illuminate\Http\Request;

class ChatFolderController extends Controller
{
    public function index()
    {
        return request()->user()->chatFolders()->with('conversations')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'icon' => 'nullable|string',
            'conversation_ids' => 'nullable|array',
            'conversation_ids.*' => 'exists:conversations,id',
        ]);

        $folder = request()->user()->chatFolders()->create([
            'name' => $data['name'],
            'icon' => $data['icon'] ?? null,
        ]);

        if (!empty($data['conversation_ids'])) {
            $folder->conversations()->attach($data['conversation_ids']);
        }

        return response()->json($folder->load('conversations'), 201);
    }

    public function addConversation(Request $request, ChatFolder $folder)
    {
        if ($folder->user_id !== request()->user()->id) {
            abort(403);
        }

        $data = $request->validate(['conversation_id' => 'required|exists:conversations,id']);
        $folder->conversations()->syncWithoutDetaching($data['conversation_id']);

        return response()->json($folder->load('conversations'));
    }

    public function removeConversation(ChatFolder $folder, $conversationId)
    {
        if ($folder->user_id !== request()->user()->id) {
            abort(403);
        }

        $folder->conversations()->detach($conversationId);

        return response()->json($folder->load('conversations'));
    }

    public function destroy(ChatFolder $folder)
    {
        if ($folder->user_id !== request()->user()->id) {
            abort(403);
        }

        $folder->delete();

        return response()->noContent();
    }
}
