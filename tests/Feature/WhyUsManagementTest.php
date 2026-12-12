<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WhyUsHighlight;
use App\Models\WhyUsSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WhyUsManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_why_us_page_render_dynamic_content_and_seo(): void
    {
        WhyUsSetting::create([
            'slug' => 'why-us',
            'meta_title' => 'Dynamic Why Us SEO',
            'meta_description' => 'Dynamic Why Us SEO description.',
            'meta_keywords' => 'why us, nif global',
            'home_eyebrow' => 'WHY CHOOSE',
            'home_title' => 'Dynamic Home Why Choose Title',
            'home_lead' => 'Dynamic home why choose lead.',
            'home_cta_text' => 'More Reasons',
            'home_cta_url' => '/contact',
            'home_cards' => [
                ['title' => 'Dynamic Card One', 'desc' => 'Dynamic card one desc.'],
            ],
            'page_eyebrow' => 'WHY US',
            'page_title' => 'Dynamic Why Us Page Title',
            'page_subtitle' => 'Dynamic subtitle.',
            'page_cta_text' => 'Programmes',
            'page_cta_url' => '/programmes',
            'highlights_heading' => 'Key Highlights',
            'stats_heading' => 'Real World Stats',
            'stats_items' => [['value' => '25+', 'label' => 'Years']],
            'faqs' => [['q' => 'Dynamic FAQ?', 'a' => 'Dynamic Answer.']],
        ]);

        WhyUsHighlight::create([
            'title' => 'Dynamic Highlight',
            'description' => 'Highlight description.',
            'image_path' => 'images/about-award.jpg',
            'icon_key' => 'award',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Dynamic Home Why Choose Title')
            ->assertSee('Dynamic Card One');

        $this->get(route('why-us'))
            ->assertOk()
            ->assertSee('Dynamic Why Us SEO', false)
            ->assertSee('Dynamic Why Us Page Title')
            ->assertSee('Dynamic Highlight')
            ->assertSee('Dynamic FAQ?');
    }

    public function test_admin_can_manage_why_us_settings_and_highlights(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.why-us.edit'))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.why-us.update'), [
                'slug' => 'why-nif-global',
                'meta_title' => 'Updated Why Us SEO',
                'meta_description' => 'Updated Why Us Desc',
                'meta_keywords' => 'why nif, mumbai',
                'home_eyebrow' => 'WHY',
                'home_title' => 'Updated Home Why Choose',
                'home_lead' => 'Updated Lead',
                'home_cta_text' => 'Explore',
                'home_cta_url' => '/contact',
                'home_card_titles' => ['Card A'],
                'home_card_descs' => ['Desc A'],
                'page_eyebrow' => 'WHY US',
                'page_title' => 'Updated Page Title',
                'page_subtitle' => 'Updated Sub',
                'page_cta_text' => 'Programmes',
                'page_cta_url' => '/programmes',
                'highlights_heading' => 'Highlights',
                'stats_heading' => 'Stats',
                'stat_values' => ['30+'],
                'stat_labels' => ['Years'],
                'faq_questions' => ['Q?'],
                'faq_answers' => ['A.'],
            ])
            ->assertRedirect(route('admin.why-us.edit'));

        $this->assertDatabaseHas('why_us_settings', [
            'slug' => 'why-nif-global',
            'meta_title' => 'Updated Why Us SEO',
            'home_title' => 'Updated Home Why Choose',
        ]);

        $highlight = WhyUsHighlight::create([
            'title' => 'Old Highlight',
            'description' => 'Old Desc',
            'image_path' => 'images/about-award.jpg',
            'icon_key' => 'award',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.why-us.highlights.edit', $highlight))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.why-us.highlights.update', $highlight), [
                'title' => 'New Highlight',
                'description' => 'New Desc',
                'icon_key' => 'fashion',
                'sort_order' => 2,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.why-us.edit'));

        $this->assertDatabaseHas('why_us_highlights', ['id' => $highlight->id, 'title' => 'New Highlight']);

        $this->actingAs($admin)
            ->delete(route('admin.why-us.highlights.destroy', $highlight))
            ->assertRedirect(route('admin.why-us.edit'));

        $this->assertDatabaseMissing('why_us_highlights', ['id' => $highlight->id]);
    }
}
