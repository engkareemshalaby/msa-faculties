<?php

namespace App\Services\Import;

class FacultyImportReport
{
    public bool $dryRun;

    public string $sourcePath;

    /**
     * @var array<string, array{
     *     json_slug: string,
     *     faculty_slug: string,
     *     faculty_id: int|null,
     *     status: string,
     *     created: int,
     *     updated: int,
     *     skipped: int,
     *     needs_review: int,
     *     errors: list<string>,
     *     entities: array<string, array{created: int, updated: int, skipped: int, needs_review: int}>
     * }>
     */
    public array $faculties = [];

    /**
     * @var list<string>
     */
    public array $globalErrors = [];

    /**
     * @var list<string>
     */
    public array $notices = [];

    public function __construct(string $sourcePath, bool $dryRun = false)
    {
        $this->sourcePath = $sourcePath;
        $this->dryRun = $dryRun;
    }

    public function initFaculty(string $jsonSlug, string $facultySlug, ?int $facultyId = null): void
    {
        if (! isset($this->faculties[$facultySlug])) {
            $this->faculties[$facultySlug] = [
                'json_slug' => $jsonSlug,
                'faculty_slug' => $facultySlug,
                'faculty_id' => $facultyId,
                'status' => $this->dryRun ? 'dry_run_ok' : 'imported',
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'needs_review' => 0,
                'errors' => [],
                'entities' => [],
            ];
        }
    }

    public function record(string $facultySlug, string $entity, string $outcome, bool $needsReview = false): void
    {
        if (! isset($this->faculties[$facultySlug])) {
            return;
        }

        if (! isset($this->faculties[$facultySlug]['entities'][$entity])) {
            $this->faculties[$facultySlug]['entities'][$entity] = [
                'created' => 0,
                'updated' => 0,
                'skipped' => 0,
                'needs_review' => 0,
            ];
        }

        if (in_array($outcome, ['created', 'updated', 'skipped'], true)) {
            $this->faculties[$facultySlug][$outcome]++;
            $this->faculties[$facultySlug]['entities'][$entity][$outcome]++;
        }

        if ($needsReview) {
            $this->faculties[$facultySlug]['needs_review']++;
            $this->faculties[$facultySlug]['entities'][$entity]['needs_review']++;
        }
    }

    public function addError(string $facultySlug, string $message): void
    {
        if (! isset($this->faculties[$facultySlug])) {
            $this->globalErrors[] = "[{$facultySlug}] {$message}";

            return;
        }

        $this->faculties[$facultySlug]['errors'][] = $message;
    }

    /**
     * @return array{created: int, updated: int, skipped: int, needs_review: int, errors: int}
     */
    public function totals(): array
    {
        $totals = [
            'created' => 0,
            'updated' => 0,
            'skipped' => 0,
            'needs_review' => 0,
            'errors' => count($this->globalErrors),
        ];

        foreach ($this->faculties as $row) {
            $totals['created'] += $row['created'];
            $totals['updated'] += $row['updated'];
            $totals['skipped'] += $row['skipped'];
            $totals['needs_review'] += $row['needs_review'];
            $totals['errors'] += count($row['errors']);
        }

        return $totals;
    }

    public function hasErrors(): bool
    {
        return $this->totals()['errors'] > 0;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'generated_at' => now()->toIso8601String(),
            'source_path' => $this->sourcePath,
            'dry_run' => $this->dryRun,
            'totals' => $this->totals(),
            'notices' => $this->notices,
            'global_errors' => $this->globalErrors,
            'faculties' => array_values($this->faculties),
        ];
    }
}
