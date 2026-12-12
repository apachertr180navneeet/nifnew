<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programme_specialisations', function (Blueprint $table) {
            $table->id();
            $table->string('key', 40)->unique(); // fashion | interior
            $table->string('menu_label');
            $table->string('slug')->unique();
            $table->string('meta_title');
            $table->text('meta_description');
            $table->string('hero_image');
            $table->string('main_heading');
            $table->string('banner_heading');
            $table->text('banner_text');
            $table->string('banner_image');
            $table->string('sub_heading');
            $table->json('pathways')->nullable();
            $table->string('cert_heading');
            $table->json('cert_cards')->nullable();
            $table->json('faqs')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('programme_specialisations');
    }
};
