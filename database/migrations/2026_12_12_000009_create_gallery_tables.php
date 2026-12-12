<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gallery_settings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('meta_title');
            $table->text('meta_description');
            $table->string('meta_keywords', 500)->nullable();

            $table->string('home_eyebrow');
            $table->string('home_title');
            $table->text('home_subtitle');
            $table->string('home_btn_text');

            $table->string('page_eyebrow');
            $table->string('page_title');
            $table->text('page_subtitle');
            $table->string('page_hero_image')->default('images/gallery/gallery-hero-collage.png');
            $table->string('section_title');
            $table->text('section_subtitle');
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('category', 40)->default('fashion'); // fashion | workshops | events | achievements
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->string('alt_text')->nullable();
            $table->string('image_path');
            $table->boolean('show_on_home')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('gallery_settings');
    }
};
