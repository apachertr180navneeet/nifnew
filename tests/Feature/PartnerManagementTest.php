<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PartnerManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_view_and_update_partners_and_exposure_section(): void
    {
        $this->seed(\Database\Seeders\PartnerSeeder::class);
        $admin = $this->adminUser();

        $get = $this->actingAs($admin)->get('/admin/partners');
        $get->assertOk();
        $get->assertSee('Our Partners &amp; Associations', false);

        $response = $this->actingAs($admin)->put('/admin/partners', [
            'exposure_tagline' => 'Step onto global fashion runways',
            'exposure_lines' => "NEW YORK FASHION WEEK\nPARIS FASHION WEEK",
            'partners_heading' => 'Global Academic & Fashion Partners',
            'partner_titles' => ['NSDC', 'Dubai Fashion Week'],
            'partner_subtitles' => ['Skill India', 'International Showcase'],
        ]);

        $response->assertRedirect('/admin/partners');

        $this->assertDatabaseHas('partner_settings', [
            'exposure_tagline' => 'Step onto global fashion runways',
            'partners_heading' => 'Global Academic & Fashion Partners',
        ]);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('Step onto global fashion runways');
        $home->assertSee('Global Academic & Fashion Partners');
        $home->assertSee('Dubai Fashion Week');
        $home->assertSee('PARIS<br>FASHION<br>WEEK', false);
    }
}
