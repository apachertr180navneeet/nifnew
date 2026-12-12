<?php

namespace Database\Seeders;

use App\Models\GalleryItem;
use App\Models\GallerySetting;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        if (GallerySetting::count() === 0) {
            GallerySetting::create([
                'slug' => 'gallery',
                'meta_title' => 'Gallery – NIF Global Ghatkopar',
                'meta_description' => 'A glimpse into life at NIF Global Ghatkopar — fashion shows, workshops, industry visits, exhibitions, campus life, and student achievements.',
                'meta_keywords' => 'NIF Global Gallery, Fashion Show Mumbai, Interior Design Workshops',
                'home_eyebrow' => 'GALLERY',
                'home_title' => 'A Glimpse Into Campus Life',
                'home_subtitle' => 'Experiential learning, creative exploration and vibrant student life— see what makes NIF Global, Ghatkopar a hub for design talent.',
                'home_btn_text' => 'View Full Gallery',
                'page_eyebrow' => 'GALLERY',
                'page_title' => 'A Glimpse into Life at NIF Global Ghatkopar',
                'page_subtitle' => 'Moments of creativity, learning and industry exposure — from fashion showcases and workshops to campus life and student achievements.',
                'page_hero_image' => 'images/gallery/gallery-hero-collage.png',
                'section_title' => 'Capturing Moments of Creativity at NIF Global, Ghatkopar',
                'section_subtitle' => 'A visual journey through our campus — showcasing student work, fashion shows, expert workshops, industry interactions, events and everyday learning experiences.',
            ]);
        }

        if (GalleryItem::count() === 0) {
            $items = [
                // Home slider highlights
                ['category' => 'fashion', 'title' => 'Student Design Showcase', 'subtitle' => 'Fashion & Events', 'image_path' => 'images/gallery/gallery-01.jpg', 'show_on_home' => true],
                ['category' => 'fashion', 'title' => 'Traditional Styling Showcase', 'subtitle' => 'Jewellery & Saree Styling', 'image_path' => 'images/gallery/gallery-03.jpg', 'show_on_home' => true],
                ['category' => 'fashion', 'title' => 'Designers & Models', 'subtitle' => 'Campus Showcase', 'image_path' => 'images/gallery/gallery-04.jpg', 'show_on_home' => true],
                ['category' => 'events', 'title' => 'Fashion Presentation', 'subtitle' => 'NIF Global Ghatkopar', 'image_path' => 'images/gallery/gallery-05.jpg', 'show_on_home' => true],
                ['category' => 'fashion', 'title' => 'Editorial Styling Shoot', 'subtitle' => 'Fashion Portfolio', 'image_path' => 'images/gallery/gallery-06.jpg', 'show_on_home' => true],
                ['category' => 'fashion', 'title' => 'Couture Gown Display', 'subtitle' => 'Student Creation', 'image_path' => 'images/gallery/gallery-07.jpg', 'show_on_home' => true],
                ['category' => 'fashion', 'title' => 'Fashion Students Portrait', 'subtitle' => 'Campus Life', 'image_path' => 'images/gallery/gallery-08.jpg', 'show_on_home' => true],
                ['category' => 'fashion', 'title' => 'Pearl & Kundan Bangles', 'subtitle' => 'Handcrafted Accessory', 'image_path' => 'images/gallery/gallery-09.jpg', 'show_on_home' => true],

                // Full Gallery items
                ['category' => 'fashion', 'title' => 'Fashion Portfolio', 'subtitle' => 'Student Design Showcase', 'image_path' => 'images/gallery/fashion-01.jpg'],
                ['category' => 'fashion', 'title' => 'Fashion Portfolio', 'subtitle' => 'Editorial Styling', 'image_path' => 'images/gallery/fashion-02.jpg'],
                ['category' => 'fashion', 'title' => 'Fashion Portfolio', 'subtitle' => 'Runway & Studio Shoot', 'image_path' => 'images/gallery/fashion-03.jpg'],
                ['category' => 'fashion', 'title' => 'Fashion Portfolio', 'subtitle' => 'Garment Construction', 'image_path' => 'images/gallery/fashion-04.jpg'],
                ['category' => 'fashion', 'title' => 'Jewellery Design', 'subtitle' => 'Handcrafted Ring Collection', 'image_path' => 'images/gallery/fashion-05.jpg'],
                ['category' => 'fashion', 'title' => 'Jewellery Design', 'subtitle' => 'Pearl & Kundan Choker', 'image_path' => 'images/gallery/fashion-06.jpg'],
                ['category' => 'fashion', 'title' => 'Jewellery Design', 'subtitle' => 'Bridal Jewellery Display', 'image_path' => 'images/gallery/fashion-07.jpg'],
                ['category' => 'fashion', 'title' => 'Jewellery Design', 'subtitle' => 'Traditional Choker Set', 'image_path' => 'images/gallery/fashion-08.jpg'],
                ['category' => 'fashion', 'title' => 'Jewellery Design', 'subtitle' => 'Layered Statement Set', 'image_path' => 'images/gallery/fashion-09.jpg'],
                ['category' => 'fashion', 'title' => 'Jewellery Design', 'subtitle' => 'Meenakari & Kundan Set', 'image_path' => 'images/gallery/fashion-10.jpg'],
                ['category' => 'fashion', 'title' => 'Accessory Design', 'subtitle' => 'Mirror-Work Bangles', 'image_path' => 'images/gallery/fashion-11.jpg'],
                ['category' => 'fashion', 'title' => 'Fashion Portfolio', 'subtitle' => 'Editorial Group Shoot', 'image_path' => 'images/gallery/fashion-12.jpg'],
                ['category' => 'fashion', 'title' => 'Fashion Portfolio', 'subtitle' => 'Contemporary Styling', 'image_path' => 'images/gallery/fashion-13.jpg'],
                ['category' => 'fashion', 'title' => 'Fashion Portfolio', 'subtitle' => 'Studio Portrait Series', 'image_path' => 'images/gallery/fashion-14.jpg'],
                ['category' => 'fashion', 'title' => 'Couture Design', 'subtitle' => 'Tulle Evening Gown', 'image_path' => 'images/gallery/fashion-15.jpg'],

                ['category' => 'workshops', 'title' => 'Design Workshop', 'subtitle' => '3D Model Presentation', 'image_path' => 'images/gallery/workshop-01.jpg'],
                ['category' => 'workshops', 'title' => 'Design Workshop', 'subtitle' => 'Hands-On Creation', 'image_path' => 'images/gallery/workshop-02.jpg'],
                ['category' => 'workshops', 'title' => 'Design Workshop', 'subtitle' => 'Interior Model Making', 'image_path' => 'images/gallery/workshop-03.jpg'],
                ['category' => 'workshops', 'title' => 'Design Workshop', 'subtitle' => 'Campus Group Showcase', 'image_path' => 'images/gallery/workshop-04.jpg'],
                ['category' => 'workshops', 'title' => 'Design Workshop', 'subtitle' => 'Studio Craft Session', 'image_path' => 'images/gallery/workshop-05.jpg'],
                ['category' => 'workshops', 'title' => 'Design Workshop', 'subtitle' => 'Creative Decor Lab', 'image_path' => 'images/gallery/workshop-06.jpg'],
                ['category' => 'workshops', 'title' => 'Design Workshop', 'subtitle' => 'Handcrafted Table Accent', 'image_path' => 'images/gallery/workshop-07.jpg'],

                ['category' => 'events', 'title' => 'Campus Events', 'subtitle' => 'Competition Judging', 'image_path' => 'images/gallery/event-01.jpg'],
                ['category' => 'events', 'title' => 'Festive Celebration', 'subtitle' => 'Rangoli Art Competition', 'image_path' => 'images/gallery/event-02.jpg'],
                ['category' => 'events', 'title' => 'Festive Celebration', 'subtitle' => 'Diya Painting Activity', 'image_path' => 'images/gallery/event-03.jpg'],
                ['category' => 'events', 'title' => 'Campus Events', 'subtitle' => 'Mehndi Art Showcase', 'image_path' => 'images/gallery/event-04.jpg'],
                ['category' => 'events', 'title' => 'Festive Celebration', 'subtitle' => 'Craft & Colour Session', 'image_path' => 'images/gallery/event-05.jpg'],
                ['category' => 'events', 'title' => 'Campus Events', 'subtitle' => 'Decorative Art Session', 'image_path' => 'images/gallery/event-06.jpg'],
                ['category' => 'events', 'title' => 'Campus Events', 'subtitle' => 'Student Art Activity', 'image_path' => 'images/gallery/event-07.jpg'],
                ['category' => 'events', 'title' => 'Festive Celebration', 'subtitle' => 'Campus Rangoli Showcase', 'image_path' => 'images/gallery/event-08.jpg'],
                ['category' => 'events', 'title' => 'Campus Events', 'subtitle' => 'Mehndi Competition', 'image_path' => 'images/gallery/event-09.jpg'],
                ['category' => 'events', 'title' => 'Festive Celebration', 'subtitle' => 'Traditional Art Showcase', 'image_path' => 'images/gallery/event-10.jpg'],

                ['category' => 'achievements', 'title' => 'Achievements', 'subtitle' => 'Khadi & Upcycling Recognition', 'image_path' => 'images/gallery/achievement-01.jpg'],
                ['category' => 'achievements', 'title' => 'Achievements', 'subtitle' => 'Bombay Couture Week Honour', 'image_path' => 'images/gallery/achievement-02.jpg'],
                ['category' => 'achievements', 'title' => 'Achievements', 'subtitle' => 'Bombay Couture Week Recognition', 'image_path' => 'images/gallery/achievement-03.jpg'],
            ];

            foreach ($items as $i => $item) {
                GalleryItem::create([
                    'category' => $item['category'],
                    'title' => $item['title'],
                    'subtitle' => $item['subtitle'],
                    'alt_text' => $item['title'].' – '.$item['subtitle'].' – NIF Global Ghatkopar',
                    'image_path' => $item['image_path'],
                    'show_on_home' => $item['show_on_home'] ?? false,
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]);
            }
        }
    }
}
