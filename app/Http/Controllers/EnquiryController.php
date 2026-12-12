<?php

namespace App\Http\Controllers;

use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function store(Request $request): RedirectResponse|JsonResponse
    {
        $data = $request->validate([
            'source' => ['nullable', 'string', 'max:40'],
            'name' => ['required', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['required', 'string', 'max:40'],
            'course' => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
        ]);

        Enquiry::create([
            'source' => $data['source'] ?? 'contact',
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'course' => $data['course'] ?? null,
            'message' => $data['message'] ?? null,
            'status' => 'new',
        ]);

        $successMessage = 'Thank you! Our admissions counsellor will contact you shortly.';

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => $successMessage,
            ]);
        }

        return redirect()
            ->to(url()->previous() . '#contactForm')
            ->with('contact_success', $successMessage);
    }
}
