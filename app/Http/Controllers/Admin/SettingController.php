<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = WebsiteSetting::all()->groupBy('group');
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $inputs = $request->except(['_token', '_method']);

        foreach ($inputs as $key => $value) {
            $setting = WebsiteSetting::where('key', $key)->first();
            if ($setting) {
                $setting->update(['value' => $value]);
                \Illuminate\Support\Facades\Cache::forget("setting_{$key}");
            }
        }

        return back()->with('success', 'Website settings updated successfully.');
    }
}
