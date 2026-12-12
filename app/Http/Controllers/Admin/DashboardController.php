<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $modules = [
            [
                'title' => 'Enquiries & Leads',
                'description' => 'Home, Contact aur Landing page forms ki enquiries manage karein.',
                'status' => 'Next Step',
                'active' => false,
            ],
            [
                'title' => 'Programmes',
                'description' => 'Certificate & Degree courses aur eligibility table update karein.',
                'status' => 'Planned',
                'active' => false,
            ],
            [
                'title' => 'Mentors & Testimonials',
                'description' => 'Celebrity mentors aur student testimonials manage karein.',
                'status' => 'Planned',
                'active' => false,
            ],
            [
                'title' => 'Gallery & Blogs',
                'description' => 'Campus gallery photos aur blog articles publish karein.',
                'status' => 'Planned',
                'active' => false,
            ],
        ];

        return view('admin.dashboard', compact('modules'));
    }
}
