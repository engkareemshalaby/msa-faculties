<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seo_settings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->nullable()->unique()->constrained('faculties')->cascadeOnDelete();
            $table->string('default_meta_title_en')->nullable();
            $table->string('default_meta_title_ar')->nullable();
            $table->text('default_meta_description_en')->nullable();
            $table->text('default_meta_description_ar')->nullable();
            $table->foreignId('default_og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->text('robots_txt')->nullable();
            $table->boolean('sitemap_enabled')->default(true);
            $table->boolean('hreflang_enabled')->default(true);
            $table->json('schema_org')->nullable();
            $table->json('social_profiles')->nullable();
            $table->timestamps();
        });

        Schema::create('redirects', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->cascadeOnDelete();
            $table->string('source_path');
            $table->string('target_url');
            $table->unsignedSmallInteger('status_code')->default(301);
            $table->boolean('is_active')->default(true);
            $table->unsignedBigInteger('hits')->default(0);
            $table->timestamps();

            $table->index(['faculty_id', 'source_path']);
        });

        Schema::create('analytics_settings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->cascadeOnDelete();
            $table->string('provider', 40)->index();
            $table->boolean('is_enabled')->default(false);
            $table->boolean('consent_required')->default(true);
            $table->json('public_config')->nullable();
            $table->longText('encrypted_credentials')->nullable();
            $table->timestamp('last_verified_at')->nullable();
            $table->timestamps();

            $table->unique(['faculty_id', 'provider']);
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->nullOnDelete();
            $table->string('action', 60)->index();
            $table->string('subject_type')->nullable()->index();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['subject_type', 'subject_id']);
            $table->index(['faculty_id', 'created_at']);
        });

        Schema::create('system_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('group', 60)->default('general')->index();
            $table->string('key', 100);
            $table->longText('value')->nullable();
            $table->string('type', 30)->default('string');
            $table->boolean('is_encrypted')->default(false);
            $table->timestamps();

            $table->unique(['group', 'key']);
        });

        Schema::create('content_revisions', function (Blueprint $table): void {
            $table->id();
            $table->string('revisable_type');
            $table->unsignedBigInteger('revisable_id');
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('version')->default(1);
            $table->json('snapshot');
            $table->string('note')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['revisable_type', 'revisable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('content_revisions');
        Schema::dropIfExists('system_settings');
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('analytics_settings');
        Schema::dropIfExists('redirects');
        Schema::dropIfExists('seo_settings');
    }
};
