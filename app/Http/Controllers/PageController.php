<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('home');
    }

    public function about(): View
    {
        return view('pages.about');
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

    public function exposure(): View
    {
        return view('pages.exposure');
    }

    public function mentors(): View
    {
        return view('pages.mentors');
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
}
