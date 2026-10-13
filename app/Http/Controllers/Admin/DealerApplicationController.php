<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DealerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealerApplicationController extends Controller
{
    public function index(Request $request): View
    {
        $query = DealerApplication::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('full_name', 'like', "%{$s}%")
                  ->orWhere('business_name', 'like', "%{$s}%")
                  ->orWhere('mobile', 'like', "%{$s}%")
                  ->orWhere('city', 'like', "%{$s}%");
            });
        }

        $applications = $query->paginate(15)->withQueryString();

        return view('admin.dealer-applications.index', compact('applications'));
    }

    public function show(DealerApplication $application): View
    {
        return view('admin.dealer-applications.show', compact('application'));
    }

    public function updateStatus(Request $request, DealerApplication $application): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:new,reviewing,approved,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $application->update($validated);

        return back()->with('success', 'Dealer application status updated.');
    }

    public function destroy(DealerApplication $application): RedirectResponse
    {
        $application->delete();
        return redirect()->route('admin.dealer-applications.index')->with('success', 'Application deleted.');
    }
}
