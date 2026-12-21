<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\ProgrammeCard;
use App\Models\SeoUrl;
use App\Models\User;
use App\Services\LlmsTxtService;
use App\Services\RobotsTxtService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class SeoManagementTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::factory()->create([
            'is_admin' => true,
        ]);
    }

    public function test_guest_cannot_access_admin_seo_pages(): void
    {
        $this->get('/admin/seo')->assertRedirect('/admin/login');
        $this->get('/admin/seo/sitemap')->assertRedirect('/admin/login');
        $this->get('/admin/seo/robots')->assertRedirect('/admin/login');
        $this->get('/admin/seo/urls')->assertRedirect('/admin/login');
        $this->get('/admin/seo/settings')->assertRedirect('/admin/login');
    }

    public function test_new_course_and_blog_publish_unpublish_automatically_update_sitemap(): void
    {
        $this->seed(\Database\Seeders\SeoSeeder::class);

        // 1. Add a new programme card with a custom internal URL -> appears in sitemap
        ProgrammeCard::create([
            'title' => 'Jewellery Design',
            'icon_key' => 'fashion',
            'description' => 'Learn luxury jewellery design.',
            'image_path' => 'images/nif-img-06.jpg',
            'link_url' => '/jewellery-design-course',
            'sort_order' => 10,
            'is_active' => true,
        ]);

        $xml = $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->getContent();

        $this->assertStringContainsString('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', $xml);
        $this->assertStringContainsString('/jewellery-design-course</loc>', $xml);

        // 2. Publish a new blog -> URL automatically appears
        $blog = Blog::create([
            'title' => 'AI in Fashion Design',
            'slug' => 'ai-in-fashion-design',
            'category' => 'fashion',
            'category_label' => 'FASHION DESIGN',
            'excerpt' => 'How AI tools help fashion designers.',
            'content' => '<p>Article body</p>',
            'image_path' => 'images/nif-img-26.jpg',
            'published_at' => '2026-12-19',
            'is_active' => true,
        ]);

        $xmlWithBlog = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('/blogs/ai-in-fashion-design</loc>', $xmlWithBlog);

        // 3. Unpublish blog -> URL disappears
        $blog->update(['is_active' => false]);
        $xmlAfterUnpublish = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringNotContainsString('/blogs/ai-in-fashion-design</loc>', $xmlAfterUnpublish);
    }

    public function test_admin_can_exclude_url_and_change_canonical_and_regenerate_sitemap(): void
    {
        $this->seed(\Database\Seeders\SeoSeeder::class);
        $admin = $this->adminUser();

        $aboutUrl = SeoUrl::where('path', '/about')->firstOrFail();

        // 4. Exclude /about from sitemap
        $this->actingAs($admin)->put('/admin/seo/urls/'.$aboutUrl->id, [
            'priority' => '0.8',
            'changefreq' => 'weekly',
            'is_indexable' => '1',
            // include_in_sitemap omitted => false
        ])->assertRedirect();

        $xmlExcluded = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringNotContainsString('/about</loc>', $xmlExcluded);

        // 5. Re-include with custom canonical URL -> sitemap & page reflect canonical
        $customCanonical = 'https://nifglobalghatkopar.com/about-nif-mumbai';
        $this->actingAs($admin)->put('/admin/seo/urls/'.$aboutUrl->id, [
            'canonical_url' => $customCanonical,
            'priority' => '0.9',
            'changefreq' => 'daily',
            'include_in_sitemap' => '1',
            'is_indexable' => '1',
        ])->assertRedirect();

        $xmlCanonical = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('<loc>'.$customCanonical.'</loc>', $xmlCanonical);

        $this->get('/about')
            ->assertOk()
            ->assertSee('<link rel="canonical" href="'.$customCanonical.'">', false);

        // 7. Manual regenerate logs audit entry and produces valid XML
        $this->actingAs($admin)->post('/admin/seo/sitemap/regenerate')->assertRedirect();
        $this->assertDatabaseHas('seo_activity_logs', [
            'action' => 'sitemap_regenerated',
        ]);

        // 8. Clear cache -> sitemap remains valid
        Cache::flush();
        $xmlAfterCacheClear = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringContainsString('<loc>'.$customCanonical.'</loc>', $xmlAfterCacheClear);
        $this->assertStringNotContainsString('/admin', $xmlAfterCacheClear);
    }

    public function test_admin_can_edit_and_restore_robots_txt_safely(): void
    {
        $admin = $this->adminUser();
        $robotsPath = public_path('robots.txt');
        $originalDiskContent = File::exists($robotsPath) ? File::get($robotsPath) : null;

        try {
            // Safety validation prevents blocking entire site
            $this->actingAs($admin)->put('/admin/seo/robots', [
                'content' => "User-agent: *\nDisallow: /\n",
                'include_sitemap' => '0',
            ])->assertSessionHasErrors('content');

            // 6. Edit robots.txt from admin -> /robots.txt reflects changes
            $custom = "User-agent: *\nDisallow: /admin/\nDisallow: /private/\nAllow: /\n";
            $this->actingAs($admin)->put('/admin/seo/robots', [
                'content' => $custom,
                'include_sitemap' => '1',
            ])->assertRedirect('/admin/seo/robots');

            $robotsRes = $this->get('/robots.txt')
                ->assertOk()
                ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');

            $this->assertStringContainsString('Disallow: /private/', $robotsRes->getContent());
            $this->assertStringContainsString('Sitemap:', $robotsRes->getContent());
            $this->assertStringContainsString('Disallow: /private/', File::get($robotsPath));

            // Clear cache -> /robots.txt still serves saved DB content
            Cache::flush();
            $this->assertStringContainsString('Disallow: /private/', $this->get('/robots.txt')->assertOk()->getContent());

            // Restore default
            $this->actingAs($admin)->post('/admin/seo/robots/restore')->assertRedirect('/admin/seo/robots');
            $this->assertStringNotContainsString('Disallow: /private/', $this->get('/robots.txt')->assertOk()->getContent());
        } finally {
            if ($originalDiskContent !== null) {
                File::put($robotsPath, $originalDiskContent);
            }
            app(RobotsTxtService::class)->getSetting();
        }
    }

    public function test_admin_can_manage_and_publish_llms_txt(): void
    {
        $admin = $this->adminUser();
        $llmsPath = public_path('llms.txt');
        $originalDiskContent = File::exists($llmsPath) ? File::get($llmsPath) : null;

        try {
            $this->get('/admin/seo/llms')->assertRedirect('/admin/login');

            $this->actingAs($admin)->get('/admin/seo/llms')->assertOk();

            $customLlms = "# NIF Global Ghatkopar\n\n> Custom LLM summary for admissions.\n";
            $this->actingAs($admin)->put('/admin/seo/llms', [
                'content' => $customLlms,
                'is_active' => '1',
            ])->assertRedirect('/admin/seo/llms');

            $res = $this->get('/llms.txt')
                ->assertOk()
                ->assertHeader('Content-Type', 'text/plain; charset=UTF-8');

            $this->assertStringContainsString('Custom LLM summary for admissions.', $res->getContent());
            $this->assertStringContainsString('Custom LLM summary for admissions.', File::get($llmsPath));

            Cache::flush();
            $this->assertStringContainsString('Custom LLM summary for admissions.', $this->get('/llms.txt')->assertOk()->getContent());

            // Disable -> 404 and physical file removed
            $this->actingAs($admin)->put('/admin/seo/llms', [
                'content' => $customLlms,
            ])->assertRedirect('/admin/seo/llms');
            $this->get('/llms.txt')->assertNotFound();
            $this->assertFalse(File::exists($llmsPath));

            // Restore default -> 200 OK
            $this->actingAs($admin)->post('/admin/seo/llms/restore')->assertRedirect('/admin/seo/llms');
            $this->assertStringContainsString('# NIF Global Ghatkopar', $this->get('/llms.txt')->assertOk()->getContent());
        } finally {
            if ($originalDiskContent !== null) {
                File::put($llmsPath, $originalDiskContent);
            } elseif (File::exists($llmsPath)) {
                File::delete($llmsPath);
            }
            app(LlmsTxtService::class)->getSetting();
        }
    }
}
