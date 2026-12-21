<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media_folders', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('slug', 120);
            $table->timestamps();

            $table->index(['faculty_id', 'parent_id']);
        });

        Schema::create('media', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->nullOnDelete();
            $table->foreignId('folder_id')->nullable()->constrained('media_folders')->nullOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('disk', 40)->default('public');
            $table->string('path');
            $table->string('thumbnail_path')->nullable();
            $table->string('webp_path')->nullable();
            $table->string('original_name');
            $table->string('file_name');
            $table->string('mime_type', 120)->index();
            $table->string('extension', 20)->index();
            $table->string('file_type', 20)->default('image')->index();
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('title_en')->nullable();
            $table->string('title_ar')->nullable();
            $table->string('alt_en')->nullable();
            $table->string('alt_ar')->nullable();
            $table->text('caption_en')->nullable();
            $table->text('caption_ar')->nullable();
            $table->json('tags')->nullable();
            $table->boolean('is_shared')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['faculty_id', 'file_type']);
        });

        Schema::create('media_usages', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('media_id')->constrained('media')->cascadeOnDelete();
            $table->string('usable_type');
            $table->unsignedBigInteger('usable_id');
            $table->string('field_name', 60)->default('featured_image');
            $table->timestamps();

            $table->index(['usable_type', 'usable_id']);
            $table->index(['media_id', 'usable_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media_usages');
        Schema::dropIfExists('media');
        Schema::dropIfExists('media_folders');
    }
};
