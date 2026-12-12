<?php

namespace Tests\Feature;

use App\Models\HeroSection;
use App\Models\HeroSlide;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HeroManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_dynamic_hero_content_settings_and_slides(): void
    {
        HeroSection::create([
            'eyebrow' => 'Dynamic Eyebrow',
            'heading' => 'Dynamic Hero Heading',
            'subtitle' => 'Dynamic Subtitle Copy',
            'primary_cta_text' => 'Apply Today',
            'primary_cta_url' => '#contact',
            'secondary_cta_text' => 'View Courses',
            'secondary_cta_url' => '#programmes',
            'stat1_value' => '970+',
            'stat1_label' => 'Students',
            'stat2_value' => '94%',
            'stat2_label' => 'Placement',
            'stat3_value' => '97%',
            'stat3_label' => 'Satisfaction',
        ]);

        SiteSetting::setMany([
            'stat1_value' => '1200+',
            'stat1_label' => 'Graduates',
            'stat2_value' => '98%',
            'stat2_label' => 'Placement',
            'stat3_value' => '99%',
            'stat3_label' => 'Rating',
        ]);

        HeroSlide::create([
            'name' => 'Test Mentor',
            'role' => 'Creative Director',
            'image_path' => 'images/mentors/manish-malhotra.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dynamic Hero Heading')
            ->assertSee('1200+')
            ->assertSee('Test Mentor');
    }

    public function test_admin_can_update_hero_content_settings_and_manage_slides(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->put(route('admin.hero.update'), [
                'eyebrow' => 'Updated Eyebrow',
                'heading' => 'Updated Heading',
                'subtitle' => 'Updated Subtitle',
                'primary_cta_text' => 'Join Now',
                'primary_cta_url' => '/contact',
                'secondary_cta_text' => 'Courses',
                'secondary_cta_url' => '/programmes',
            ])
            ->assertRedirect(route('admin.hero.edit'));

        $this->assertDatabaseHas('hero_sections', ['heading' => 'Updated Heading']);

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'stat1_value' => '1000+',
                'stat1_label' => 'Students',
                'stat2_value' => '95%',
                'stat2_label' => 'Placement',
                'stat3_value' => '98%',
                'stat3_label' => 'Satisfaction',
                'home_meta_title' => 'Custom Home SEO Title',
                'home_meta_description' => 'Custom Home SEO Description',
                'home_meta_keywords' => 'fashion, interior, mumbai',
            ])
            ->assertRedirect(route('admin.settings.edit'));

        $this->assertDatabaseHas('site_settings', ['key' => 'stat1_value', 'value' => '1000+']);
        $this->assertDatabaseHas('site_settings', ['key' => 'home_meta_title', 'value' => 'Custom Home SEO Title']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Custom Home SEO Title', false)
            ->assertSee('Custom Home SEO Description', false);

        $slide = HeroSlide::create([
            'name' => 'Old Name',
            'role' => 'Old Role',
            'image_path' => 'images/mentors/gauri-khan.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.hero.slides.create'))
            ->assertOk()
            ->assertSee('Create New Hero Slide');

        $this->actingAs($admin)
            ->get(route('admin.hero.slides.edit', $slide))
            ->assertOk()
            ->assertSee('Old Name');

        $this->actingAs($admin)
            ->put(route('admin.hero.slides.update', $slide), [
                'name' => 'New Name',
                'role' => 'New Role',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.hero.edit'));

        $this->assertDatabaseHas('hero_slides', ['id' => $slide->id, 'name' => 'New Name', 'sort_order' => 2]);

        $this->actingAs($admin)
            ->delete(route('admin.hero.slides.destroy', $slide))
            ->assertRedirect(route('admin.hero.edit'));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }
}
