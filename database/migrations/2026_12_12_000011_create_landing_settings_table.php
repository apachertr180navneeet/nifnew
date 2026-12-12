<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('landing_settings', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->default('landing');
            $table->string('meta_title');
            $table->text('meta_description');
            $table->text('meta_keywords')->nullable();

            $table->string('call_number', 40)->default('+91 8433777788');
            $table->string('hero_eyebrow', 120);
            $table->string('hero_title');
            $table->text('hero_subtitle');
            $table->string('hero_btn_text', 100);
            $table->string('hero_btn_url')->default('#lp-programmes');
            $table->string('hero_image')->default('images/why-choose/wu-hero-studio.jpg');
            $table->string('form_title', 100)->default('Enquire Now');
            $table->boolean('popup_enabled')->default(true);

            $table->string('exposure_tagline');
            $table->json('exposure_items')->nullable();
            $table->string('partners_heading');
            $table->json('partners_items')->nullable();
            $table->json('highlights_items')->nullable();

            $table->string('programmes_heading');
            $table->text('programmes_subtitle');
            $table->json('programmes_items')->nullable();

            $table->string('mentors_eyebrow', 100);
            $table->string('mentors_heading');
            $table->text('mentors_subtitle');
            $table->json('mentors_items')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('landing_settings');
    }
};
