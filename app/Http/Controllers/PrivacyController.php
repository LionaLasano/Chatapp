<?php

namespace App\Http\Controllers;

use App\Models\PrivacySetting;
use Illuminate\Http\Request;

class PrivacyController extends Controller
{
    public function index()
    {
        return request()->user()->privacySettings;
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'setting' => 'required|string',
            'value' => 'required|in:everyone,contacts,nobody',
            'exceptions' => 'nullable|array',
        ]);

        $setting = request()->user()->privacySettings()
            ->updateOrCreate(
                ['setting' => $data['setting']],
                ['value' => $data['value'], 'exceptions' => $data['exceptions'] ?? null]
            );

        return response()->json($setting);
    }
}
