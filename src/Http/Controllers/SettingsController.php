<?php

namespace Rayhan\Settings\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\View;
use Rayhan\Settings\Facades\Settings;
use Rayhan\Settings\Http\Requests\SettingRequest;

class SettingsController extends Controller
{
    public function index()
    {
        abort_unless(config('settings.ui.enabled'), 404);
        $sections = config('settings.sections');
        $values = Settings::all();
        return View::make('settings::index', compact('sections', 'values'));
    }
    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();
        // Persist all keys from known fields only
        $allowedKeys = collect(config('settings.sections'))
            ->flatMap(fn($s) => collect($s['fields'])->pluck('key'))
            ->values();
        $filtered = collect($data)->only($allowedKeys)->toArray();
        Settings::setMany($filtered);
        return redirect()->back()->with('success', 'Settings updated
successfully.');
    }
}
