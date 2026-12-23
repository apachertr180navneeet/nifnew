<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('programme_specialisations')) {
            return;
        }

        DB::table('programme_specialisations')
            ->where('key', 'interior')
            ->update([
                'slug' => 'interior-design-institute-in-mumbai',
                'meta_title' => 'Interior Design Institute in Mumbai | Courses in Ghatkopar',
                'meta_description' => 'Interior design courses in Ghatkopar: certificate, diploma, B.Voc and B.Des at NIF Global. AutoCAD, 3D rendering, studio and site work. Enquire today.',
                'main_heading' => 'Interior Design Institute in Mumbai: Courses in Ghatkopar',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        // Non-destructive metadata update
    }
};
