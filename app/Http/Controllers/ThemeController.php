<?php

namespace App\Http\Controllers;

use App\Models\Theme;
use Illuminate\Http\Request;

class ThemeController extends Controller
{
    public function index()
    {
        return request()->user()->themes;
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'colors' => 'nullable|array',
            'wallpaper_path' => 'nullable|string',
            'font_size' => 'nullable|integer|min:10|max:32',
            'bubble_corner_radius' => 'nullable|integer|min:0|max:30',
        ]);

        $theme = request()->user()->themes()->create($data);

        return response()->json($theme, 201);
    }

    public function setActive(Theme $theme)
    {
        if ($theme->user_id !== request()->user()->id) {
            abort(403);
        }

        request()->user()->themes()->update(['is_active' => false]);
        $theme->update(['is_active' => true]);

        return response()->json($theme);
    }

    public function destroy(Theme $theme)
    {
        if ($theme->user_id !== request()->user()->id) {
            abort(403);
        }

        $theme->delete();

        return response()->noContent();
    }
}
