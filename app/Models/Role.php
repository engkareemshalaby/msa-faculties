<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasBilingualAttributes, HasFactory;

    public const SUPER_ADMIN = 'super_admin';

    public const E_CONTENT_ADMIN = 'e_content_admin';

    public const FACULTY_ADMIN = 'faculty_admin';

    public const CONTENT_EDITOR = 'content_editor';

    public const CONTENT_REVIEWER = 'content_reviewer';

    public const ANALYST = 'analyst';

    public const SCOPE_GLOBAL = 'global';

    public const SCOPE_FACULTY = 'faculty';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'display_name_en',
        'display_name_ar',
        'description_en',
        'description_ar',
        'scope',
        'is_system',
        'level',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_system' => 'boolean',
            'level' => 'integer',
        ];
    }

    /**
     * @return BelongsToMany<Permission, $this>
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'permission_role');
    }

    /**
     * @return BelongsToMany<User, $this>
     */
    public function globalUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'role_user');
    }

    /**
     * @return HasMany<FacultyUser, $this>
     */
    public function facultyAssignments(): HasMany
    {
        return $this->hasMany(FacultyUser::class);
    }

    public function isProtected(): bool
    {
        return $this->slug === self::SUPER_ADMIN || $this->is_system;
    }
}
