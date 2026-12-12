<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class BlogManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_admin_can_create_edit_delete_blogs_and_update_seo_settings(): void
    {
        $this->seed(\Database\Seeders\BlogSeeder::class);
        $admin = $this->adminUser();

        $settingsRes = $this->actingAs($admin)->put('/admin/blogs/settings', [
            'slug' => 'design-journal-mumbai',
            'meta_title' => 'Design Journal Mumbai | NIF Global',
            'meta_description' => 'Updated blog listing SEO description.',
            'meta_keywords' => 'design blog, fashion mumbai',
            'home_eyebrow' => 'OUR JOURNAL',
            'home_title' => 'Fresh Design <em>Stories</em>',
            'home_subtitle' => 'Updated home blog subtitle.',
            'home_btn_text' => 'Read All Posts',
            'page_eyebrow' => 'JOURNAL',
            'page_title' => 'Design <em>Insights</em>',
            'page_subtitle' => 'Updated hero subtitle.',
        ]);
        $settingsRes->assertRedirect('/admin/blogs?tab=seo');

        $createPage = $this->actingAs($admin)->get('/admin/blogs/create');
        $createPage->assertOk();
        $createPage->assertSee('ckeditor.js', false);

        $createRes = $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'Sustainable Fashion Trends 2027',
            'slug' => 'sustainable-fashion-trends-2027',
            'category' => 'fashion',
            'category_label' => 'FASHION DESIGN',
            'excerpt' => 'How eco-friendly textiles are shaping modern fashion.',
            'content' => '<h2>Eco Couture</h2><p>Rich CKEditor article content here.</p>',
            'published_at' => '2026-12-12',
            'sort_order' => 1,
            'show_on_home' => '1',
            'is_active' => '1',
            'meta_title' => 'Sustainable Fashion Trends 2027 SEO',
            'meta_description' => 'SEO description for sustainable fashion article.',
            'meta_keywords' => 'sustainable fashion, eco couture',
            'image_file' => UploadedFile::fake()->image('blog-cover.jpg', 800, 500),
        ]);
        $createRes->assertRedirect('/admin/blogs?tab=posts');

        $blog = Blog::where('slug', 'sustainable-fashion-trends-2027')->firstOrFail();
        $this->assertTrue(File::exists(public_path($blog->image_path)));

        $home = $this->get('/');
        $home->assertOk();
        $home->assertSee('OUR JOURNAL');
        $home->assertSee('Sustainable Fashion Trends 2027');

        $list = $this->get(route('blogs'));
        $list->assertOk();
        $list->assertSee('Sustainable Fashion Trends 2027');

        $detail = $this->get(route('blogs.show', $blog->slug));
        $detail->assertOk();
        $detail->assertSee('Sustainable Fashion Trends 2027 SEO');
        $detail->assertSee('Rich CKEditor article content here.');

        $editPage = $this->actingAs($admin)->get('/admin/blogs/'.$blog->id.'/edit');
        $editPage->assertOk();
        $editPage->assertSee('ckeditor.js', false);

        $updateRes = $this->actingAs($admin)->put('/admin/blogs/'.$blog->id, [
            'title' => 'Sustainable Fashion Updated',
            'slug' => 'sustainable-fashion-trends-2027',
            'category' => 'fashion',
            'category_label' => 'FASHION DESIGN',
            'excerpt' => 'Updated excerpt.',
            'content' => '<p>Updated CKEditor body.</p>',
            'sort_order' => 2,
            'is_active' => '1',
        ]);
        $updateRes->assertRedirect('/admin/blogs?tab=posts');
        $this->assertDatabaseHas('blogs', [
            'id' => $blog->id,
            'title' => 'Sustainable Fashion Updated',
        ]);

        $imagePath = $blog->fresh()->image_path;
        $deleteRes = $this->actingAs($admin)->delete('/admin/blogs/'.$blog->id);
        $deleteRes->assertRedirect('/admin/blogs?tab=posts');
        $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
        $this->assertFalse(File::exists(public_path($imagePath)));
    }
}
