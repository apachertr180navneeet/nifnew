<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use App\Models\MentorSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MentorController extends Controller
{
    public function edit(): View
    {
        $mentorSetting = MentorSetting::first();
        $mentors = Mentor::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.mentors.edit', compact('mentorSetting', 'mentors'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['required', 'string', 'max:100'],
            'heading' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:1000'],
            'highlight_1' => ['required', 'string', 'max:100'],
            'highlight_2' => ['required', 'string', 'max:100'],
            'highlight_3' => ['required', 'string', 'max:100'],
            'cta_text' => ['required', 'string', 'max:100'],
            'cta_url' => ['required', 'string', 'max:255'],
        ]);

        $mentorSetting = MentorSetting::first();
        if ($mentorSetting) {
            $mentorSetting->update($data);
        } else {
            MentorSetting::create($data);
        }

        return redirect()
            ->route('admin.mentors.edit', ['tab' => 'content'])
            ->with('status', 'Mentors section content updated successfully.');
    }

    public function create(): View
    {
        $mentor = new Mentor([
            'sort_order' => ((int) Mentor::max('sort_order')) + 1,
            'is_active' => true,
        ]);

        return view('admin.mentors.form', compact('mentor'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:200'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'image_file' => ['required', 'image', 'max:4096'],
        ]);

        $imagePath = $this->storeUploadedImage($request->file('image_file'), null);

        Mentor::create([
            'name' => $data['name'],
            'role' => $data['role'],
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('admin.mentors.edit', ['tab' => 'mentors'])
            ->with('status', 'Mentor added successfully.');
    }

    public function editMentor(Mentor $mentor): View
    {
        return view('admin.mentors.form', compact('mentor'));
    }

    public function updateMentor(Request $request, Mentor $mentor): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'role' => ['required', 'string', 'max:200'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $imagePath = $mentor->image_path;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storeUploadedImage($request->file('image_file'), $mentor->image_path);
        }

        $mentor->update([
            'name' => $data['name'],
            'role' => $data['role'],
            'image_path' => $imagePath,
            'sort_order' => $data['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('admin.mentors.edit', ['tab' => 'mentors'])
            ->with('status', 'Mentor updated successfully.');
    }

    public function destroyMentor(Mentor $mentor): RedirectResponse
    {
        $this->deleteUploadedFile($mentor->image_path);
        $mentor->delete();

        return redirect()
            ->route('admin.mentors.edit', ['tab' => 'mentors'])
            ->with('status', 'Mentor deleted successfully.');
    }

    private function storeUploadedImage(UploadedFile $file, ?string $oldPath): string
    {
        $dir = public_path('uploads/mentors');
        if (! File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true);
        }

        $this->deleteUploadedFile($oldPath);

        $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'mentor-'.time().'-'.Str::random(6).'.'.$ext;
        $file->move($dir, $filename);

        return 'uploads/mentors/'.$filename;
    }

    private function deleteUploadedFile(?string $path): void
    {
        if ($path && Str::startsWith($path, 'uploads/mentors/')) {
            $full = public_path($path);
            if (File::exists($full)) {
                File::delete($full);
            }
        }
    }
}
