<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', 'all');
        $query = Enquiry::query()->latest();

        if (in_array($status, ['new', 'contacted', 'closed'], true)) {
            $query->where('status', $status);
        } else {
            $status = 'all';
        }

        $enquiries = $query->get();

        return view('admin.enquiries.index', compact('enquiries', 'status'));
    }

    public function updateStatus(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'contacted', 'closed'])],
        ]);

        $enquiry->update(['status' => $data['status']]);

        return redirect()
            ->route('admin.enquiries.index', $request->only('status_filter'))
            ->with('status', 'Enquiry status updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()
            ->route('admin.enquiries.index')
            ->with('status', 'Enquiry deleted successfully.');
    }
}
