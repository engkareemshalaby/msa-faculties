<?php

namespace App\Services;

use App\Models\ContentRevision;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class RevisionService
{
    public function record(Model $model, ?string $note = null): ContentRevision
    {
        $latest = ContentRevision::query()
            ->where('revisable_type', $model::class)
            ->where('revisable_id', $model->getKey())
            ->max('version') ?? 0;

        return ContentRevision::query()->create([
            'revisable_type' => $model::class,
            'revisable_id' => $model->getKey(),
            'faculty_id' => isset($model->faculty_id) ? (int) $model->faculty_id : null,
            'user_id' => Auth::id(),
            'version' => ((int) $latest) + 1,
            'snapshot' => $model->toArray(),
            'note' => $note,
        ]);
    }
}
