<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ContactAndSettingsTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_contact_form_saves_enquiry_in_database_and_admin_can_manage_it(): void
    {
        $response = $this->from('/contact')->post('/enquiries', [
            'source' => 'contact',
            'name' => 'Aarav Sharma',
            'email' => 'aarav@example.com',
            'phone' => '9876543210',
            'course' => 'Fashion Design',
            'message' => 'Interested in 2027 admission details.',
        ]);

        $response->assertRedirect('/contact#contactForm');
        $response->assertSessionHas('contact_success');

        $this->assertDatabaseHas('enquiries', [
            'source' => 'contact',
            'name' => 'Aarav Sharma',
            'email' => 'aarav@example.com',
            'phone' => '9876543210',
            'course' => 'Fashion Design',
            'status' => 'new',
        ]);

        $enquiry = Enquiry::firstOrFail();
        $admin = $this->adminUser();

        $index = $this->actingAs($admin)->get('/admin/enquiries');
        $index->assertOk();
        $index->assertSee('Aarav Sharma');

        $statusUpdate = $this->actingAs($admin)->patch('/admin/enquiries/'.$enquiry->id.'/status', [
            'status' => 'contacted',
        ]);
        $statusUpdate->assertRedirect('/admin/enquiries');
        $this->assertDatabaseHas('enquiries', [
            'id' => $enquiry->id,
            'status' => 'contacted',
        ]);

        $delete = $this->actingAs($admin)->delete('/admin/enquiries/'.$enquiry->id);
        $delete->assertRedirect('/admin/enquiries');
        $this->assertDatabaseMissing('enquiries', ['id' => $enquiry->id]);
    }

    public function test_admin_can_update_contact_details_and_contact_seo_in_settings(): void
    {
        $admin = $this->adminUser();

        $response = $this->actingAs($admin)->put('/admin/settings', [
            'stat1_value' => '970+',
            'stat1_label' => 'Students',
            'stat2_value' => '94%',
            'stat2_label' => 'Placement',
            'stat3_value' => '97%',
            'stat3_label' => 'Satisfaction',
            'home_meta_title' => 'NIF Global Ghatkopar Home',
            'home_meta_description' => 'Home SEO description.',
            'home_meta_keywords' => 'nif global',
            'contact_address' => 'New Campus Address, Ghatkopar West, Mumbai 400086',
            'contact_phone_1' => '+91 9999-8888-77',
            'contact_phone_2' => '+91 8888-7777-66',
            'contact_email' => 'admissions@nifghatkopar.com',
            'contact_hours' => 'Mon - Sat, 10:00 AM - 7:00 PM',
            'contact_map_url' => 'https://maps.google.com/maps?q=Ghatkopar&output=embed',
            'contact_slug' => 'contact-nif-ghatkopar',
            'contact_meta_title' => 'Contact NIF Global Ghatkopar | Admissions',
            'contact_meta_description' => 'Updated contact SEO description.',
            'contact_meta_keywords' => 'contact nif ghatkopar, fashion admission',
            'contact_eyebrow' => 'REACH US',
            'contact_title' => 'Visit Our <em>Campus</em>',
            'contact_subtitle' => 'Updated contact hero subtitle.',
            'active_tab' => 'contact-seo',
        ]);

        $response->assertRedirect('/admin/settings?tab=contact-seo');

        $this->assertDatabaseHas('site_settings', [
            'key' => 'contact_email',
            'value' => 'admissions@nifghatkopar.com',
        ]);
        $this->assertDatabaseHas('site_settings', [
            'key' => 'contact_slug',
            'value' => 'contact-nif-ghatkopar',
        ]);

        $contactPage = $this->get(route('contact'));
        $contactPage->assertOk();
        $contactPage->assertSee('Contact NIF Global Ghatkopar | Admissions', false);
        $contactPage->assertSee('admissions@nifghatkopar.com', false);
        $contactPage->assertSee('+91 9999-8888-77', false);
        $contactPage->assertSee('New Campus Address, Ghatkopar West, Mumbai 400086', false);
    }

    public function test_admin_can_upload_dynamic_logo_and_favicon_in_settings(): void
    {
        $admin = $this->adminUser();

        $response = $this->actingAs($admin)->put('/admin/settings', [
            'stat1_value' => '970+',
            'stat1_label' => 'Students',
            'stat2_value' => '94%',
            'stat2_label' => 'Placement',
            'stat3_value' => '97%',
            'stat3_label' => 'Satisfaction',
            'home_meta_title' => 'NIF Global Ghatkopar Home',
            'home_meta_description' => 'Home SEO description.',
            'site_logo_file' => UploadedFile::fake()->image('brand-logo.png', 300, 100),
            'site_favicon_file' => UploadedFile::fake()->image('brand-favicon.png', 64, 64),
            'active_tab' => 'general',
        ]);

        $response->assertRedirect('/admin/settings?tab=general');

        $logoPath = SiteSetting::where('key', 'site_logo')->value('value');
        $faviconPath = SiteSetting::where('key', 'site_favicon')->value('value');

        $this->assertNotNull($logoPath);
        $this->assertNotNull($faviconPath);
        $this->assertTrue(File::exists(public_path($logoPath)));
        $this->assertTrue(File::exists(public_path($faviconPath)));

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee($logoPath, false);
        $home->assertSee($faviconPath, false);

        $landing = $this->get('/landing');
        $landing->assertOk();
        $landing->assertSee($logoPath, false);
        $landing->assertSee($faviconPath, false);

        File::delete(public_path($logoPath));
        File::delete(public_path($faviconPath));
    }
}
