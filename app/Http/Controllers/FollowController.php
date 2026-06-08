<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function follow(User $user)
    {
        if ($user->id === request()->user()->id) {
            abort(422, 'Cannot follow yourself');
        }

        request()->user()->following()->syncWithoutDetaching($user->id);

        return response()->json(['message' => 'Following']);
    }

    public function unfollow(User $user)
    {
        request()->user()->following()->detach($user->id);

        return response()->json(['message' => 'Unfollowed']);
    }

    public function followers(User $user)
    {
        return $user->followers()->paginate(20);
    }

    public function following(User $user)
    {
        return $user->following()->paginate(20);
    }
}
