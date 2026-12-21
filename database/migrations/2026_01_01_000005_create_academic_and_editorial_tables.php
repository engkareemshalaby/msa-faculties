<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('departments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('code', 30)->nullable();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug_en', 180);
            $table->string('slug_ar', 180);
            $table->longText('description_en')->nullable();
            $table->longText('description_ar')->nullable();
            $table->string('head_name_en')->nullable();
            $table->string('head_name_ar')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('status', 30)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_ar')->nullable();
            $table->text('meta_description_en')->nullable();
            $table->text('meta_description_ar')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['faculty_id', 'slug_en']);
            $table->unique(['faculty_id', 'slug_ar']);
        });

        Schema::create('academic_programs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('code', 30)->nullable();
            $table->string('degree_type', 40)->default('bachelor')->index();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug_en', 180);
            $table->string('slug_ar', 180);
            $table->text('summary_en')->nullable();
            $table->text('summary_ar')->nullable();
            $table->longText('overview_en')->nullable();
            $table->longText('overview_ar')->nullable();
            $table->unsignedTinyInteger('duration_years')->default(4);
            $table->unsignedSmallInteger('credit_hours')->nullable();
            $table->longText('admission_requirements_en')->nullable();
            $table->longText('admission_requirements_ar')->nullable();
            $table->longText('career_opportunities_en')->nullable();
            $table->longText('career_opportunities_ar')->nullable();
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('status', 30)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_ar')->nullable();
            $table->text('meta_description_en')->nullable();
            $table->text('meta_description_ar')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['faculty_id', 'slug_en']);
            $table->unique(['faculty_id', 'slug_ar']);
        });

        Schema::create('news_categories', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug_en', 140);
            $table->string('slug_ar', 140);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->unique(['faculty_id', 'slug_en']);
        });

        Schema::create('news_tags', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug', 120);
            $table->timestamps();

            $table->unique(['faculty_id', 'slug']);
        });

        Schema::create('news', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('news_categories')->nullOnDelete();
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('slug_en', 180);
            $table->string('slug_ar', 180);
            $table->text('excerpt_en')->nullable();
            $table->text('excerpt_ar')->nullable();
            $table->longText('content_en')->nullable();
            $table->longText('content_ar')->nullable();
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->json('gallery_ids')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_ar')->nullable();
            $table->text('meta_description_en')->nullable();
            $table->text('meta_description_ar')->nullable();
            $table->string('canonical_url')->nullable();
            $table->foreignId('og_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->boolean('no_index')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['faculty_id', 'slug_en']);
            $table->unique(['faculty_id', 'slug_ar']);
            $table->index(['faculty_id', 'status', 'published_at']);
        });

        Schema::create('news_news_tag', function (Blueprint $table): void {
            $table->foreignId('news_id')->constrained('news')->cascadeOnDelete();
            $table->foreignId('news_tag_id')->constrained('news_tags')->cascadeOnDelete();

            $table->primary(['news_id', 'news_tag_id']);
        });

        Schema::create('events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('slug_en', 180);
            $table->string('slug_ar', 180);
            $table->text('summary_en')->nullable();
            $table->text('summary_ar')->nullable();
            $table->longText('description_en')->nullable();
            $table->longText('description_ar')->nullable();
            $table->timestamp('starts_at')->index();
            $table->timestamp('ends_at')->nullable()->index();
            $table->string('location_en')->nullable();
            $table->string('location_ar')->nullable();
            $table->string('organizer_en')->nullable();
            $table->string('organizer_ar')->nullable();
            $table->string('registration_url')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->json('gallery_ids')->nullable();
            $table->string('status', 30)->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('published_at')->nullable();
            $table->string('meta_title_en')->nullable();
            $table->string('meta_title_ar')->nullable();
            $table->text('meta_description_en')->nullable();
            $table->text('meta_description_ar')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['faculty_id', 'slug_en']);
            $table->unique(['faculty_id', 'slug_ar']);
            $table->index(['faculty_id', 'status', 'starts_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
        Schema::dropIfExists('news_news_tag');
        Schema::dropIfExists('news');
        Schema::dropIfExists('news_tags');
        Schema::dropIfExists('news_categories');
        Schema::dropIfExists('academic_programs');
        Schema::dropIfExists('departments');
    }
};
