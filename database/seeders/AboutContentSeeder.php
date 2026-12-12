<?php

namespace Database\Seeders;

use App\Models\AboutContent;
use App\Models\AboutDirector;
use Illuminate\Database\Seeder;

class AboutContentSeeder extends Seeder
{
    public function run(): void
    {
        if (AboutContent::count() === 0) {
            AboutContent::create([
                'slug' => 'about',
                'meta_title' => 'About Us – NIF Global Ghatkopar',
                'meta_description' => 'About NIF Global Ghatkopar – Premier Institute for Fashion & Interior Design in Mumbai. Explore our journey, directors message, mission, vision, and industry collaborations.',

                'home_eyebrow' => 'ABOUT NIF GLOBAL, MUMBAI GHATKOPAR',
                'home_title' => 'Best Fashion & Interior Design Institute in Mumbai',
                'home_lead' => 'A premier design institute in Mumbai, Ghatkopar, empowering creative minds with industry-driven learning, expert mentorship and global exposure in Fashion and Interior Design.',
                'home_caption' => 'With Shri. Bhagat Singh Koshiyari (Governor of Maharashtra)',
                'home_award_image' => 'images/about-award.jpg',
                'home_gov_image' => 'images/about-governor.jpg',
                'home_item1_title' => 'Industry-Driven Curriculum',
                'home_item1_desc' => 'Learn by doing with real-world projects',
                'home_item2_title' => 'Expert Mentorship',
                'home_item2_desc' => 'Guidance from renowned industry leaders',
                'home_item3_title' => 'Global Exposure',
                'home_item3_desc' => 'Showcases, workshops & international platforms',
                'home_item4_title' => 'Modern Design Infrastructure',
                'home_item4_desc' => 'Well-equipped studios and creative spaces',
                'home_cta_text' => 'Know More About Us',

                'page_eyebrow' => 'ABOUT US',
                'page_title' => 'About NIF Global Ghatkopar',
                'page_subtitle' => 'Premier Institute for Fashion & Interior Design in Mumbai',
                'page_description' => 'At NIF Global Ghatkopar, we believe in shaping creative talent for the ever-evolving world of design. We offer industry-relevant education in Fashion Design, Interior Design and Design Management, combining creativity, practical learning and global exposure to build successful careers.',
                'page_cta_text' => 'Our Programmes',
                'page_cta_url' => '/programmes',
                'page_hero_image' => 'images/about-page/about-group.jpg',

                'journey_title' => 'Our Journey',
                'journey_subtitle' => 'A legacy of design education, growing with the industry.',
                'journey_items' => [
                    ['year' => '2003', 'text' => 'Foundation of NIF Global Ghatkopar'],
                    ['year' => '2010', 'text' => 'Expansion of design programmes in Fashion & Interior Design'],
                    ['year' => '2016', 'text' => 'Industry collaborations and global exposure initiatives'],
                    ['year' => '2020', 'text' => 'Strengthened placements and student success stories'],
                    ['year' => 'Today', 'text' => 'Continuing to empower future design leaders'],
                ],

                'mv_title' => 'Our Mission & Vision',
                'mv_image' => 'images/about-page/mission-vision-session.jpg',
                'mission_title' => 'Mission',
                'mission_text' => 'To nurture well-trained and industry-conscious talent and present a highly skilled professional resource to meet the industry’s need in fashion, interior design and design management.',
                'vision_title' => 'Vision',
                'vision_text' => 'To emerge as a top institute in the area of professional education in fashion, interior design and design management through industry exposure and creative learning.',

                'diversity_title' => 'Diversity of Programmes',
                'diversity_text' => 'We offer a diverse range of design programmes tailored to meet industry demands, from foundational to advanced levels, in Fashion Design, Interior Design and Design Management.',
                'diversity_image' => 'images/why-choose/sketch-gown.jpg',

                'collab_title' => 'Our Mission, Vision & Industry Collaborations',
                'collab_points' => [
                    'Collaborations and exposure to leading national and international design platforms.',
                    'Opportunities for students to participate in fashion events, design shows and industry projects.',
                    'Regular workshops, masterclasses and guest sessions by industry experts.',
                    'A strong network that connects learning with real-world industry experiences.',
                ],
            ]);
        }

        if (AboutDirector::count() === 0) {
            $directors = [
                [
                    'name' => 'Ashok Daryani',
                    'role' => 'Director',
                    'bio' => 'We are one of the few fashion & interior design institutes in India to have been organised, with a global outlook.',
                    'image_path' => 'images/about-page/director-1.webp',
                    'sort_order' => 1,
                ],
                [
                    'name' => 'Rittika Singh',
                    'role' => 'Director',
                    'bio' => 'NIF Ghatkopar is not only a leading academic institution for fashion and interior design but also an incubator of new ideas, creative thinking and entrepreneurial talent.',
                    'image_path' => 'images/about-page/director-2.webp',
                    'sort_order' => 2,
                ],
                [
                    'name' => 'Raghvendra Singh',
                    'role' => 'Director',
                    'bio' => 'NIF Ghatkopar has a proven academic track record of shaping skilled professionals, many of whom have made a mark in leading fashion & interior organisations.',
                    'image_path' => 'images/about-page/director-3.webp',
                    'sort_order' => 3,
                ],
            ];

            foreach ($directors as $director) {
                AboutDirector::create($director + ['is_active' => true]);
            }
        }
    }
}
