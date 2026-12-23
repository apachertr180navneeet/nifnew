<?php

namespace Tests\Feature;

use App\Models\ProgrammeCard;
use App\Models\ProgrammeCourse;
use App\Models\ProgrammeSetting;
use App\Models\ProgrammeSpecialisation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgrammeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_programmes_pages_render_dynamic_programmes_and_seo(): void
    {
        ProgrammeSetting::create([
            'slug' => 'programmes',
            'meta_title' => 'SEO Programmes – NIF Global',
            'meta_description' => 'Dynamic programmes SEO description.',
            'home_eyebrow' => 'Explore Our',
            'home_heading' => 'Dynamic Programmes Heading',
            'home_subtitle' => 'Dynamic programmes subtitle.',
            'home_cta_text' => 'Explore All',
            'home_cta_url' => '#programme-details',
            'detail_title' => 'Programmes In Detail',
            'note_bold' => 'NSDC Approved',
            'note_text' => 'NIF Certificates',
            'page_breadcrumb' => 'Programmes',
            'page_heading' => 'Dynamic Page Heading',
            'page_subtitle' => 'Dynamic page subtitle.',
            'page_cards_eyebrow' => 'Specialisations',
            'page_cards_heading' => 'Choose Path',
            'cta_heading' => 'Need Help?',
            'cta_text' => 'Talk to us.',
            'cta_btn_text' => 'Book Now',
            'cta_btn_url' => '/contact',
        ]);

        ProgrammeCard::create([
            'title' => 'Dynamic Fashion Card',
            'description' => 'Fashion card description.',
            'image_path' => 'images/nif-img-06.jpg',
            'link_url' => '#programme-details',
            'tag' => 'Fashion',
            'icon_key' => 'fashion',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        ProgrammeCourse::create([
            'category' => 'fashion',
            'group_type' => 'certificate',
            'title' => 'Dynamic B.Des Course',
            'eligibility' => 'Class 12th',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dynamic Programmes Heading')
            ->assertSee('Dynamic Fashion Card')
            ->assertSee('Dynamic B.Des Course');

        $this->get(route('programmes'))
            ->assertOk()
            ->assertSee('SEO Programmes – NIF Global', false)
            ->assertSee('Dynamic Page Heading')
            ->assertSee('Dynamic Fashion Card')
            ->assertSee('Dynamic B.Des Course');
    }

    public function test_admin_can_manage_programme_settings_cards_and_courses(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.programmes.edit'))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.programmes.update'), [
                'slug' => 'Design Courses!',
                'meta_title' => 'Updated Programmes SEO',
                'meta_description' => 'Updated Programmes Description',
                'home_eyebrow' => 'Explore',
                'home_heading' => 'Updated Programmes',
                'home_subtitle' => 'Updated subtitle',
                'home_cta_text' => 'View All',
                'home_cta_url' => '#programme-details',
                'detail_title' => 'Details',
                'note_bold' => 'Approved',
                'note_text' => 'Certificates',
                'page_breadcrumb' => 'Courses',
                'page_heading' => 'Updated Page Heading',
                'page_subtitle' => 'Updated page sub',
                'page_cards_eyebrow' => 'Paths',
                'page_cards_heading' => 'Pick Course',
                'cta_heading' => 'Help?',
                'cta_text' => 'Contact us',
                'cta_btn_text' => 'Apply',
                'cta_btn_url' => '/contact',
            ])
            ->assertRedirect(route('admin.programmes.edit'));

        $this->assertDatabaseHas('programme_settings', [
            'slug' => 'design-courses',
            'meta_title' => 'Updated Programmes SEO',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.programmes.courses.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->post(route('admin.programmes.courses.store'), [
                'category' => 'interior',
                'group_type' => 'degree',
                'title' => '3 Years B.Voc Interior',
                'eligibility' => 'Class 12th',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.programmes.edit'));

        $course = ProgrammeCourse::first();
        $this->assertNotNull($course);

        $this->actingAs($admin)
            ->put(route('admin.programmes.courses.update', $course), [
                'category' => 'interior',
                'group_type' => 'degree',
                'title' => '4 Years B.Des Interior',
                'eligibility' => 'Class 12th',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.programmes.edit'));

        $this->assertDatabaseHas('programme_courses', ['id' => $course->id, 'title' => '4 Years B.Des Interior']);

        $this->actingAs($admin)
            ->delete(route('admin.programmes.courses.destroy', $course))
            ->assertRedirect(route('admin.programmes.edit'));

        $this->assertDatabaseMissing('programme_courses', ['id' => $course->id]);

        $spec = ProgrammeSpecialisation::create([
            'key' => 'fashion',
            'menu_label' => 'Old Fashion Menu',
            'slug' => 'best-fashion-design-institute-in-mumbai',
            'meta_title' => 'Old Meta',
            'meta_description' => 'Old Desc',
            'hero_image' => 'images/programmes/NIF_Fashion_Design_1920x500.jpg.jpeg',
            'main_heading' => 'Fashion Institute',
            'banner_heading' => 'Banner Head',
            'banner_text' => 'Banner Text',
            'banner_image' => 'images/why-choose/designer-desk.jpg',
            'sub_heading' => 'Sub Head',
            'pathways' => [['label' => '4 Years', 'bold' => 'B.Des']],
            'cert_heading' => 'Certs',
            'cert_cards' => [['title' => '1 Yr', 'desc' => 'Desc', 'image' => 'images/nif-img-06.jpg']],
            'faqs' => [['q' => 'Q1?', 'a' => 'A1.']],
        ]);

        $this->actingAs($admin)
            ->get(route('admin.programmes.specialisations.edit', $spec))
            ->assertOk()
            ->assertSee('Old Fashion Menu');

        $this->actingAs($admin)
            ->put(route('admin.programmes.specialisations.update', $spec), [
                'menu_label' => 'New Fashion Menu Label',
                'slug' => 'fashion-design-mumbai',
                'meta_title' => 'New Fashion SEO Title',
                'meta_description' => 'New Fashion SEO Desc',
                'main_heading' => 'New Fashion Heading',
                'banner_heading' => 'New Banner',
                'banner_text' => 'New Banner Text',
                'sub_heading' => 'New Sub',
                'cert_heading' => 'New Certs',
                'pathway_labels' => ['4 Years'],
                'pathway_bolds' => ['B.Des Fashion'],
                'faq_questions' => ['Is it recognised?'],
                'faq_answers' => ['Yes, NSDC approved.'],
            ])
            ->assertRedirect(route('admin.programmes.specialisations.edit', $spec));

        $this->assertDatabaseHas('programme_specialisations', [
            'id' => $spec->id,
            'menu_label' => 'New Fashion Menu Label',
            'slug' => 'fashion-design-mumbai',
        ]);
    }

    public function test_interior_design_page_renders_seo_aeo_geo_structure_and_admission_link(): void
    {
        $response = $this->get('/interior-design-institute-in-mumbai');
        $response->assertOk();

        $html = $response->getContent();
        $this->assertStringContainsString('<html lang="en-IN">', $html);
        $this->assertStringContainsString('<title>Interior Design Institute in Mumbai | Courses in Ghatkopar</title>', $html);
        $this->assertStringContainsString('<meta name="robots" content="index, follow">', $html);
        $this->assertStringContainsString('<meta property="og:image"', $html);
        $this->assertSame(1, substr_count($html, '<h1>'));
        $this->assertStringContainsString('<caption>Interior design courses at NIF Global Ghatkopar</caption>', $html);
        $this->assertStringContainsString('<address class="id-address">', $html);
        $this->assertStringContainsString('<script type="application/ld+json">', $html);
        $this->assertStringContainsString('"@type":"FAQPage"', str_replace(["\n", ' '], '', $html));

        $this->get('/admission-2027')->assertOk();
    }
}
