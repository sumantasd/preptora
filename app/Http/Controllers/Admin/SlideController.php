<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SlideController extends Controller
{
    public function index(): View
    {
        $slides = HomepageSlide::orderBy('slide_order')->get();
        return view('admin.slides.index', compact('slides'));
    }

    public function edit(HomepageSlide $slide): View
    {
        return view('admin.slides.edit', compact('slide'));
    }

    public function update(Request $request, HomepageSlide $slide): RedirectResponse
    {
        $validated = $request->validate([
            'slide_order' => 'required|integer',
            'theme' => 'required|string|in:dark,blue',
            'badge' => 'nullable|string|max:100',
            'headline' => 'required|string|max:190',
            'supporting_text' => 'required|string',
            'primary_button_text' => 'required|string|max:80',
            'primary_button_url' => 'required|string|max:190',
            'secondary_button_text' => 'nullable|string|max:80',
            'secondary_button_url' => 'nullable|string|max:190',
            'features_text' => 'nullable|string',
            'is_active' => 'nullable|boolean',
            'image_file' => 'nullable|image|max:6144',
        ]);

        $validated['is_active'] = $request->has('is_active');

        if ($request->filled('features_text')) {
            $features = array_filter(array_map('trim', explode("\n", $request->input('features_text'))));
            $validated['features'] = array_values($features);
        }

        if ($request->hasFile('image_file')) {
            $file = $request->file('image_file');
            $filename = 'slide_' . time() . '_' . Str::slug($slide->id) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/slides'), $filename);
            $validated['image_path'] = '/uploads/slides/' . $filename;
        }

        $slide->update($validated);

        return redirect()->route('admin.slides.index')->with('success', "Slide #{$slide->slide_order} updated successfully.");
    }

    public function toggleStatus(HomepageSlide $slide): RedirectResponse
    {
        $slide->update(['is_active' => !$slide->is_active]);
        return back()->with('success', 'Slide status updated.');
    }
}
