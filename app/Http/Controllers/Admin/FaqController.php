<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::orderBy('sort_order')->orderBy('id')->get();
        $settings = SiteSetting::allAsArray();

        return view('admin.faqs.index', compact('faqs', 'settings'));
    }

    public function updateSection(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'faq_eyebrow' => ['required', 'string', 'max:100'],
            'faq_heading' => ['required', 'string', 'max:255'],
            'faq_subtitle' => ['required', 'string', 'max:500'],
        ]);

        SiteSetting::setMany($data);

        return redirect()
            ->route('admin.faqs.index', ['tab' => 'content'])
            ->with('status', 'FAQ section heading updated successfully.');
    }

    public function create(): View
    {
        $faq = new Faq([
            'sort_order' => ((int) Faq::max('sort_order')) + 1,
            'is_active' => true,
        ]);

        return view('admin.faqs.form', compact('faq'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        Faq::create([
            'question' => $data['question'],
            'answer' => $data['answer'],
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.faqs.index', ['tab' => 'items'])
            ->with('status', 'FAQ added successfully.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $faq->update([
            'question' => $data['question'],
            'answer' => $data['answer'],
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.faqs.index', ['tab' => 'items'])
            ->with('status', 'FAQ updated successfully.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('admin.faqs.index', ['tab' => 'items'])
            ->with('status', 'FAQ deleted successfully.');
    }
}
