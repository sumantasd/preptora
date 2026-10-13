<?php

namespace App\Http\Controllers;

use App\Models\DealerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DealerController extends Controller
{
    public function index(): View
    {
        return view('frontend.dealer');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:120',
            'business_name' => 'required|string|max:150',
            'mobile' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'required|email|max:150',
            'city' => 'required|string|max:80',
            'state' => 'required|string|max:80',
            'business_type' => 'required|string|max:80',
            'current_brands' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:1000',
        ], [
            'mobile.regex' => 'Please enter a valid 10-digit Indian mobile number.',
        ]);

        $validated['ip_address'] = $request->ip();
        $validated['status'] = 'new';

        DealerApplication::create($validated);

        return redirect()->route('dealer.index')->with(
            'success',
            'Thank you for your dealership enquiry! Our business expansion team will review your application and contact you within 2 business days.'
        );
    }
}
