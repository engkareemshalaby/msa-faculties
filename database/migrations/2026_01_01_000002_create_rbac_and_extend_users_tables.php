<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('locale', 10)->default('en')->after('password');
            $table->string('theme', 20)->default('light')->after('locale');
            $table->string('avatar_path')->nullable()->after('theme');
            $table->string('phone', 50)->nullable()->after('avatar_path');
            $table->string('job_title_en', 120)->nullable()->after('phone');
            $table->string('job_title_ar', 120)->nullable()->after('job_title_en');
            $table->boolean('is_active')->default(true)->index()->after('job_title_ar');
            $table->boolean('is_super_admin')->default(false)->index()->after('is_active');
            $table->text('two_factor_secret')->nullable()->after('is_super_admin');
            $table->text('two_factor_recovery_codes')->nullable()->after('two_factor_secret');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_recovery_codes');
            $table->timestamp('last_login_at')->nullable()->after('two_factor_confirmed_at');
            $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            $table->softDeletes();
        });

        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('display_name_en', 120);
            $table->string('display_name_ar', 120);
            $table->text('description_en')->nullable();
            $table->text('description_ar')->nullable();
            $table->string('scope', 20)->default('faculty')->index();
            $table->boolean('is_system')->default(false);
            $table->unsignedSmallInteger('level')->default(10);
            $table->timestamps();
        });

        Schema::create('permissions', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('module', 60)->index();
            $table->string('action', 60)->index();
            $table->string('display_name_en', 150);
            $table->string('display_name_ar', 150);
            $table->timestamps();
        });

        Schema::create('permission_role', function (Blueprint $table): void {
            $table->foreignId('permission_id')->constrained('permissions')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();

            $table->primary(['permission_id', 'role_id']);
        });

        Schema::create('role_user', function (Blueprint $table): void {
            $table->foreignId('role_id')->constrained('roles')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();

            $table->primary(['role_id', 'user_id']);
        });

        Schema::create('faculty_user', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('faculties')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $table->boolean('is_primary')->default(false);
            $table->timestamps();

            $table->unique(['faculty_id', 'user_id']);
            $table->index(['user_id', 'faculty_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faculty_user');
        Schema::dropIfExists('role_user');
        Schema::dropIfExists('permission_role');
        Schema::dropIfExists('permissions');
        Schema::dropIfExists('roles');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'locale', 'theme', 'avatar_path', 'phone', 'job_title_en', 'job_title_ar',
                'is_active', 'is_super_admin', 'two_factor_secret', 'two_factor_recovery_codes',
                'two_factor_confirmed_at', 'last_login_at', 'last_login_ip',
            ]);
        });
    }
};
