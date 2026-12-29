<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('material', function (Blueprint $table): void {
            $table->string('category', 40)->default('mixed-materials')->after('slug');
            $table->text('deskripsi')->nullable();
            $table->string('gambar')->nullable();
            $table->json('finishes')->nullable();
            $table->json('characteristics')->nullable();
            $table->text('care_notes')->nullable();
            $table->string('workshop_image')->nullable();
        });

        Schema::table('custom_projects', function (Blueprint $table): void {
            $table->string('category', 40)->nullable()->after('ringkasan');
            $table->string('location', 120)->nullable()->after('category');
            $table->string('scope', 240)->nullable()->after('location');
            $table->json('materials')->nullable()->after('galeri');
            $table->json('deliverables')->nullable()->after('materials');
            $table->string('workshop_image')->nullable()->after('deliverables');
            $table->json('pieces')->nullable()->after('workshop_image');
        });

        DB::table('material')->where('slug', 'solid-teak')->update(['category' => 'wood']);
        DB::table('material')->where('slug', 'travertine')->update(['category' => 'stone']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('custom_projects', function (Blueprint $table): void {
            $table->dropColumn([
                'category',
                'location',
                'scope',
                'materials',
                'deliverables',
                'workshop_image',
                'pieces',
            ]);
        });

        Schema::table('material', function (Blueprint $table): void {
            $table->dropColumn([
                'category',
                'deskripsi',
                'gambar',
                'finishes',
                'characteristics',
                'care_notes',
                'workshop_image',
            ]);
        });
    }
};
