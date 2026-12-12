<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blog_settings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->default('blogs');
            $table->string('meta_title');
            $table->text('meta_description');
            $table->text('meta_keywords')->nullable();

            $table->string('home_eyebrow', 100)->default('OUR BLOGS');
            $table->string('home_title');
            $table->text('home_subtitle');
            $table->string('home_btn_text', 100)->default('View All Blogs');

            $table->string('page_eyebrow', 100)->default('BLOGS');
            $table->string('page_title');
            $table->text('page_subtitle');
            $table->string('page_hero_image')->default('images/programmes/fashion-hero-flatlay.jpg');
            $table->timestamps();
        });

        Schema::create('blogs', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 60)->default('fashion');
            $table->string('category_label', 80)->default('FASHION DESIGN');
            $table->text('excerpt');
            $table->longText('content');
            $table->string('image_path');
            $table->date('published_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('show_on_home')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
        Schema::dropIfExists('blog_settings');
    }
};
