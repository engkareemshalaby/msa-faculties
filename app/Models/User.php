<?php

namespace App\Models;

use App\Services\TenantContext;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'locale',
        'theme',
        'avatar_path',
        'phone',
        'job_title_en',
        'job_title_ar',
        'is_active',
        'is_super_admin',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'two_factor_confirmed_at',
        'last_login_at',
        'last_login_ip',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * @var array<string, bool>
     */
    private array $permissionCache = [];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_super_admin' => 'boolean',
            'two_factor_secret' => 'encrypted',
            'two_factor_recovery_codes' => 'encrypted:array',
            'two_factor_confirmed_at' => 'datetime',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsToMany<Role, $this>
     */
    public function globalRoles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'role_user');
    }

    /**
     * @return BelongsToMany<Faculty, $this>
     */
    public function faculties(): BelongsToMany
    {
        return $this->belongsToMany(Faculty::class, 'faculty_user')
            ->withPivot(['role_id', 'is_primary'])
            ->withTimestamps();
    }

    /**
     * @return HasMany<FacultyUser, $this>
     */
    public function facultyAssignments(): HasMany
    {
        return $this->hasMany(FacultyUser::class);
    }

    /**
     * @return HasMany<ActivityLog, $this>
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function isSuperAdmin(): bool
    {
        if ($this->is_super_admin) {
            return true;
        }

        return $this->globalRoles()->where('slug', Role::SUPER_ADMIN)->exists();
    }

    public function hasGlobalAccess(): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->globalRoles()->where('scope', Role::SCOPE_GLOBAL)->exists();
    }

    public function canAccessFaculty(int $facultyId): bool
    {
        if ($this->hasGlobalAccess()) {
            return true;
        }

        return $this->facultyAssignments()->where('faculty_id', $facultyId)->exists();
    }

    public function roleForFaculty(int $facultyId): ?Role
    {
        $assignment = $this->facultyAssignments()
            ->with('role.permissions')
            ->where('faculty_id', $facultyId)
            ->first();

        return $assignment?->role;
    }

    public function hasPermission(string $permission, ?int $facultyId = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        $resolvedFacultyId = $facultyId;
        if ($resolvedFacultyId === null && app()->bound(TenantContext::class)) {
            $resolvedFacultyId = app(TenantContext::class)->facultyId();
        }

        $cacheKey = $permission.':'.($resolvedFacultyId ?? 'global');
        if (array_key_exists($cacheKey, $this->permissionCache)) {
            return $this->permissionCache[$cacheKey];
        }

        $hasGlobalPermission = $this->globalRoles()
            ->whereHas('permissions', fn ($q) => $q->where('name', $permission))
            ->exists();

        if ($hasGlobalPermission) {
            return $this->permissionCache[$cacheKey] = true;
        }

        if ($resolvedFacultyId !== null) {
            $hasFacultyPermission = $this->facultyAssignments()
                ->where('faculty_id', $resolvedFacultyId)
                ->whereHas('role.permissions', fn ($q) => $q->where('name', $permission))
                ->exists();

            return $this->permissionCache[$cacheKey] = $hasFacultyPermission;
        }

        // When no specific faculty is selected, check if the user holds the permission in any assigned faculty
        $hasAnyFacultyPermission = $this->facultyAssignments()
            ->whereHas('role.permissions', fn ($q) => $q->where('name', $permission))
            ->exists();

        return $this->permissionCache[$cacheKey] = $hasAnyFacultyPermission;
    }

    /**
     * @return Collection<int, string>
     */
    public function allPermissionNames(?int $facultyId = null): Collection
    {
        if ($this->isSuperAdmin()) {
            return Permission::query()->pluck('name');
        }

        $globalPerms = Permission::query()
            ->whereHas('roles.globalUsers', fn ($q) => $q->where('users.id', $this->id))
            ->pluck('name');

        $facultyQuery = $this->facultyAssignments()->with('role.permissions');
        if ($facultyId !== null) {
            $facultyQuery->where('faculty_id', $facultyId);
        }

        $facultyPerms = $facultyQuery->get()
            ->flatMap(fn (FacultyUser $assignment) => $assignment->role?->permissions->pluck('name') ?? collect());

        return $globalPerms->merge($facultyPerms)->unique()->values();
    }

    public function highestRoleLevel(): int
    {
        if ($this->isSuperAdmin()) {
            return 1000;
        }

        $globalMax = (int) ($this->globalRoles()->max('level') ?? 0);
        $facultyMax = (int) ($this->facultyAssignments()
            ->join('roles', 'roles.id', '=', 'faculty_user.role_id')
            ->max('roles.level') ?? 0);

        return max($globalMax, $facultyMax);
    }

    public function canAssignRole(Role $role): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($role->slug === Role::SUPER_ADMIN || $role->scope === Role::SCOPE_GLOBAL) {
            return false;
        }

        return $this->highestRoleLevel() > $role->level;
    }

    public function canManageUser(self $target): bool
    {
        if ($this->id === $target->id) {
            return true;
        }

        if ($this->isSuperAdmin()) {
            return true;
        }

        if ($target->isSuperAdmin() || $target->hasGlobalAccess()) {
            return false;
        }

        return $this->highestRoleLevel() > $target->highestRoleLevel();
    }

    public function hasTwoFactorEnabled(): bool
    {
        return ! empty($this->two_factor_secret) && $this->two_factor_confirmed_at !== null;
    }

    public function clearPermissionCache(): void
    {
        $this->permissionCache = [];
    }

    public function localizedJobTitle(?string $locale = null): ?string
    {
        $loc = $locale ?? app()->getLocale();

        return $loc === 'ar'
            ? ($this->job_title_ar ?: $this->job_title_en)
            : ($this->job_title_en ?: $this->job_title_ar);
    }
}
