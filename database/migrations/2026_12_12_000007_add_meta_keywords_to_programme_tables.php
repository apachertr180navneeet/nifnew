<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programme_settings', function (Blueprint $table) {
            $table->string('meta_keywords', 500)->nullable()->after('meta_description');
        });

        Schema::table('programme_specialisations', function (Blueprint $table) {
            $table->string('meta_keywords', 500)->nullable()->after('meta_description');
        });
    }

    public function down(): void
    {
        Schema::table('programme_settings', function (Blueprint $table) {
            $table->dropColumn('meta_keywords');
        });

        Schema::table('programme_specialisations', function (Blueprint $table) {
            $table->dropColumn('meta_keywords');
        });
    }
};
