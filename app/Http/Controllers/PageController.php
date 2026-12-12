<?php

namespace App\Http\Controllers;

use App\Models\AboutContent;
use App\Models\AboutDirector;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\GallerySetting;
use App\Models\HeroSection;
use App\Models\HeroSlide;
use App\Models\LandingSetting;
use App\Models\Mentor;
use App\Models\MentorSetting;
use App\Models\PartnerSetting;
use App\Models\ProgrammeCard;
use App\Models\ProgrammeCourse;
use App\Models\ProgrammeSetting;
use App\Models\ProgrammeSpecialisation;
use App\Models\WhyUsHighlight;
use App\Models\WhyUsSetting;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $hero = HeroSection::first();
        $about = AboutContent::first();
        $programmeSetting = ProgrammeSetting::first();
        $programmeCards = ProgrammeCard::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $programmeCourses = $this->formattedCoursesPayload();
        $whyUs = WhyUsSetting::first();
        $partnerSetting = PartnerSetting::first();
        $mentorSetting = MentorSetting::first();
        $mentors = Mentor::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $gallerySetting = GallerySetting::first();
        $homeGalleryItems = GalleryItem::where('is_active', true)
            ->where('show_on_home', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
        $heroSlides = HeroSlide::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (HeroSlide $slide) => [
                $slide->name,
                $slide->role,
                asset($slide->image_path),
            ])
            ->values();

        return view('home', compact('hero', 'about', 'programmeSetting', 'programmeCards', 'programmeCourses', 'whyUs', 'partnerSetting', 'mentorSetting', 'mentors', 'faqs', 'gallerySetting', 'homeGalleryItems', 'heroSlides'));
    }

    public function about(): View
    {
        $about = AboutContent::first();
        $directors = AboutDirector::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.about', compact('about', 'directors'));
    }

    public function programmes(): View
    {
        $programmeSetting = ProgrammeSetting::first();
        $programmeCards = ProgrammeCard::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $programmeCourses = $this->formattedCoursesPayload();

        return view('pages.programmes', compact('programmeSetting', 'programmeCards', 'programmeCourses'));
    }

    private function formattedCoursesPayload(): array
    {
        $courses = ProgrammeCourse::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $payload = ['f' => ['cert' => [], 'deg' => []], 'i' => ['cert' => [], 'deg' => []]];
        foreach ($courses as $course) {
            $catKey = $course->category === 'interior' ? 'i' : 'f';
            $grpKey = $course->group_type === 'degree' ? 'deg' : 'cert';
            $payload[$catKey][$grpKey][] = [$course->title, $course->eligibility];
        }

        return $payload;
    }

    public function fashionDesign(): View
    {
        $spec = ProgrammeSpecialisation::where('key', 'fashion')->first();
        if (! $spec) {
            return view('pages.fashion-design');
        }

        return view('pages.specialisation', compact('spec'));
    }

    public function interiorDesign(): View
    {
        $spec = ProgrammeSpecialisation::where('key', 'interior')->first();
        if (! $spec) {
            return view('pages.interior-design');
        }

        return view('pages.specialisation', compact('spec'));
    }

    public function whyUs(): View
    {
        $whyUs = WhyUsSetting::first();
        $highlights = WhyUsHighlight::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.why-us', compact('whyUs', 'highlights'));
    }

    public function gallery(): View
    {
        $gallerySetting = GallerySetting::first();
        $galleryItems = GalleryItem::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.gallery', compact('gallerySetting', 'galleryItems'));
    }

    public function blogs(): View
    {
        return view('pages.blogs');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function landing(): View
    {
        $landing = LandingSetting::first();
        $gallerySetting = GallerySetting::first();
        $galleryItems = GalleryItem::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->limit(14)
            ->get();

        return view('pages.landing', compact('landing', 'gallerySetting', 'galleryItems'));
    }
}
