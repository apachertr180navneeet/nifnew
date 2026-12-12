<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_create_edit_delete_faqs_and_update_section_header(): void
    {
        $this->seed(\Database\Seeders\FaqSeeder::class);
        $admin = $this->adminUser();

        $sectionRes = $this->actingAs($admin)->put('/admin/faqs/section', [
            'faq_eyebrow' => 'COMMON QUESTIONS',
            'faq_heading' => 'Admissions <em>FAQs</em>',
            'faq_subtitle' => 'Updated FAQ section subtitle.',
        ]);
        $sectionRes->assertRedirect('/admin/faqs?tab=content');

        $createPage = $this->actingAs($admin)->get('/admin/faqs/create');
        $createPage->assertOk();

        $createRes = $this->actingAs($admin)->post('/admin/faqs', [
            'question' => 'Is hostel accommodation available?',
            'answer' => 'Our team assists students with nearby verified PG and hostel options.',
            'sort_order' => 20,
            'is_active' => '1',
        ]);
        $createRes->assertRedirect('/admin/faqs?tab=items');

        $faq = Faq::where('question', 'Is hostel accommodation available?')->firstOrFail();

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('COMMON QUESTIONS');
        $home->assertSee('Is hostel accommodation available?');

        $editPage = $this->actingAs($admin)->get('/admin/faqs/'.$faq->id.'/edit');
        $editPage->assertOk();

        $updateRes = $this->actingAs($admin)->put('/admin/faqs/'.$faq->id, [
            'question' => 'Is hostel facility available near campus?',
            'answer' => 'Updated hostel assistance answer.',
            'sort_order' => 21,
            'is_active' => '1',
        ]);
        $updateRes->assertRedirect('/admin/faqs?tab=items');
        $this->assertDatabaseHas('faqs', [
            'id' => $faq->id,
            'question' => 'Is hostel facility available near campus?',
        ]);

        $deleteRes = $this->actingAs($admin)->delete('/admin/faqs/'.$faq->id);
        $deleteRes->assertRedirect('/admin/faqs?tab=items');
        $this->assertDatabaseMissing('faqs', ['id' => $faq->id]);
    }
}
