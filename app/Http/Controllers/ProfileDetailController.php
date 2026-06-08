<?php

namespace App\Http\Controllers;

use App\Models\AlternativeProfilePicture;
use Illuminate\Http\Request;

class ProfileDetailController extends Controller
{
    public function updateBio(Request $request)
    {
        $data = $request->validate(['bio' => 'nullable|string|max:500']);
        request()->user()->update($data);

        return response()->json(['bio' => $data['bio']]);
    }

    public function updateForwardedLinkRestriction(Request $request)
    {
        $data = $request->validate(['forwarded_link_restriction' => 'boolean']);
        request()->user()->update($data);

        return response()->json($data);
    }

    public function storeAlternativePicture(Request $request)
    {
        $data = $request->validate(['path' => 'required|string']);
        $pic = request()->user()->alternativeProfilePictures()->create($data);

        return response()->json($pic, 201);
    }

    public function destroyAlternativePicture(AlternativeProfilePicture $picture)
    {
        if ($picture->user_id !== request()->user()->id) {
            abort(403);
        }

        $picture->delete();

        return response()->noContent();
    }
}
