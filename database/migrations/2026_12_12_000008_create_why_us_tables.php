<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('why_us_settings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('meta_title');
            $table->text('meta_description');
            $table->string('meta_keywords', 500)->nullable();

            // Home Page Why Choose Section
            $table->string('home_eyebrow');
            $table->string('home_title');
            $table->text('home_lead');
            $table->string('home_cta_text');
            $table->string('home_cta_url');
            $table->json('home_cards')->nullable();

            // Why Us Page Hero & Sections
            $table->string('page_eyebrow');
            $table->string('page_title');
            $table->text('page_subtitle');
            $table->string('page_cta_text');
            $table->string('page_cta_url');
            $table->string('page_hero_image')->default('images/why-choose/wu-campus-reception.jpg');
            $table->string('highlights_heading');
            $table->string('stats_heading');
            $table->string('stats_image')->default('images/why-choose/designer-desk.jpg');
            $table->json('stats_items')->nullable();
            $table->json('faqs')->nullable();
            $table->timestamps();
        });

        Schema::create('why_us_highlights', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('image_path');
            $table->string('icon_key', 30)->default('fashion');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('why_us_highlights');
        Schema::dropIfExists('why_us_settings');
    }
};
