<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programme_settings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('meta_title');
            $table->text('meta_description');

            $table->string('home_eyebrow');
            $table->string('home_heading');
            $table->text('home_subtitle');
            $table->string('home_cta_text');
            $table->string('home_cta_url');
            $table->string('detail_title');
            $table->string('note_bold');
            $table->string('note_text');

            $table->string('page_breadcrumb');
            $table->string('page_heading');
            $table->text('page_subtitle');
            $table->string('page_cards_eyebrow');
            $table->string('page_cards_heading');
            $table->string('cta_heading');
            $table->text('cta_text');
            $table->string('cta_btn_text');
            $table->string('cta_btn_url');
            $table->timestamps();
        });

        Schema::create('programme_cards', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('image_path');
            $table->string('link_url')->default('#programme-details');
            $table->string('tag', 60)->nullable();
            $table->string('icon_key', 30)->default('fashion');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('programme_courses', function (Blueprint $table) {
            $table->id();
            $table->string('category', 30); // fashion | interior
            $table->string('group_type', 30); // certificate | degree
            $table->string('title');
            $table->string('eligibility');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_courses');
        Schema::dropIfExists('programme_cards');
        Schema::dropIfExists('programme_settings');
    }
};
