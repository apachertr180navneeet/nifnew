<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('llms_txt_settings', function (Blueprint $table) {
            $table->id();
            $table->longText('content');
            $table->boolean('is_active')->default(true);
            $table->json('previous_versions')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('llms_txt_settings');
    }
};
