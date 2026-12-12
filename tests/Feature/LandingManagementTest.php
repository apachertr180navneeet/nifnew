<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_landing_enquiry_json_submission_saves_to_database(): void
    {
        $this->seed(\Database\Seeders\LandingSeeder::class);

        $response = $this->postJson('/enquiries', [
            'source' => 'landing',
            'name' => 'Riya Patel',
            'email' => 'riya@example.com',
            'phone' => '9876501234',
            'course' => 'Interior Design',
        ]);

        $response->assertOk()
            ->assertJson(['ok' => true]);

        $this->assertDatabaseHas('enquiries', [
            'source' => 'landing',
            'name' => 'Riya Patel',
            'email' => 'riya@example.com',
            'phone' => '9876501234',
            'course' => 'Interior Design',
            'status' => 'new',
        ]);
    }

    public function test_admin_can_update_landing_sections_and_seo(): void
    {
        $this->seed(\Database\Seeders\LandingSeeder::class);
        $admin = $this->adminUser();

        $response = $this->actingAs($admin)->put('/admin/landing', [
            'slug' => 'admissions-2027-mumbai',
            'meta_title' => 'Admissions 2027 | NIF Global Ghatkopar',
            'meta_description' => 'Updated landing SEO description.',
            'meta_keywords' => 'nif admissions, fashion course mumbai',
            'call_number' => '+91 9111222333',
            'hero_eyebrow' => 'ADMISSIONS OPEN 2027',
            'hero_title' => 'Shape Your<br>Design Future',
            'hero_subtitle' => 'Updated landing hero subtitle.',
            'hero_btn_text' => 'View Courses →',
            'hero_btn_url' => '#lp-programmes',
            'form_title' => 'Apply Now 2027',
            'popup_enabled' => '1',
            'exposure_tagline' => 'Global Fashion Exposure',
            'exposure_lines' => "NEW YORK FASHION WEEK\nDUBAI FASHION WEEK",
            'partners_heading' => 'Trusted Academic Partners',
            'partner_titles' => ['NSDC', 'LST'],
            'partner_subtitles' => ['Skill India', 'London School of Trends'],
            'highlights_lines' => "100% Placement Support\nStudio Workshops",
            'programmes_heading' => 'Design <em>Programmes</em>',
            'programmes_subtitle' => 'Updated landing programmes subtitle.',
            'prog_titles' => ['Fashion Design B.Des', 'Interior Design B.Voc'],
            'prog_durations' => ['4 Years', '3 Years'],
            'prog_urls' => ['/programmes', '/programmes'],
            'mentors_eyebrow' => 'MENTORS',
            'mentors_heading' => 'Guided by <em>Legends</em>',
            'mentors_subtitle' => 'Updated mentors subtitle.',
            'mentor_names' => ['Manish Malhotra'],
            'mentor_roles' => ['(Couturier)'],
            'mentor_images' => ['images/mentors/manish-malhotra.jpg'],
            'active_tab' => 'seo',
        ]);

        $response->assertRedirect('/admin/landing?tab=seo');

        $this->assertDatabaseHas('landing_settings', [
            'slug' => 'admissions-2027-mumbai',
            'call_number' => '+91 9111222333',
            'form_title' => 'Apply Now 2027',
        ]);

        $page = $this->get(route('landing'));
        $page->assertOk();
        $page->assertSee('Admissions 2027 | NIF Global Ghatkopar', false);
        $page->assertSee('+91 9111222333', false);
        $page->assertSee('Apply Now 2027', false);
        $page->assertSee('Fashion Design B.Des', false);
        $page->assertSee('100% Placement Support', false);
    }
}
