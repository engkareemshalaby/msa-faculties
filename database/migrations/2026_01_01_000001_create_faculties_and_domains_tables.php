<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('faculties', function (Blueprint $table): void {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('slug', 100)->unique();
            $table->string('name_en');
            $table->string('name_ar');
            $table->string('short_name_en', 100)->nullable();
            $table->string('short_name_ar', 100)->nullable();
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('favicon_path')->nullable();
            $table->string('primary_color', 20)->default('#0B1F3A');
            $table->string('secondary_color', 20)->default('#C8A45D');
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('address_en')->nullable();
            $table->string('address_ar')->nullable();
            $table->json('social_links')->nullable();
            $table->json('homepage_layout')->nullable();
            $table->json('seo_defaults')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('maintenance_mode')->default(false);
            $table->string('maintenance_message_en')->nullable();
            $table->string('maintenance_message_ar')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('domains', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('domain')->unique();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['faculty_id', 'is_primary']);
        });

        Schema::create('faculty_settings', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->string('group', 60)->default('general');
            $table->string('key', 100);
            $table->longText('value')->nullable();
            $table->boolean('is_encrypted')->default(false);
            $table->timestamps();

            $table->unique(['faculty_id', 'group', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty_settings');
        Schema::dropIfExists('domains');
        Schema::dropIfExists('faculties');
    }
};
