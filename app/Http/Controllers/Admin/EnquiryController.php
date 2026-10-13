<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomerEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $query = CustomerEnquiry::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('mobile', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%")
                  ->orWhere('product_model', 'like', "%{$s}%");
            });
        }

        $enquiries = $query->paginate(15)->withQueryString();

        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function show(CustomerEnquiry $enquiry): View
    {
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function updateStatus(Request $request, CustomerEnquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => 'required|string|in:new,contacted,in_progress,resolved',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $enquiry->update($validated);

        return back()->with('success', 'Enquiry status and notes updated.');
    }

    public function destroy(CustomerEnquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted.');
    }
}
