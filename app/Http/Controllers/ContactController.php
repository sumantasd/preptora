<?php

namespace App\Http\Controllers;

use App\Models\CustomerEnquiry;
use App\Models\ProductCategory;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $categories = ProductCategory::where('is_active', true)->get();
        return view('frontend.contact', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'mobile' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:150',
            'product_category' => 'nullable|string|max:80',
            'product_model' => 'nullable|string|max:80',
            'product_name' => 'nullable|string|max:150',
            'city' => 'nullable|string|max:80',
            'message' => 'required|string|max:1000',
        ], [
            'mobile.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['status'] = 'new';

        CustomerEnquiry::create($validated);

        return redirect()->route('contact.index')->with(
            'success',
            'Thank you for contacting PREPTORA! Our product advisor will connect with you shortly.'
        );
    }

    public function submitQuickEnquiry(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'mobile' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:150',
            'product_category' => 'nullable|string|max:80',
            'product_model' => 'nullable|string|max:80',
            'product_name' => 'nullable|string|max:150',
            'city' => 'nullable|string|max:80',
            'message' => 'required|string|max:1000',
        ], [
            'mobile.regex' => 'Please enter a valid 10-digit mobile number.',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['status'] = 'new';

        $enquiry = CustomerEnquiry::create($validated);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your enquiry has been submitted. Our team will contact you shortly.',
                'id' => $enquiry->id,
            ]);
        }

        return back()->with('success', 'Your enquiry has been received. Our team will contact you shortly.');
    }

    public function newsletter(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:150',
        ]);

        CustomerEnquiry::create([
            'name' => 'Newsletter Subscriber',
            'mobile' => '9999999999',
            'email' => $validated['email'],
            'product_category' => 'Newsletter Subscription',
            'message' => 'Subscribed to PREPTORA newsletters and product launch updates.',
            'ip_address' => $request->ip(),
            'status' => 'new',
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for subscribing to PREPTORA updates!',
            ]);
        }

        return back()->with('success', 'Thank you for subscribing to PREPTORA updates!');
    }
}

