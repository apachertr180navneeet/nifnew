<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_contents', function (Blueprint $table) {
            $table->id();
            // SEO & Page URL
            $table->string('slug')->unique();
            $table->string('meta_title');
            $table->text('meta_description');

            // Home Page About Section
            $table->string('home_eyebrow');
            $table->string('home_title');
            $table->text('home_lead');
            $table->string('home_caption');
            $table->string('home_award_image')->default('images/about-award.jpg');
            $table->string('home_gov_image')->default('images/about-governor.jpg');
            $table->string('home_item1_title');
            $table->string('home_item1_desc');
            $table->string('home_item2_title');
            $table->string('home_item2_desc');
            $table->string('home_item3_title');
            $table->string('home_item3_desc');
            $table->string('home_item4_title');
            $table->string('home_item4_desc');
            $table->string('home_cta_text');

            // About Page Hero
            $table->string('page_eyebrow');
            $table->string('page_title');
            $table->string('page_subtitle');
            $table->text('page_description');
            $table->string('page_cta_text');
            $table->string('page_cta_url');
            $table->string('page_hero_image')->default('images/about-page/about-group.jpg');

            // About Page Sections
            $table->string('journey_title');
            $table->string('journey_subtitle');
            $table->json('journey_items')->nullable();

            $table->string('mv_title');
            $table->string('mv_image')->default('images/about-page/mission-vision-session.jpg');
            $table->string('mission_title');
            $table->text('mission_text');
            $table->string('vision_title');
            $table->text('vision_text');

            $table->string('diversity_title');
            $table->text('diversity_text');
            $table->string('diversity_image')->default('images/why-choose/sketch-gown.jpg');

            $table->string('collab_title');
            $table->json('collab_points')->nullable();

            $table->timestamps();
        });

        Schema::create('about_directors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role')->default('Director');
            $table->text('bio');
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_directors');
        Schema::dropIfExists('about_contents');
    }
};
