<?php

namespace App\Models\Concerns;

use App\Models\Faculty;
use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

trait BelongsToFaculty
{
    public static function bootBelongsToFaculty(): void
    {
        static::creating(function ($model): void {
            if (empty($model->faculty_id) && app()->bound(TenantContext::class)) {
                $facultyId = app(TenantContext::class)->facultyId();
                if ($facultyId !== null) {
                    $model->faculty_id = $facultyId;
                }
            }
        });
    }

    /**
     * @return BelongsTo<Faculty, $this>
     */
    public function faculty(): BelongsTo
    {
        return $this->belongsTo(Faculty::class);
    }

    public function scopeForFaculty(Builder $query, int $facultyId): Builder
    {
        return $query->where($this->getTable().'.faculty_id', $facultyId);
    }

    public function scopeForCurrentTenant(Builder $query, ?User $user = null): Builder
    {
        $tenant = app(TenantContext::class);
        $actor = $user ?? Auth::user();

        if ($tenant->isResolved()) {
            return $query->where($this->getTable().'.faculty_id', $tenant->facultyId());
        }

        if ($tenant->isAllFaculties() && $actor instanceof User && $actor->hasGlobalAccess()) {
            return $query;
        }

        if ($actor instanceof User) {
            if ($actor->hasGlobalAccess()) {
                return $query;
            }

            $ids = $tenant->accessibleFacultyIds($actor);

            return empty($ids)
                ? $query->whereRaw('1 = 0')
                : $query->whereIn($this->getTable().'.faculty_id', $ids);
        }

        return $query->whereRaw('1 = 0');
    }
}
