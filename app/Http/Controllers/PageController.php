<?php

namespace App\Http\Controllers;

use App\Models\AboutContent;
use App\Models\AboutDirector;
use App\Models\HeroSection;
use App\Models\HeroSlide;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $hero = HeroSection::first();
        $about = AboutContent::first();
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

        return view('home', compact('hero', 'about', 'heroSlides'));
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
        return view('pages.programmes');
    }

    public function fashionDesign(): View
    {
        return view('pages.fashion-design');
    }

    public function interiorDesign(): View
    {
        return view('pages.interior-design');
    }

    public function whyUs(): View
    {
        return view('pages.why-us');
    }

    public function gallery(): View
    {
        return view('pages.gallery');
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
        return view('pages.landing');
    }
}
