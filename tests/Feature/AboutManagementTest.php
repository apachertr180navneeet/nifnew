<?php

namespace Tests\Feature;

use App\Models\AboutContent;
use App\Models\AboutDirector;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_about_page_render_dynamic_content_and_seo(): void
    {
        AboutContent::create([
            'slug' => 'about',
            'meta_title' => 'SEO About Title – NIF Global',
            'meta_description' => 'SEO meta description for NIF Global Ghatkopar.',
            'home_eyebrow' => 'DYNAMIC HOME ABOUT',
            'home_title' => 'Dynamic Home About Title',
            'home_lead' => 'Dynamic home about lead copy.',
            'home_caption' => 'Dynamic Photo Caption',
            'home_item1_title' => 'Item One',
            'home_item1_desc' => 'Desc One',
            'home_item2_title' => 'Item Two',
            'home_item2_desc' => 'Desc Two',
            'home_item3_title' => 'Item Three',
            'home_item3_desc' => 'Desc Three',
            'home_item4_title' => 'Item Four',
            'home_item4_desc' => 'Desc Four',
            'home_cta_text' => 'Read About Us',
            'page_eyebrow' => 'ABOUT PAGE',
            'page_title' => 'Dynamic About Page Heading',
            'page_subtitle' => 'Dynamic Subtitle',
            'page_description' => 'Dynamic Page Description',
            'page_cta_text' => 'View Programmes',
            'page_cta_url' => '/programmes',
            'journey_title' => 'Dynamic Journey',
            'journey_subtitle' => 'Journey Subtitle',
            'journey_items' => [['year' => '2003', 'text' => 'Founded']],
            'mv_title' => 'Mission & Vision',
            'mission_title' => 'Mission',
            'mission_text' => 'Dynamic Mission Text',
            'vision_title' => 'Vision',
            'vision_text' => 'Dynamic Vision Text',
            'diversity_title' => 'Diversity',
            'diversity_text' => 'Dynamic Diversity Text',
            'collab_title' => 'Collaborations',
            'collab_points' => ['Global Fashion Platforms'],
        ]);

        AboutDirector::create([
            'name' => 'Test Director',
            'role' => 'Managing Director',
            'bio' => 'Director bio text.',
            'image_path' => 'images/about-page/director-1.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dynamic Home About Title')
            ->assertSee('Read About Us');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('SEO About Title – NIF Global', false)
            ->assertSee('SEO meta description for NIF Global Ghatkopar.', false)
            ->assertSee('Dynamic About Page Heading')
            ->assertSee('Test Director')
            ->assertSee('Global Fashion Platforms');
    }

    public function test_admin_can_update_about_seo_url_and_manage_directors(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.about.edit'))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.about.update'), [
                'slug' => 'About NIF Global!',
                'meta_title' => 'Updated SEO Title',
                'meta_description' => 'Updated SEO Description',
                'home_eyebrow' => 'Updated Eyebrow',
                'home_title' => 'Updated Home Title',
                'home_lead' => 'Updated Lead',
                'home_caption' => 'Updated Caption',
                'home_item1_title' => 'F1',
                'home_item1_desc' => 'D1',
                'home_item2_title' => 'F2',
                'home_item2_desc' => 'D2',
                'home_item3_title' => 'F3',
                'home_item3_desc' => 'D3',
                'home_item4_title' => 'F4',
                'home_item4_desc' => 'D4',
                'home_cta_text' => 'More About Us',
                'page_eyebrow' => 'ABOUT',
                'page_title' => 'Updated Page Title',
                'page_subtitle' => 'Updated Sub',
                'page_description' => 'Updated Desc',
                'page_cta_text' => 'Programmes',
                'page_cta_url' => '/programmes',
                'journey_title' => 'Our Journey',
                'journey_subtitle' => 'Growing',
                'journey_years' => ['2003'],
                'journey_texts' => ['Started'],
                'mv_title' => 'Mission & Vision',
                'mission_title' => 'Mission',
                'mission_text' => 'M Text',
                'vision_title' => 'Vision',
                'vision_text' => 'V Text',
                'diversity_title' => 'Diversity',
                'diversity_text' => 'Div Text',
                'collab_title' => 'Collab',
                'collab_points_text' => "Point 1\nPoint 2",
            ])
            ->assertRedirect(route('admin.about.edit'));

        $this->assertDatabaseHas('about_contents', [
            'slug' => 'about-nif-global',
            'meta_title' => 'Updated SEO Title',
            'home_title' => 'Updated Home Title',
        ]);

        $director = AboutDirector::create([
            'name' => 'Old Director',
            'role' => 'Director',
            'bio' => 'Old bio',
            'image_path' => 'images/about-page/director-1.webp',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.about.directors.edit', $director))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.about.directors.update', $director), [
                'name' => 'Updated Director',
                'role' => 'Co-Founder',
                'bio' => 'Updated bio',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.about.edit'));

        $this->assertDatabaseHas('about_directors', ['id' => $director->id, 'name' => 'Updated Director']);

        $this->actingAs($admin)
            ->delete(route('admin.about.directors.destroy', $director))
            ->assertRedirect(route('admin.about.edit'));

        $this->assertDatabaseMissing('about_directors', ['id' => $director->id]);
    }
}
