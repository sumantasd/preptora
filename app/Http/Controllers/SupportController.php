<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Product;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SupportController extends Controller
{
    public function index(): View
    {
        return view('frontend.support.index');
    }

    public function serviceRequest(): View
    {
        $chimneyProducts = Product::whereHas('category', function ($q) {
            $q->where('slug', 'kitchen-chimney');
        })->where('is_active', true)->get();

        $roProducts = Product::whereHas('category', function ($q) {
            $q->where('slug', 'ro-water-purifier');
        })->where('is_active', true)->get();

        return view('frontend.support.service-request', compact('chimneyProducts', 'roProducts'));
    }

    public function storeServiceRequest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'mobile' => ['required', 'string', 'regex:/^[6-9]\d{9}$/'],
            'email' => 'nullable|email|max:150',
            'product_category' => 'required|string|in:Kitchen Chimney,RO Water Purifier,Other Appliance',
            'model_number' => 'nullable|string|max:80',
            'purchase_date' => 'nullable|date',
            'address' => 'nullable|string|max:255',
            'city' => 'required|string|max:80',
            'pincode' => ['nullable', 'string', 'regex:/^\d{6}$/'],
            'issue_description' => 'required|string|max:1200',
        ], [
            'mobile.regex' => 'Please enter a valid 10-digit mobile number.',
            'pincode.regex' => 'Please enter a valid 6-digit postal pincode.',
        ]);

        // Generate unique ticket number
        $randomSeq = str_pad((string) mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        $ticket = 'PRP-SR-' . date('ym') . '-' . $randomSeq;
        while (ServiceRequest::where('ticket_number', $ticket)->exists()) {
            $randomSeq = str_pad((string) mt_rand(1000, 9999), 4, '0', STR_PAD_LEFT);
            $ticket = 'PRP-SR-' . date('ym') . '-' . $randomSeq;
        }

        $validated['ticket_number'] = $ticket;
        $validated['ip_address'] = $request->ip();
        $validated['status'] = 'new';

        ServiceRequest::create($validated);

        return redirect()->route('support.service-request')->with([
            'success' => 'Your service request has been logged successfully.',
            'ticket_number' => $ticket,
        ]);
    }

    public function warranty(): View
    {
        return view('frontend.support.warranty');
    }

    public function spareParts(): View
    {
        return view('frontend.support.spare-parts');
    }

    public function brochures(): View
    {
        $products = Product::where('is_active', true)
            ->with('category')
            ->orderBy('category_id')
            ->orderBy('display_order')
            ->get();

        return view('frontend.support.brochures', compact('products'));
    }

    public function faqs(): View
    {
        $faqs = Faq::where('is_active', true)
            ->orderBy('display_order')
            ->get()
            ->groupBy('category');

        return view('frontend.support.faqs', compact('faqs'));
    }

    public function privacyPolicy(): View
    {
        return view('frontend.legal.privacy');
    }

    public function termsConditions(): View
    {
        return view('frontend.legal.terms');
    }

    public function returnPolicy(): View
    {
        return view('frontend.legal.returns');
    }
}

