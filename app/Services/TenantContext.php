<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Support\Collection;

class TenantContext
{
    private ?Faculty $faculty = null;

    private bool $allFacultiesMode = false;

    private ?string $resolvedBy = null;

    public function setFaculty(?Faculty $faculty, string $resolvedBy = 'session'): void
    {
        $this->faculty = $faculty;
        $this->allFacultiesMode = false;
        $this->resolvedBy = $faculty ? $resolvedBy : null;
    }

    public function setAllFacultiesMode(bool $enabled = true): void
    {
        $this->allFacultiesMode = $enabled;
        if ($enabled) {
            $this->faculty = null;
            $this->resolvedBy = 'all';
        }
    }

    public function clear(): void
    {
        $this->faculty = null;
        $this->allFacultiesMode = false;
        $this->resolvedBy = null;
    }

    public function faculty(): ?Faculty
    {
        return $this->faculty;
    }

    public function facultyId(): ?int
    {
        return $this->faculty?->id;
    }

    public function isAllFaculties(): bool
    {
        return $this->allFacultiesMode;
    }

    public function isResolved(): bool
    {
        return $this->faculty !== null;
    }

    public function resolvedBy(): ?string
    {
        return $this->resolvedBy;
    }

    public function isCentralHost(string $host): bool
    {
        $normalized = strtolower(trim(explode(':', $host)[0]));

        return in_array($normalized, config('tenancy.central_domains', []), true);
    }

    public function resolveFromHost(string $host): ?Faculty
    {
        $normalized = strtolower(trim(explode(':', $host)[0]));

        $domain = Domain::query()
            ->with('faculty')
            ->where('domain', $normalized)
            ->where('is_active', true)
            ->first();

        if ($domain && $domain->faculty && ! $domain->faculty->trashed()) {
            return $domain->faculty;
        }

        $baseDomain = strtolower((string) config('tenancy.base_domain', 'msa-faculties.test'));
        if ($baseDomain !== '' && str_ends_with($normalized, '.'.$baseDomain)) {
            $subdomain = substr($normalized, 0, -(strlen($baseDomain) + 1));
            if ($subdomain !== '' && ! str_contains($subdomain, '.')) {
                return Faculty::query()->where('slug', $subdomain)->first();
            }
        }

        return null;
    }

    /**
     * @return Collection<int, Faculty>
     */
    public function accessibleFaculties(User $user): Collection
    {
        if ($user->hasGlobalAccess()) {
            return Faculty::query()->orderBy('name_en')->get();
        }

        return $user->faculties()->orderBy('name_en')->get();
    }

    /**
     * @return list<int>
     */
    public function accessibleFacultyIds(User $user): array
    {
        return $this->accessibleFaculties($user)->pluck('id')->map(fn ($id): int => (int) $id)->all();
    }
}
