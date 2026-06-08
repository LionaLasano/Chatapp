<?php

namespace App\Http\Controllers;

use App\Models\UserAvatar;
use Illuminate\Http\Request;

class AvatarController extends Controller
{
    public function index()
    {
        return request()->user()->avatars()->orderBy('order')->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'path' => 'required|string',
            'type' => 'required|in:image,video',
            'thumbnail_path' => 'nullable|string',
        ]);

        $avatar = request()->user()->avatars()->create($data);

        return response()->json($avatar, 201);
    }

    public function setActive(UserAvatar $avatar)
    {
        if ($avatar->user_id !== request()->user()->id) {
            abort(403);
        }

        request()->user()->avatars()->update(['is_active' => false]);
        $avatar->update(['is_active' => true]);

        return response()->json($avatar);
    }

    public function destroy(UserAvatar $avatar)
    {
        if ($avatar->user_id !== request()->user()->id) {
            abort(403);
        }

        $avatar->delete();

        return response()->noContent();
    }
}
