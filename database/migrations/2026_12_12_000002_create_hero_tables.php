<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_sections', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow');
            $table->string('heading');
            $table->text('subtitle');
            $table->string('primary_cta_text');
            $table->string('primary_cta_url');
            $table->string('secondary_cta_text');
            $table->string('secondary_cta_url');
            $table->string('stat1_value', 40);
            $table->string('stat1_label', 60);
            $table->string('stat2_value', 40);
            $table->string('stat2_label', 60);
            $table->string('stat3_value', 40);
            $table->string('stat3_label', 60);
            $table->timestamps();
        });

        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
        Schema::dropIfExists('hero_sections');
    }
};
