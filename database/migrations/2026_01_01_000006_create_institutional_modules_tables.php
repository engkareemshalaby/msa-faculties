<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('research', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('slug_en', 180);
            $table->string('slug_ar', 180);
            $table->text('abstract_en')->nullable();
            $table->text('abstract_ar')->nullable();
            $table->longText('content_en')->nullable();
            $table->longText('content_ar')->nullable();
            $table->string('authors_en')->nullable();
            $table->string('authors_ar')->nullable();
            $table->string('journal_en')->nullable();
            $table->string('journal_ar')->nullable();
            $table->string('doi', 120)->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable()->index();
            $table->string('research_url')->nullable();
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('document_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('status', 30)->default('draft')->index();
            $table->boolean('is_featured')->default(false);
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['faculty_id', 'slug_en']);
            $table->unique(['faculty_id', 'slug_ar']);
        });

        Schema::create('facilities', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained('departments')->nullOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug_en', 180);
            $table->string('slug_ar', 180);
            $table->longText('description_en')->nullable();
            $table->longText('description_ar')->nullable();
            $table->string('location_en')->nullable();
            $table->string('location_ar')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->text('equipment_en')->nullable();
            $table->text('equipment_ar')->nullable();
            $table->foreignId('featured_image_id')->nullable()->constrained('media')->nullOnDelete();
            $table->json('gallery_ids')->nullable();
            $table->string('status', 30)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['faculty_id', 'slug_en']);
            $table->unique(['faculty_id', 'slug_ar']);
        });

        Schema::create('accreditations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('title_en');
            $table->string('title_ar');
            $table->string('body_en');
            $table->string('body_ar');
            $table->string('certificate_number', 100)->nullable();
            $table->date('granted_at')->nullable();
            $table->date('expires_at')->nullable();
            $table->text('summary_en')->nullable();
            $table->text('summary_ar')->nullable();
            $table->foreignId('logo_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('document_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('status', 30)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['faculty_id', 'status']);
        });

        Schema::create('faqs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('category_en', 100)->nullable();
            $table->string('category_ar', 100)->nullable();
            $table->string('question_en');
            $table->string('question_ar');
            $table->longText('answer_en');
            $table->longText('answer_ar');
            $table->string('status', 30)->default('published')->index();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['faculty_id', 'status', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faqs');
        Schema::dropIfExists('accreditations');
        Schema::dropIfExists('facilities');
        Schema::dropIfExists('research');
    }
};
