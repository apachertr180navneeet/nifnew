<?php

namespace Tests\Feature;

use App\Models\Mentor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class MentorManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_update_mentor_section_content_and_manage_mentors(): void
    {
        $this->seed(\Database\Seeders\MentorSeeder::class);
        $admin = $this->adminUser();

        $contentRes = $this->actingAs($admin)->put('/admin/mentors', [
            'eyebrow' => 'OUR MENTOR PANEL',
            'heading' => 'Guided By <em>Design Icons</em>',
            'description' => 'Updated mentors description.',
            'highlight_1' => 'Top Designers',
            'highlight_2' => 'Real Guidance',
            'highlight_3' => 'Global Stage',
            'cta_text' => 'Explore Mentors',
            'cta_url' => '#mentor-portraits',
        ]);

        $contentRes->assertRedirect('/admin/mentors?tab=content');
        $this->assertDatabaseHas('mentor_settings', [
            'eyebrow' => 'OUR MENTOR PANEL',
            'cta_text' => 'Explore Mentors',
        ]);

        $createRes = $this->actingAs($admin)->post('/admin/mentors', [
            'name' => 'Sabyasachi Mukherjee',
            'role' => 'Master Couturier',
            'sort_order' => 10,
            'is_active' => '1',
            'image_file' => UploadedFile::fake()->image('mentor.jpg', 400, 500),
        ]);

        $createRes->assertRedirect('/admin/mentors?tab=mentors');

        $mentor = Mentor::where('name', 'Sabyasachi Mukherjee')->firstOrFail();
        $this->assertTrue(File::exists(public_path($mentor->image_path)));

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('OUR MENTOR PANEL');
        $home->assertSee('Sabyasachi Mukherjee');

        $updateRes = $this->actingAs($admin)->put('/admin/mentors/'.$mentor->id, [
            'name' => 'Sabyasachi Updated',
            'role' => 'Couture Legend',
            'sort_order' => 11,
            'is_active' => '1',
        ]);
        $updateRes->assertRedirect('/admin/mentors?tab=mentors');
        $this->assertDatabaseHas('mentors', [
            'id' => $mentor->id,
            'name' => 'Sabyasachi Updated',
        ]);

        $imagePath = $mentor->fresh()->image_path;
        $deleteRes = $this->actingAs($admin)->delete('/admin/mentors/'.$mentor->id);
        $deleteRes->assertRedirect('/admin/mentors?tab=mentors');
        $this->assertDatabaseMissing('mentors', ['id' => $mentor->id]);
        $this->assertFalse(File::exists(public_path($imagePath)));
    }
}
