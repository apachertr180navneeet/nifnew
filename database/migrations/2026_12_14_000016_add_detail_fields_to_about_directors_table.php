<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_directors', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique()->after('name');
            $table->longText('full_message')->nullable()->after('bio');
            $table->string('meta_title')->nullable()->after('is_active');
            $table->text('meta_description')->nullable()->after('meta_title');
            $table->text('meta_keywords')->nullable()->after('meta_description');
        });

        $directors = DB::table('about_directors')->get();
        foreach ($directors as $director) {
            $baseSlug = Str::slug((string) $director->name) ?: 'director-'.$director->id;
            $slug = $baseSlug;
            $suffix = 1;
            while (DB::table('about_directors')->where('slug', $slug)->where('id', '!=', $director->id)->exists()) {
                $slug = $baseSlug.'-'.$suffix++;
            }

            DB::table('about_directors')
                ->where('id', $director->id)
                ->update([
                    'slug' => $slug,
                    'meta_title' => $director->name.' – '.$director->role.' | NIF Global Ghatkopar',
                    'meta_description' => Str::limit((string) $director->bio, 155, ''),
                ]);
        }
    }

    public function down(): void
    {
        Schema::table('about_directors', function (Blueprint $table) {
            $table->dropColumn([
                'slug',
                'full_message',
                'meta_title',
                'meta_description',
                'meta_keywords',
            ]);
        });
    }
};
