<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Faculty;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    /**
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public function log(
        string $action,
        ?Model $subject = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $facultyId = null,
        ?User $actor = null
    ): ActivityLog {
        $user = $actor ?? Auth::user();
        $resolvedFacultyId = $facultyId;

        if ($resolvedFacultyId === null && $subject !== null) {
            if ($subject instanceof Faculty) {
                $resolvedFacultyId = (int) $subject->getKey();
            } elseif (isset($subject->faculty_id)) {
                $resolvedFacultyId = (int) $subject->faculty_id;
            }
        }

        if ($resolvedFacultyId === null && app()->bound(TenantContext::class)) {
            $resolvedFacultyId = app(TenantContext::class)->facultyId();
        }

        $request = app()->runningInConsole() ? null : request();

        return ActivityLog::query()->create([
            'user_id' => $user?->getKey(),
            'faculty_id' => $resolvedFacultyId,
            'action' => $action,
            'subject_type' => $subject ? $subject::class : null,
            'subject_id' => $subject?->getKey(),
            'description' => $description,
            'old_values' => $oldValues ? $this->redact($oldValues) : null,
            'new_values' => $newValues ? $this->redact($newValues) : null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request ? mb_substr((string) $request->userAgent(), 0, 500) : null,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public function redact(array $data): array
    {
        $redactedKeys = array_map('strtolower', (array) config('cms.audit_redacted_keys', []));
        $clean = [];

        foreach ($data as $key => $value) {
            $normalizedKey = strtolower((string) $key);
            $shouldRedact = false;

            foreach ($redactedKeys as $needle) {
                if ($normalizedKey === $needle || str_contains($normalizedKey, $needle)) {
                    $shouldRedact = true;
                    break;
                }
            }

            if ($shouldRedact) {
                $clean[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $clean[$key] = $this->redact($value);
            } else {
                $clean[$key] = $value;
            }
        }

        return $clean;
    }
}
