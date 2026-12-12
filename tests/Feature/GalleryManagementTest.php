<?php

namespace Tests\Feature;

use App\Models\GalleryItem;
use App\Models\GallerySetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class GalleryManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_update_gallery_settings_and_seo(): void
    {
        $this->seed(\Database\Seeders\GallerySeeder::class);

        $response = $this->actingAs($this->adminUser())->put('/admin/gallery', [
            'slug' => 'campus-gallery-mumbai',
            'meta_title' => 'Campus Gallery Mumbai | NIF Global Ghatkopar',
            'meta_description' => 'Updated gallery SEO description for NIF Global Ghatkopar.',
            'meta_keywords' => 'nif gallery, fashion showcase mumbai',
            'home_eyebrow' => 'OUR SHOWCASE',
            'home_title' => 'Life Inside <em>NIF Campus</em>',
            'home_subtitle' => 'Updated home gallery subtitle.',
            'home_btn_text' => 'See All Photos',
            'page_eyebrow' => 'CAMPUS GALLERY',
            'page_title' => 'Moments at <em>NIF Global</em>',
            'page_subtitle' => 'Updated gallery hero subtitle.',
            'section_title' => 'Student Creations &amp; <em>Events</em>',
            'section_subtitle' => 'Updated gallery section subtitle.',
            'active_tab' => 'seo',
        ]);

        $response->assertRedirect('/admin/gallery?tab=seo');

        $this->assertDatabaseHas('gallery_settings', [
            'slug' => 'campus-gallery-mumbai',
            'meta_title' => 'Campus Gallery Mumbai | NIF Global Ghatkopar',
            'home_btn_text' => 'See All Photos',
        ]);

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('OUR SHOWCASE', false);
        $home->assertSee('See All Photos', false);
    }

    public function test_admin_can_create_update_and_delete_gallery_item(): void
    {
        $this->seed(\Database\Seeders\GallerySeeder::class);
        $admin = $this->adminUser();

        $createResponse = $this->actingAs($admin)->post('/admin/gallery/items', [
            'category' => 'fashion',
            'title' => 'Runway Finale 2027',
            'subtitle' => 'Student Collection',
            'alt_text' => 'Runway Finale 2027 photo',
            'sort_order' => 99,
            'show_on_home' => '1',
            'is_active' => '1',
            'image_file' => UploadedFile::fake()->image('runway.jpg', 800, 600),
        ]);

        $createResponse->assertRedirect('/admin/gallery?tab=items');

        $item = GalleryItem::where('title', 'Runway Finale 2027')->first();
        $this->assertNotNull($item);
        $this->assertTrue($item->show_on_home);
        $this->assertTrue(File::exists(public_path($item->image_path)));

        $galleryPage = $this->get(route('gallery'));
        $galleryPage->assertOk();
        $galleryPage->assertSee('Runway Finale 2027');

        $homePage = $this->get('/');
        $homePage->assertOk();
        $homePage->assertSee('Runway Finale 2027 photo');

        $updateResponse = $this->actingAs($admin)->put('/admin/gallery/items/'.$item->id, [
            'category' => 'events',
            'title' => 'Runway Finale Updated',
            'subtitle' => 'Annual Showcase',
            'alt_text' => 'Runway Finale Updated alt',
            'sort_order' => 100,
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect('/admin/gallery?tab=items');
        $this->assertDatabaseHas('gallery_items', [
            'id' => $item->id,
            'category' => 'events',
            'title' => 'Runway Finale Updated',
            'show_on_home' => false,
        ]);

        $imagePath = $item->fresh()->image_path;
        $deleteResponse = $this->actingAs($admin)->delete('/admin/gallery/items/'.$item->id);
        $deleteResponse->assertRedirect('/admin/gallery?tab=items');
        $this->assertDatabaseMissing('gallery_items', ['id' => $item->id]);
        $this->assertFalse(File::exists(public_path($imagePath)));
    }
}
