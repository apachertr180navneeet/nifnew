<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentor_settings', function (Blueprint $table) {
            $table->id();
            $table->string('eyebrow', 100);
            $table->string('heading');
            $table->text('description');
            $table->string('highlight_1', 100)->default('Industry Experts');
            $table->string('highlight_2', 100)->default('Creative Leadership');
            $table->string('highlight_3', 100)->default('Global Exposure');
            $table->string('cta_text', 100)->default('Meet Our Mentors');
            $table->string('cta_url')->default('#mentor-portraits');
            $table->timestamps();
        });

        Schema::create('mentors', function (Blueprint $table) {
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
        Schema::dropIfExists('mentors');
        Schema::dropIfExists('mentor_settings');
    }
};
