<?php

use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BlogController as AdminBlogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EnquiryController as AdminEnquiryController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\HeroController as AdminHeroController;
use App\Http\Controllers\Admin\LandingController as AdminLandingController;
use App\Http\Controllers\Admin\MentorController as AdminMentorController;
use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\ProgrammeController as AdminProgrammeController;
use App\Http\Controllers\Admin\SeoManagementController as AdminSeoManagementController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\WhyUsController as AdminWhyUsController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SeoPublicController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\AboutContent;
use App\Models\BlogSetting;
use App\Models\GallerySetting;
use App\Models\LandingSetting;
use App\Models\ProgrammeSetting;
use App\Models\ProgrammeSpecialisation;
use App\Models\SiteSetting;
use App\Models\WhyUsSetting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

$aboutSlug = 'about';
$programmesSlug = 'programmes';
$fashionSlug = 'best-fashion-design-institute-in-mumbai';
$interiorSlug = 'interior-design-institute-in-mumbai';
$whyUsSlug = 'why-us';
$gallerySlug = 'gallery';
$blogsSlug = 'blogs';
$contactSlug = 'contact';
$landingSlug = 'landing';
try {
    if (Schema::hasTable('about_contents')) {
        $aboutSlug = AboutContent::query()->value('slug') ?: 'about';
    }
    if (Schema::hasTable('programme_settings')) {
        $programmesSlug = ProgrammeSetting::query()->value('slug') ?: 'programmes';
    }
    if (Schema::hasTable('programme_specialisations')) {
        $specSlugs = ProgrammeSpecialisation::query()->pluck('slug', 'key');
        $fashionSlug = $specSlugs['fashion'] ?? $fashionSlug;
        $interiorSlug = $specSlugs['interior'] ?? $interiorSlug;
    }
    if (Schema::hasTable('why_us_settings')) {
        $whyUsSlug = WhyUsSetting::query()->value('slug') ?: 'why-us';
    }
    if (Schema::hasTable('gallery_settings')) {
        $gallerySlug = GallerySetting::query()->value('slug') ?: 'gallery';
    }
    if (Schema::hasTable('blog_settings')) {
        $blogsSlug = BlogSetting::query()->value('slug') ?: 'blogs';
    }
    if (Schema::hasTable('site_settings')) {
        $contactSlug = SiteSetting::query()->where('key', 'contact_slug')->value('value') ?: 'contact';
    }
    if (Schema::hasTable('landing_settings')) {
        $landingSlug = LandingSetting::query()->value('slug') ?: 'landing';
    }
} catch (\Throwable) {
    $aboutSlug = 'about';
    $programmesSlug = 'programmes';
    $fashionSlug = 'best-fashion-design-institute-in-mumbai';
    $interiorSlug = 'interior-design-institute-in-mumbai';
    $whyUsSlug = 'why-us';
    $gallerySlug = 'gallery';
    $blogsSlug = 'blogs';
    $contactSlug = 'contact';
    $landingSlug = 'landing';
}

Route::controller(PageController::class)->group(function () use ($aboutSlug, $programmesSlug, $fashionSlug, $interiorSlug, $whyUsSlug, $gallerySlug, $blogsSlug, $contactSlug, $landingSlug) {
    Route::get('/', 'home')->name('home');
    Route::get('/'.$aboutSlug, 'about')->name('about');
    if ($aboutSlug !== 'about') {
        Route::redirect('/about', '/'.$aboutSlug, 301);
    }
    Route::get('/'.$programmesSlug, 'programmes')->name('programmes');
    if ($programmesSlug !== 'programmes') {
        Route::redirect('/programmes', '/'.$programmesSlug, 301);
    }
    Route::get('/'.$fashionSlug, 'fashionDesign')->name('programmes.fashion');
    if ($fashionSlug !== 'best-fashion-design-institute-in-mumbai') {
        Route::redirect('/best-fashion-design-institute-in-mumbai', '/'.$fashionSlug, 301);
    }
    Route::get('/'.$interiorSlug, 'interiorDesign')->name('programmes.interior');
    if ($interiorSlug !== 'interior-design-institute-in-mumbai') {
        Route::redirect('/interior-design-institute-in-mumbai', '/'.$interiorSlug, 301);
    }
    Route::get('/'.$whyUsSlug, 'whyUs')->name('why-us');
    if ($whyUsSlug !== 'why-us') {
        Route::redirect('/why-us', '/'.$whyUsSlug, 301);
    }
    Route::get('/'.$gallerySlug, 'gallery')->name('gallery');
    if ($gallerySlug !== 'gallery') {
        Route::redirect('/gallery', '/'.$gallerySlug, 301);
    }
    Route::get('/'.$blogsSlug, 'blogs')->name('blogs');
    Route::get('/'.$blogsSlug.'/{slug}', 'blogShow')->name('blogs.show');
    if ($blogsSlug !== 'blogs') {
        Route::redirect('/blogs', '/'.$blogsSlug, 301);
        Route::get('/blogs/{slug}', fn (string $slug) => redirect('/'.$blogsSlug.'/'.$slug, 301));
    }
    Route::get('/'.$contactSlug, 'contact')->name('contact');
    if ($contactSlug !== 'contact') {
        Route::redirect('/contact', '/'.$contactSlug, 301);
    }
    Route::get('/'.$landingSlug, 'landing')->name('landing');
    Route::get('/admission-2027', 'landing')->name('admission-2027');
    if ($landingSlug !== 'landing') {
        Route::redirect('/landing', '/'.$landingSlug, 301);
    }
});

Route::post('/enquiries', [EnquiryController::class, 'store'])->name('enquiries.store');

Route::get('/sitemap.xml', [SeoPublicController::class, 'sitemap'])->name('seo.sitemap');
Route::get('/sitemap-{page}.xml', [SeoPublicController::class, 'sitemap'])->where('page', '[0-9]+')->name('seo.sitemap.page');
Route::get('/robots.txt', [SeoPublicController::class, 'robots'])->name('seo.robots');
Route::get('/llms.txt', [SeoPublicController::class, 'llms'])->name('seo.llms');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
        Route::get('/', fn () => redirect()->route('admin.dashboard'))->name('index');
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/hero', [AdminHeroController::class, 'edit'])->name('hero.edit');
        Route::put('/hero', [AdminHeroController::class, 'updateContent'])->name('hero.update');
        Route::get('/hero/slides/create', [AdminHeroController::class, 'createSlide'])->name('hero.slides.create');
        Route::post('/hero/slides', [AdminHeroController::class, 'storeSlide'])->name('hero.slides.store');
        Route::get('/hero/slides/{slide}/edit', [AdminHeroController::class, 'editSlide'])->name('hero.slides.edit');
        Route::put('/hero/slides/{slide}', [AdminHeroController::class, 'updateSlide'])->name('hero.slides.update');
        Route::delete('/hero/slides/{slide}', [AdminHeroController::class, 'destroySlide'])->name('hero.slides.destroy');

        Route::get('/settings', [AdminSettingsController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

        Route::get('/about', [AdminAboutController::class, 'edit'])->name('about.edit');
        Route::put('/about', [AdminAboutController::class, 'update'])->name('about.update');
        Route::get('/about/directors/create', [AdminAboutController::class, 'createDirector'])->name('about.directors.create');
        Route::post('/about/directors', [AdminAboutController::class, 'storeDirector'])->name('about.directors.store');
        Route::get('/about/directors/{director}/edit', [AdminAboutController::class, 'editDirector'])->name('about.directors.edit');
        Route::put('/about/directors/{director}', [AdminAboutController::class, 'updateDirector'])->name('about.directors.update');
        Route::delete('/about/directors/{director}', [AdminAboutController::class, 'destroyDirector'])->name('about.directors.destroy');

        Route::get('/programmes', [AdminProgrammeController::class, 'edit'])->name('programmes.edit');
        Route::put('/programmes', [AdminProgrammeController::class, 'updateSetting'])->name('programmes.update');
        Route::get('/programmes/cards/create', [AdminProgrammeController::class, 'createCard'])->name('programmes.cards.create');
        Route::post('/programmes/cards', [AdminProgrammeController::class, 'storeCard'])->name('programmes.cards.store');
        Route::get('/programmes/cards/{card}/edit', [AdminProgrammeController::class, 'editCard'])->name('programmes.cards.edit');
        Route::put('/programmes/cards/{card}', [AdminProgrammeController::class, 'updateCard'])->name('programmes.cards.update');
        Route::delete('/programmes/cards/{card}', [AdminProgrammeController::class, 'destroyCard'])->name('programmes.cards.destroy');
        Route::get('/programmes/courses/create', [AdminProgrammeController::class, 'createCourse'])->name('programmes.courses.create');
        Route::post('/programmes/courses', [AdminProgrammeController::class, 'storeCourse'])->name('programmes.courses.store');
        Route::get('/programmes/courses/{course}/edit', [AdminProgrammeController::class, 'editCourse'])->name('programmes.courses.edit');
        Route::put('/programmes/courses/{course}', [AdminProgrammeController::class, 'updateCourse'])->name('programmes.courses.update');
        Route::delete('/programmes/courses/{course}', [AdminProgrammeController::class, 'destroyCourse'])->name('programmes.courses.destroy');
        Route::get('/programmes/pages/{specialisation}/edit', [AdminProgrammeController::class, 'editSpecialisation'])->name('programmes.specialisations.edit');
        Route::put('/programmes/pages/{specialisation}', [AdminProgrammeController::class, 'updateSpecialisation'])->name('programmes.specialisations.update');

        Route::get('/why-us', [AdminWhyUsController::class, 'edit'])->name('why-us.edit');
        Route::put('/why-us', [AdminWhyUsController::class, 'update'])->name('why-us.update');
        Route::get('/why-us/highlights/create', [AdminWhyUsController::class, 'createHighlight'])->name('why-us.highlights.create');
        Route::post('/why-us/highlights', [AdminWhyUsController::class, 'storeHighlight'])->name('why-us.highlights.store');
        Route::get('/why-us/highlights/{highlight}/edit', [AdminWhyUsController::class, 'editHighlight'])->name('why-us.highlights.edit');
        Route::put('/why-us/highlights/{highlight}', [AdminWhyUsController::class, 'updateHighlight'])->name('why-us.highlights.update');
        Route::delete('/why-us/highlights/{highlight}', [AdminWhyUsController::class, 'destroyHighlight'])->name('why-us.highlights.destroy');

        Route::get('/gallery', [AdminGalleryController::class, 'edit'])->name('gallery.edit');
        Route::put('/gallery', [AdminGalleryController::class, 'update'])->name('gallery.update');
        Route::get('/gallery/items/create', [AdminGalleryController::class, 'createItem'])->name('gallery.items.create');
        Route::post('/gallery/items', [AdminGalleryController::class, 'storeItem'])->name('gallery.items.store');
        Route::get('/gallery/items/{item}/edit', [AdminGalleryController::class, 'editItem'])->name('gallery.items.edit');
        Route::put('/gallery/items/{item}', [AdminGalleryController::class, 'updateItem'])->name('gallery.items.update');
        Route::delete('/gallery/items/{item}', [AdminGalleryController::class, 'destroyItem'])->name('gallery.items.destroy');

        Route::get('/enquiries', [AdminEnquiryController::class, 'index'])->name('enquiries.index');
        Route::patch('/enquiries/{enquiry}/status', [AdminEnquiryController::class, 'updateStatus'])->name('enquiries.status');
        Route::delete('/enquiries/{enquiry}', [AdminEnquiryController::class, 'destroy'])->name('enquiries.destroy');

        Route::get('/landing', [AdminLandingController::class, 'edit'])->name('landing.edit');
        Route::put('/landing', [AdminLandingController::class, 'update'])->name('landing.update');

        Route::get('/partners', [AdminPartnerController::class, 'edit'])->name('partners.edit');
        Route::put('/partners', [AdminPartnerController::class, 'update'])->name('partners.update');

        Route::get('/mentors', [AdminMentorController::class, 'edit'])->name('mentors.edit');
        Route::put('/mentors', [AdminMentorController::class, 'update'])->name('mentors.update');
        Route::get('/mentors/create', [AdminMentorController::class, 'create'])->name('mentors.create');
        Route::post('/mentors', [AdminMentorController::class, 'store'])->name('mentors.store');
        Route::get('/mentors/{mentor}/edit', [AdminMentorController::class, 'editMentor'])->name('mentors.items.edit');
        Route::put('/mentors/{mentor}', [AdminMentorController::class, 'updateMentor'])->name('mentors.items.update');
        Route::delete('/mentors/{mentor}', [AdminMentorController::class, 'destroyMentor'])->name('mentors.items.destroy');

        Route::get('/faqs', [AdminFaqController::class, 'index'])->name('faqs.index');
        Route::put('/faqs/section', [AdminFaqController::class, 'updateSection'])->name('faqs.section');
        Route::get('/faqs/create', [AdminFaqController::class, 'create'])->name('faqs.create');
        Route::post('/faqs', [AdminFaqController::class, 'store'])->name('faqs.store');
        Route::get('/faqs/{faq}/edit', [AdminFaqController::class, 'edit'])->name('faqs.edit');
        Route::put('/faqs/{faq}', [AdminFaqController::class, 'update'])->name('faqs.update');
        Route::delete('/faqs/{faq}', [AdminFaqController::class, 'destroy'])->name('faqs.destroy');

        Route::get('/blogs', [AdminBlogController::class, 'index'])->name('blogs.index');
        Route::put('/blogs/settings', [AdminBlogController::class, 'updateSettings'])->name('blogs.settings');
        Route::get('/blogs/create', [AdminBlogController::class, 'create'])->name('blogs.create');
        Route::post('/blogs', [AdminBlogController::class, 'store'])->name('blogs.store');
        Route::get('/blogs/{blog}/edit', [AdminBlogController::class, 'edit'])->name('blogs.edit');
        Route::put('/blogs/{blog}', [AdminBlogController::class, 'update'])->name('blogs.update');
        Route::delete('/blogs/{blog}', [AdminBlogController::class, 'destroy'])->name('blogs.destroy');

        Route::get('/migrate', function () {
            Artisan::call('migrate', ['--force' => true]);

            return response('<pre>'.e(Artisan::output()).'</pre><p><a href="'.route('admin.dashboard').'">&larr; Back to Dashboard</a></p>');
        })->name('migrate');

        Route::get('/seed-blogs', function () {
            Artisan::call('db:seed', ['--class' => 'BlogSeeder', '--force' => true]);

            return response('<pre>'.e(Artisan::output()).'</pre><p><a href="'.route('admin.blogs.index').'">&larr; Back to Blogs</a></p>');
        })->name('seed-blogs');

        Route::prefix('seo')->name('seo.')->group(function () {
            Route::get('/', [AdminSeoManagementController::class, 'dashboard'])->name('dashboard');
            Route::get('/sitemap', [AdminSeoManagementController::class, 'sitemap'])->name('sitemap');
            Route::post('/sitemap/regenerate', [AdminSeoManagementController::class, 'regenerateSitemap'])->name('sitemap.regenerate');
            Route::get('/robots', [AdminSeoManagementController::class, 'robots'])->name('robots');
            Route::put('/robots', [AdminSeoManagementController::class, 'updateRobots'])->name('robots.update');
            Route::post('/robots/restore', [AdminSeoManagementController::class, 'restoreRobots'])->name('robots.restore');
            Route::post('/robots/restore-version', [AdminSeoManagementController::class, 'restoreRobotsVersion'])->name('robots.restore-version');
            Route::get('/llms', [AdminSeoManagementController::class, 'llms'])->name('llms');
            Route::put('/llms', [AdminSeoManagementController::class, 'updateLlms'])->name('llms.update');
            Route::post('/llms/restore', [AdminSeoManagementController::class, 'restoreLlms'])->name('llms.restore');
            Route::post('/llms/restore-version', [AdminSeoManagementController::class, 'restoreLlmsVersion'])->name('llms.restore-version');
            Route::get('/urls', [AdminSeoManagementController::class, 'urls'])->name('urls');
            Route::post('/urls', [AdminSeoManagementController::class, 'storeUrl'])->name('urls.store');
            Route::put('/urls/{seoUrl}', [AdminSeoManagementController::class, 'updateUrl'])->name('urls.update');
            Route::delete('/urls/{seoUrl}', [AdminSeoManagementController::class, 'destroyUrl'])->name('urls.destroy');
            Route::get('/settings', [AdminSeoManagementController::class, 'settings'])->name('settings');
            Route::put('/settings', [AdminSeoManagementController::class, 'updateSettings'])->name('settings.update');
        });
    });
});

Route::get('/{slug}', [PageController::class, 'directorShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('directors.show');
