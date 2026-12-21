<?php

namespace App\Http\Controllers\Admin\Concerns;

use App\Models\User;
use App\Services\TenantContext;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

trait HandlesTenantScope
{
    protected function resolveFacultyIdForWrite(Request $request): int
    {
        $tenant = app(TenantContext::class);
        /** @var User $user */
        $user = Auth::user();

        if ($tenant->isResolved()) {
            $facultyId = (int) $tenant->facultyId();
            if (! $user->canAccessFaculty($facultyId)) {
                abort(403, __('cms.errors.unauthorized_faculty'));
            }

            return $facultyId;
        }

        $requested = (int) $request->input('faculty_id');
        if ($requested > 0) {
            if (! $user->canAccessFaculty($requested)) {
                abort(403, __('cms.errors.unauthorized_faculty'));
            }

            return $requested;
        }

        abort(422, __('cms.errors.select_faculty_first'));
    }

    protected function assertBelongsToAccessibleTenant(Model $model): void
    {
        /** @var User $user */
        $user = Auth::user();
        $tenant = app(TenantContext::class);
        $recordFacultyId = isset($model->faculty_id) ? (int) $model->faculty_id : null;

        if ($recordFacultyId === null) {
            if (! $user->hasGlobalAccess()) {
                abort(403, __('cms.errors.forbidden'));
            }

            return;
        }

        if (! $user->canAccessFaculty($recordFacultyId)) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }

        if ($tenant->isResolved() && $tenant->facultyId() !== $recordFacultyId) {
            abort(403, __('cms.errors.unauthorized_faculty'));
        }
    }

    protected function uniqueSlug(string $modelClass, int $facultyId, string $column, string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source);
        if ($base === '') {
            $base = 'item-'.strtolower(Str::random(6));
        }

        $slug = $base;
        $counter = 2;

        while (true) {
            $query = $modelClass::withTrashed()
                ->where('faculty_id', $facultyId)
                ->where($column, $slug);

            if ($ignoreId !== null) {
                $query->where('id', '!=', $ignoreId);
            }

            if (! $query->exists()) {
                return $slug;
            }

            $slug = $base.'-'.$counter;
            $counter++;
        }
    }
}
