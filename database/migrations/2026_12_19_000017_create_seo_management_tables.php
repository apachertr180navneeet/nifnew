<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('sitemap_enabled')->default(true);
            $table->boolean('auto_refresh')->default(true);
            $table->string('default_changefreq', 20)->default('weekly');
            $table->decimal('default_priority', 2, 1)->default(0.7);
            $table->boolean('include_static_pages')->default(true);
            $table->boolean('include_programmes')->default(true);
            $table->boolean('include_blogs')->default(true);
            $table->boolean('include_directors')->default(true);
            $table->json('excluded_paths')->nullable();
            $table->timestamp('last_generated_at')->nullable();
            $table->unsignedInteger('last_generated_count')->default(0);
            $table->string('sitemap_status', 30)->default('ready');
            $table->timestamps();
        });

        Schema::create('seo_urls', function (Blueprint $table) {
            $table->id();
            $table->string('source_type', 40)->default('static');
            $table->unsignedBigInteger('source_id')->nullable();
            $table->string('path')->unique();
            $table->string('canonical_url')->nullable();
            $table->string('title')->nullable();
            $table->boolean('include_in_sitemap')->default(true);
            $table->boolean('is_indexable')->default(true);
            $table->decimal('priority', 2, 1)->default(0.7);
            $table->string('changefreq', 20)->default('weekly');
            $table->timestamp('last_modified_at')->nullable();
            $table->boolean('is_custom')->default(false);
            $table->timestamps();

            $table->index(['source_type', 'source_id']);
        });

        Schema::create('robots_txt_settings', function (Blueprint $table) {
            $table->id();
            $table->longText('content');
            $table->json('rules')->nullable();
            $table->boolean('include_sitemap')->default(true);
            $table->boolean('is_active')->default(true);
            $table->json('previous_versions')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('seo_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('user_name', 120)->nullable();
            $table->string('action', 60);
            $table->string('summary');
            $table->json('details')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seo_activity_logs');
        Schema::dropIfExists('robots_txt_settings');
        Schema::dropIfExists('seo_urls');
        Schema::dropIfExists('seo_settings');
    }
};
