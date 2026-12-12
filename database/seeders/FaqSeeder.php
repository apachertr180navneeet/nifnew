<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        if (Faq::query()->exists()) {
            return;
        }

        $faqs = [
            [
                'question' => 'Is NIF Global Ghatkopar a recognised design institute in Mumbai?',
                'answer' => 'Yes. NIF Global Ghatkopar is part of the NIF Global network, approved by NSDC / Skill India and affiliated with Govt. of Maharashtra. The institute offers structured design education in Fashion and Interior Design. Our courses are designed to match industry requirements and prepare students for real-world careers.',
            ],
            [
                'question' => 'What design courses are offered at NIF Global, Ghatkopar?',
                'answer' => 'We offer Fashion Design, Interior Design and Design & Retail Management programmes — from 1-year foundation and diploma courses to B.Des, B.Voc and M.Voc degrees.',
            ],
            [
                'question' => 'Is NIF Global among the top design colleges in Mumbai?',
                'answer' => 'NIF Global is known for industry-focused learning, celebrity mentors, fashion week exposure and strong placement support, making it a preferred choice for design students in Mumbai.',
            ],
            [
                'question' => 'Where is NIF Global, Ghatkopar located?',
                'answer' => 'We are at Sanghvi Square, Ghatkopar West, Mumbai — 2 min walking distance from Ghatkopar West Metro and local train station.',
            ],
            [
                'question' => 'Who can apply for design courses in Mumbai at NIF Global?',
                'answer' => 'Students who have completed 10th or 12th (depending on the programme), graduates and working professionals with a passion for design can apply.',
            ],
            [
                'question' => 'Why choose NIF Global for design education in Mumbai?',
                'answer' => 'Hands-on learning, modern studios, industry mentors, fashion week exposure, flexible payment options and placement assistance.',
            ],
            [
                'question' => 'Is this the official website of NIF Global, Ghatkopar?',
                'answer' => 'Yes, this is the official website of NIF Global, Ghatkopar centre.',
            ],
        ];

        foreach ($faqs as $i => $faq) {
            Faq::create([
                'question' => $faq['question'],
                'answer' => $faq['answer'],
                'sort_order' => $i + 1,
                'is_active' => true,
            ]);
        }
    }
}
