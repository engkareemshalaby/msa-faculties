<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Preserve NULL for genuinely unknown academic/editorial fields (never fabricate defaults)
        Schema::table('academic_programs', function (Blueprint $table): void {
            $table->unsignedTinyInteger('duration_years')->nullable()->default(null)->change();
        });

        Schema::table('events', function (Blueprint $table): void {
            $table->timestamp('starts_at')->nullable()->change();
            $table->string('title_ar')->nullable()->change();
            $table->string('slug_ar', 180)->nullable()->change();
        });

        Schema::table('news', function (Blueprint $table): void {
            $table->string('title_ar')->nullable()->change();
            $table->string('slug_ar', 180)->nullable()->change();
        });

        Schema::table('accreditations', function (Blueprint $table): void {
            $table->string('body_en')->nullable()->change();
            $table->string('body_ar')->nullable()->change();
        });

        // Add migration provenance, review status, idempotency hash, and metadata to CMS tables
        $provenanceTables = [
            'departments',
            'academic_programs',
            'accreditations',
            'facilities',
            'research',
            'news',
            'events',
            'pages',
            'menus',
        ];

        foreach ($provenanceTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                $table->string('source_url', 500)->nullable();
                $table->string('review_status', 60)->nullable()->index($tableName.'_review_status_idx');
                $table->char('source_hash', 64)->nullable()->index($tableName.'_source_hash_idx');
                $table->json('import_metadata')->nullable();
            });
        }

        // Tenant-scoped provenance store for source pages, fields of study, document/media links, and redirect candidates
        Schema::create('migration_source_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('record_type', 40)->index();
            $table->string('source_url', 500)->nullable();
            $table->string('legacy_path', 500)->nullable();
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->text('summary_en')->nullable();
            $table->text('summary_ar')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->string('review_status', 60)->nullable()->index();
            $table->char('source_hash', 64);
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['faculty_id', 'record_type', 'source_hash'], 'msr_faculty_type_hash_unique');
            $table->index(['faculty_id', 'record_type'], 'msr_faculty_type_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('migration_source_records');

        $provenanceTables = [
            'departments',
            'academic_programs',
            'accreditations',
            'facilities',
            'research',
            'news',
            'events',
            'pages',
            'menus',
        ];

        foreach ($provenanceTables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) use ($tableName): void {
                $table->dropIndex($tableName.'_review_status_idx');
                $table->dropIndex($tableName.'_source_hash_idx');
                $table->dropColumn(['source_url', 'review_status', 'source_hash', 'import_metadata']);
            });
        }
    }
};
