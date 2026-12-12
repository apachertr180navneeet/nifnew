<?php

namespace Database\Seeders;

use App\Models\ProgrammeSpecialisation;
use Illuminate\Database\Seeder;

class ProgrammeSpecialisationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'key' => 'fashion',
                'menu_label' => 'Best Fashion Design Institute in Mumbai – NIF Global',
                'slug' => 'best-fashion-design-institute-in-mumbai',
                'meta_title' => 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar',
                'meta_description' => 'Best Fashion Design Institute in Mumbai – NIF Global Ghatkopar. Certificate, Diploma, B.Des, B.Voc & M.Voc Fashion Design courses with celebrity mentorship.',
                'hero_image' => 'images/programmes/NIF_Fashion_Design_1920x500.jpg.jpeg',
                'main_heading' => 'Best Fashion Design Institute in Mumbai',
                'banner_heading' => 'Fashion Design Courses Tailored for Creativity & Industry Needs',
                'banner_text' => 'At NIF Global Ghatkopar, we offer industry-relevant Fashion Design programmes that blend creative exploration with practical learning. Our curriculum is designed to nurture original thinking, build technical expertise and prepare students for diverse career opportunities in the fashion industry.',
                'banner_image' => 'images/why-choose/designer-desk.jpg',
                'sub_heading' => 'Our Curriculum | Practical Learning | Real-World Projects',
                'pathways' => [
                    ['label' => '4 Years B.Des', 'bold' => 'in Fashion Design'],
                    ['label' => '3 Years BVoc', 'bold' => 'in Fashion Design'],
                    ['label' => '4 Years Super Specialization', 'bold' => 'in Fashion Design'],
                    ['label' => '3 Years Specialization Certificate', 'bold' => 'in Fashion Design'],
                    ['label' => '2 Years Advanced Certificate', 'bold' => 'in Fashion Design'],
                    ['label' => '1 Year Foundation Certificate', 'bold' => 'in Fashion Design'],
                ],
                'cert_heading' => 'International Certification Programs',
                'cert_cards' => [
                    ['title' => 'One-Year Foundation Program', 'desc' => 'Build a strong base in fashion design, textiles and garment construction.', 'image' => 'images/programmes/cert-1yr-embroidery.jpg'],
                    ['title' => 'Two-Years Advanced Program', 'desc' => 'Deepen your design skills with specialized learning and industry projects.', 'image' => 'images/why-choose/sketch-gown.jpg'],
                    ['title' => '3 Years Specialization Certificate', 'desc' => 'A comprehensive program with advanced training, internships and a final collection.', 'image' => 'images/programmes/cert-3yr-sewing.jpg'],
                    ['title' => 'Eight Semester 4 Years Super Specialization', 'desc' => 'An industry-aligned program for in-depth creative, technical and professional development.', 'image' => 'images/why-choose/designer-mannequin.jpg'],
                ],
                'faqs' => [
                    ['q' => 'What kind of fashion events can students participate in?', 'a' => 'Our students get exclusive opportunities to participate in prestigious events such as Lakmé Fashion Week, London Fashion Week, New York Fashion Week and Dubai Fashion Week. These platforms allow students to present their designs, network with professionals, and gain real-world industry exposure.'],
                    ['q' => 'Are your courses government-recognised?', 'a' => 'Yes. All our programmes are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra, alongside NIF Global and London School of Trends (LST) certifications.'],
                    ['q' => 'Do you offer flexible learning options?', 'a' => 'Yes, we offer 1-year certificate, 3-year B.Voc, 4-year B.Des, and 2-year M.Voc pathways with easy EMI and 0% interest fee plans.'],
                    ['q' => 'What support do students receive for job placements?', 'a' => 'Our placement cell provides portfolio curation, resume-building, mock interviews, live internships, and direct recruiter connections.'],
                    ['q' => "How convenient is the institute's location for daily commuting?", 'a' => 'Located at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro and local train station for effortless daily commuting.'],
                ],
            ],
            [
                'key' => 'interior',
                'menu_label' => 'Interior Design Institute in Mumbai – NIF Global',
                'slug' => 'interior-design-institute-in-mumbai',
                'meta_title' => 'Best Interior Design Institute in Mumbai – NIF Global Ghatkopar',
                'meta_description' => 'Best Interior Design Institute in Mumbai – NIF Global Ghatkopar. Certificate, Diploma, B.Des, B.Voc & M.Voc Interior Design courses with practical studio training.',
                'hero_image' => 'images/programmes/NIF_Interior_Design_1920x500.jpg.jpeg',
                'main_heading' => 'Best Interior Design Institute in Mumbai',
                'banner_heading' => 'Interior Design Courses Tailored for Creativity & Industry Needs',
                'banner_text' => 'At NIF Global Ghatkopar, we offer industry-relevant Interior Design programmes that blend spatial aesthetics with practical engineering. Our curriculum covers AutoCAD, 3D visualization, lighting, material sourcing, and live site execution for residential and commercial spaces.',
                'banner_image' => 'images/programmes/interior-studio-drafting.jpg',
                'sub_heading' => 'Our Curriculum | Practical Learning | Real-World Projects',
                'pathways' => [
                    ['label' => '4 Years B.Des', 'bold' => 'in Interior Design'],
                    ['label' => '3 Years BVoc', 'bold' => 'in Interior Design'],
                    ['label' => '4 Years Super Specialization', 'bold' => 'in Interior Design'],
                    ['label' => '3 Years Specialization Certificate', 'bold' => 'in Interior Design'],
                    ['label' => '2 Years Advanced Certificate', 'bold' => 'in Interior Design'],
                    ['label' => '1 Year Foundation Certificate', 'bold' => 'in Interior Design'],
                ],
                'cert_heading' => 'International Certification Programs',
                'cert_cards' => [
                    ['title' => 'One-Year Foundation Program', 'desc' => 'Build a strong base in spatial planning, drafting, colour theory and interior materials.', 'image' => 'images/programmes/interior-studio-drafting.jpg'],
                    ['title' => 'Two-Years Advanced Program', 'desc' => 'Deepen your skills with AutoCAD, 3D rendering, lighting design and live studio projects.', 'image' => 'images/nif-img-07.jpg'],
                    ['title' => '3 Years Specialization Certificate', 'desc' => 'Comprehensive residential and commercial design training with internships and client briefs.', 'image' => 'images/nif-img-08.jpg'],
                    ['title' => 'Eight Semester 4 Years Super Specialization', 'desc' => 'An industry-aligned program for in-depth architectural, technical and professional mastery.', 'image' => 'images/why-choose/designer-desk.jpg'],
                ],
                'faqs' => [
                    ['q' => 'What software and technical skills are taught in Interior Design?', 'a' => 'Students master architectural drafting, AutoCAD, 3ds Max, SketchUp, and V-Ray rendering alongside hands-on material workshops.'],
                    ['q' => 'Are your Interior Design courses government-recognised?', 'a' => 'Yes. All our programmes are approved by NSDC / Skill India and affiliated with Govt. of Maharashtra, alongside NIF Global and London School of Trends (LST) certifications.'],
                    ['q' => 'Do students get live site visits and practical exposure?', 'a' => 'Yes. Regular site visits, vendor & material market tours, and real client studio simulations are built into every semester.'],
                    ['q' => 'What support do students receive for job placements?', 'a' => 'Our placement cell provides portfolio curation, resume-building, mock interviews, architecture firm internships, and direct recruiter connections.'],
                    ['q' => "How convenient is the institute's location for daily commuting?", 'a' => 'Located at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro and local train station for effortless daily commuting.'],
                ],
            ],
        ];

        foreach ($items as $item) {
            ProgrammeSpecialisation::updateOrCreate(['key' => $item['key']], $item);
        }
    }
}
