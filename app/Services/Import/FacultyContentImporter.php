<?php

namespace App\Services\Import;

use App\Models\AcademicProgram;
use App\Models\Accreditation;
use App\Models\Department;
use App\Models\Event;
use App\Models\Facility;
use App\Models\Faculty;
use App\Models\FacultySetting;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\MigrationSourceRecord;
use App\Models\News;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Research;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\TenantContext;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Throwable;

class FacultyContentImporter
{
    /**
     * Stable mapping from source package faculty slugs to existing Laravel tenant slugs.
     *
     * @var array<string, string>
     */
    public const SLUG_MAP = [
        'dentistry' => 'dentistry',
        'physical-therapy' => 'physical-therapy',
        'pharmacy' => 'pharmacy',
        'biotechnology' => 'biotechnology',
        'nutrition-food-technology' => 'nutrition',
        'computer-science' => 'cs',
        'arts-and-design' => 'arts-design',
        'management-sciences' => 'management',
        'mass-communication' => 'mass-communication',
        'languages' => 'languages',
    ];

    /**
     * Faculties explicitly protected from modification by this package importer.
     *
     * @var list<string>
     */
    public const PROTECTED_SLUGS = ['engineering'];

    /**
     * Shared university path prefixes that must never be mapped as faculty-specific 301 redirects.
     *
     * @var list<string>
     */
    private const SHARED_UNIVERSITY_PREFIXES = [
        '/msauniversity/admission-guide/',
        '/msauniversity/campus/',
        '/msauniversity/centers-and-units/',
        '/msauniversity/uk-validation',
        '/msauniversity/downloads/',
    ];

    public function __construct(
        private readonly TenantContext $tenantContext,
        private readonly ActivityLogger $activityLogger,
    ) {}

    /**
     * Import one or more faculties from either a consolidated JSON file or a directory containing index.json.
     *
     * @param  list<string>  $onlyFaculties
     *
     * @throws AuthorizationException
     */
    public function import(
        string $sourcePath,
        bool $dryRun = false,
        array $onlyFaculties = [],
        ?User $actor = null,
        bool $allowUpdate = false,
    ): FacultyImportReport {
        $report = new FacultyImportReport($sourcePath, $dryRun);
        $payloads = $this->loadFacultyPayloads($sourcePath);

        $normalizedFilter = array_values(array_filter(array_map(
            fn (string $slug) => $this->resolveTargetSlug(trim(strtolower($slug))),
            $onlyFaculties
        )));

        foreach ($onlyFaculties as $requested) {
            if (in_array(strtolower(trim($requested)), self::PROTECTED_SLUGS, true)) {
                $report->notices[] = "Protected faculty [{$requested}] is excluded from the remaining-faculties importer and was not modified.";
            }
        }

        foreach ($payloads as $payload) {
            $jsonSlug = strtolower(trim((string) ($payload['faculty']['slug'] ?? $payload['metadata']['faculty_slug'] ?? '')));
            if ($jsonSlug === '') {
                $report->globalErrors[] = 'Encountered a faculty payload without a valid faculty.slug.';

                continue;
            }

            if (in_array($jsonSlug, self::PROTECTED_SLUGS, true)) {
                $report->notices[] = "Skipped protected faculty [{$jsonSlug}] — Engineering is maintained separately.";

                continue;
            }

            $targetSlug = $this->resolveTargetSlug($jsonSlug);
            if (! empty($normalizedFilter) && ! in_array($targetSlug, $normalizedFilter, true) && ! in_array($jsonSlug, $normalizedFilter, true)) {
                continue;
            }

            $faculty = Faculty::query()->where('slug', $targetSlug)->first();
            if (! $faculty) {
                $report->initFaculty($jsonSlug, $targetSlug, null);
                $report->addError($targetSlug, "Target faculty tenant [{$targetSlug}] (from JSON slug [{$jsonSlug}]) does not exist in faculties table.");
                $report->faculties[$targetSlug]['status'] = 'missing_tenant';

                continue;
            }

            $this->authorizeActorForFaculty($actor, $faculty);

            $report->initFaculty($jsonSlug, $faculty->slug, $faculty->id);
            $this->importSingleFaculty($faculty, $jsonSlug, $payload, $report, $dryRun, $actor, $allowUpdate);
        }

        return $report;
    }

    public function resolveTargetSlug(string $slug): string
    {
        return self::SLUG_MAP[$slug] ?? $slug;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function loadFacultyPayloads(string $sourcePath): array
    {
        if (is_dir($sourcePath)) {
            $indexPath = rtrim($sourcePath, '/\\').DIRECTORY_SEPARATOR.'index.json';
            if (! is_file($indexPath)) {
                throw new InvalidArgumentException("Directory [{$sourcePath}] does not contain index.json.");
            }

            $index = $this->decodeJsonFile($indexPath);
            $entries = $index['faculties'] ?? $index['metadata']['faculties'] ?? [];
            $payloads = [];

            foreach ($entries as $entry) {
                $file = $entry['file'] ?? null;
                if (! is_string($file) || $file === '') {
                    continue;
                }

                $full = rtrim($sourcePath, '/\\').DIRECTORY_SEPARATOR.basename($file);
                if (! is_file($full)) {
                    throw new InvalidArgumentException("Referenced faculty JSON file not found: {$full}");
                }

                $payloads[] = $this->decodeJsonFile($full);
            }

            return $payloads;
        }

        if (! is_file($sourcePath)) {
            throw new InvalidArgumentException("Import source file not found: {$sourcePath}");
        }

        $decoded = $this->decodeJsonFile($sourcePath);
        if (isset($decoded['faculties']) && is_array($decoded['faculties'])) {
            return array_values($decoded['faculties']);
        }

        if (isset($decoded['faculty']) && is_array($decoded['faculty'])) {
            return [$decoded];
        }

        throw new InvalidArgumentException('Unrecognized MSA faculty import JSON structure.');
    }

    /**
     * @return array<string, mixed>
     */
    private function decodeJsonFile(string $path): array
    {
        $raw = file_get_contents($path);
        if ($raw === false) {
            throw new InvalidArgumentException("Unable to read import file: {$path}");
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            throw new InvalidArgumentException("Invalid JSON syntax in [{$path}]: ".json_last_error_msg());
        }

        return $decoded;
    }

    /**
     * @throws AuthorizationException
     */
    private function authorizeActorForFaculty(?User $actor, Faculty $faculty): void
    {
        if ($actor === null) {
            return;
        }

        if (! $actor->is_active) {
            throw new AuthorizationException("User [{$actor->email}] is inactive and cannot run imports.");
        }

        if ($actor->isSuperAdmin() || $actor->hasGlobalAccess()) {
            return;
        }

        $role = $actor->roleForFaculty($faculty->id);
        if ($role !== null && $role->slug === Role::FACULTY_ADMIN) {
            return;
        }

        throw new AuthorizationException(
            "User [{$actor->email}] does not have Super Admin or Faculty Admin authority for [{$faculty->slug}]."
        );
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function importSingleFaculty(
        Faculty $faculty,
        string $jsonSlug,
        array $payload,
        FacultyImportReport $report,
        bool $dryRun,
        ?User $actor,
        bool $allowUpdate,
    ): void {
        $previousFaculty = $this->tenantContext->faculty();
        $this->tenantContext->setFaculty($faculty);

        try {
            DB::beginTransaction();

            // 1. Validate core faculty identity fields
            $facultyNode = $payload['faculty'] ?? [];
            $nameEn = $this->cleanString($facultyNode['name']['en'] ?? null);
            if ($nameEn === null) {
                $report->addError($faculty->slug, 'Missing required faculty.name.en field.');
                DB::rollBack();
                $report->faculties[$faculty->slug]['status'] = 'validation_failed';

                return;
            }

            // 2. Stage faculty-level draft profile, admission rules, SEO draft, and migration gaps in faculty_settings
            //    (NEVER overwrites live faculties columns or live seo_settings without explicit editorial review)
            $this->importFacultyDraftDossier($faculty, $payload, $report, $allowUpdate);

            // 3. Organizational departments ONLY (never conflated with fields_of_study!)
            $this->importDepartments($faculty, $payload['departments'] ?? [], $report, $allowUpdate);

            // 4. Fields of study (strictly kept separate from departments and academic_programs)
            $this->importFieldsOfStudy($faculty, $payload['fields_of_study'] ?? [], $report, $allowUpdate);

            // 5. Undergraduate academic programs (draft, null preserved for unknown duration/credits)
            $this->importUndergraduatePrograms($faculty, $payload['academic_programs'] ?? [], $report, $allowUpdate);

            // 6. Postgraduate programs / specializations (distinct degree_type = postgraduate, draft)
            $this->importPostgraduatePrograms($faculty, $payload['postgraduate'] ?? [], $report, $allowUpdate);

            // 7. Accreditations (draft, exact dates or null, review_status preserved)
            $this->importAccreditations($faculty, $payload['accreditations'] ?? [], $report, $allowUpdate);

            // 8. Facilities (draft, capacity null, zero invented equipment)
            $this->importFacilities($faculty, $payload['facilities'] ?? [], $report, $allowUpdate);

            // 9. Research portals & labs (draft, research_url preserved, zero fake DOIs)
            $this->importResearch($faculty, $payload['research'] ?? [], $report, $actor, $allowUpdate);

            // 10. News archive sample (draft, no_index=true, title_ar null preserved when missing)
            $this->importNews($faculty, $payload['news'] ?? [], $report, $actor, $allowUpdate);

            // 11. Events archive sample (draft, starts_at ONLY from event_starts_at, NEVER from published_at!)
            $this->importEvents($faculty, $payload['events'] ?? [], $report, $actor, $allowUpdate);

            // 12. Proposed draft pages & disabled draft page sections (never overwrites live pages)
            $this->importDraftPages($faculty, $payload['pages'] ?? [], $report, $actor, $allowUpdate);

            // 13. Menus: legacy_faculty_navigation as inactive legacy reference + proposed_primary as inactive draft
            $this->importMenus($faculty, $payload['menus'] ?? [], $report, $allowUpdate);

            // 14. Provenance inventories: documents (links only), media (links only), source_pages, student_activities, faculty-scoped redirect candidates
            $this->importDocuments($faculty, $payload['documents'] ?? [], $report, $allowUpdate);
            $this->importMediaLinks($faculty, $payload['media'] ?? [], $report, $allowUpdate);
            $this->importStudentActivities($faculty, $payload['student_activities'] ?? [], $report, $allowUpdate);
            $this->importSourcePagesAndRedirects($faculty, $jsonSlug, $payload['source_pages'] ?? [], $report, $allowUpdate);

            if ($dryRun) {
                DB::rollBack();
                $report->faculties[$faculty->slug]['status'] = 'dry_run_ok';
            } else {
                DB::commit();
                $report->faculties[$faculty->slug]['status'] = 'imported';

                $summary = $report->faculties[$faculty->slug];
                $this->activityLogger->log(
                    action: 'import.faculties_draft',
                    subject: $faculty,
                    description: "Draft content import for {$faculty->name_en} ({$jsonSlug} -> {$faculty->slug})",
                    newValues: [
                        'source_path' => basename($report->sourcePath),
                        'json_slug' => $jsonSlug,
                        'created' => $summary['created'],
                        'updated' => $summary['updated'],
                        'skipped' => $summary['skipped'],
                        'needs_review' => $summary['needs_review'],
                        'error_count' => count($summary['errors']),
                    ],
                    facultyId: $faculty->id,
                    actor: $actor,
                );
            }
        } catch (Throwable $e) {
            DB::rollBack();
            $report->addError($faculty->slug, 'Transaction rolled back: '.$e->getMessage());
            $report->faculties[$faculty->slug]['status'] = 'failed';
        } finally {
            if ($previousFaculty !== null) {
                $this->tenantContext->setFaculty($previousFaculty);
            } else {
                $this->tenantContext->clear();
            }
        }
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function importFacultyDraftDossier(
        Faculty $faculty,
        array $payload,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        $dossierBuckets = [
            'profile_draft' => [
                'metadata' => $payload['metadata'] ?? [],
                'faculty' => $payload['faculty'] ?? [],
            ],
            'admission_draft' => $payload['admission'] ?? [],
            'seo_draft' => $payload['seo_settings'] ?? [],
            'migration_gaps' => $payload['migration_gaps'] ?? [],
            'import_guidance' => $payload['import_guidance'] ?? [],
        ];

        foreach ($dossierBuckets as $key => $content) {
            $encoded = json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            $existing = FacultySetting::query()
                ->where('faculty_id', $faculty->id)
                ->where('group', 'migration_draft')
                ->where('key', $key)
                ->first();

            if (! $existing) {
                FacultySetting::query()->create([
                    'faculty_id' => $faculty->id,
                    'group' => 'migration_draft',
                    'key' => $key,
                    'value' => $encoded,
                    'is_encrypted' => false,
                ]);
                $report->record($faculty->slug, 'faculty_draft_dossier', 'created', true);

                continue;
            }

            if ($existing->value === $encoded) {
                $report->record($faculty->slug, 'faculty_draft_dossier', 'skipped', false);

                continue;
            }

            if ($allowUpdate) {
                $existing->update(['value' => $encoded]);
                $report->record($faculty->slug, 'faculty_draft_dossier', 'updated', true);
            } else {
                $report->record($faculty->slug, 'faculty_draft_dossier', 'skipped', false);
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importDepartments(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $nameEn = $this->cleanString($item['name']['en'] ?? null);
            $nameAr = $this->cleanString($item['name']['ar'] ?? null);
            $rawSlug = $this->cleanString($item['slug'] ?? null);
            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'department', $report);

            if ($nameEn === null) {
                $report->addError($faculty->slug, "Department #{$idx} missing name.en.");

                continue;
            }

            $slugEn = Str::slug($rawSlug ?: $nameEn);
            $slugAr = $slugEn.'-ar';
            $hash = $this->computeHash(['department', $slugEn, $nameEn, $nameAr, $sourceUrl]);

            $existing = Department::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where('slug_en', $slugEn)
                ->first();

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, [
                    'name_en' => $nameEn,
                    'name_ar' => $nameAr ?: $nameEn,
                    'source_url' => $sourceUrl,
                    'review_status' => 'draft_review',
                    'source_hash' => $hash,
                    'import_metadata' => [
                        'translation_draft' => true,
                        'imported_from' => 'remaining_faculties_package',
                    ],
                ]);
                $report->record($faculty->slug, 'departments', $outcome, $outcome === 'updated');

                continue;
            }

            Department::query()->create([
                'faculty_id' => $faculty->id,
                'code' => strtoupper(Str::substr(preg_replace('/[^a-zA-Z0-9]/', '', $slugEn) ?: 'DEPT', 0, 10)),
                'name_en' => $nameEn,
                'name_ar' => $nameAr ?: $nameEn,
                'slug_en' => $slugEn,
                'slug_ar' => $slugAr,
                'status' => 'draft',
                'sort_order' => 100 + $idx,
                'source_url' => $sourceUrl,
                'review_status' => 'draft_review',
                'source_hash' => $hash,
                'import_metadata' => [
                    'translation_draft' => true,
                    'imported_from' => 'remaining_faculties_package',
                ],
            ]);
            $report->record($faculty->slug, 'departments', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importFieldsOfStudy(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $nameEn = $this->cleanString($item['name']['en'] ?? null);
            $nameAr = $this->cleanString($item['name']['ar'] ?? null);
            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'field_of_study', $report);

            if ($nameEn === null) {
                $report->addError($faculty->slug, "Field of study #{$idx} missing name.en.");

                continue;
            }

            $this->upsertSourceRecord(
                faculty: $faculty,
                recordType: MigrationSourceRecord::TYPE_FIELD_OF_STUDY,
                keyPayload: [$nameEn, $sourceUrl],
                attributes: [
                    'source_url' => $sourceUrl,
                    'title_en' => $nameEn,
                    'title_ar' => $nameAr,
                    'status' => 'draft',
                    'review_status' => 'field_not_department_or_degree',
                    'metadata' => [
                        'classification' => $item['classification'] ?? 'academic_field_not_independent_degree',
                    ],
                ],
                report: $report,
                entityLabel: 'fields_of_study',
                allowUpdate: $allowUpdate,
                needsReview: true,
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importUndergraduatePrograms(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $nameEn = $this->cleanString($item['name']['en'] ?? null);
            $nameAr = $this->cleanString($item['name']['ar'] ?? null);
            $rawSlug = $this->cleanString($item['slug'] ?? null);
            if ($nameEn === null) {
                $report->addError($faculty->slug, "Undergraduate program #{$idx} missing name.en.");

                continue;
            }

            $slugEn = Str::slug($rawSlug ?: $nameEn);
            $slugAr = $slugEn.'-ar';
            $sourceUrls = is_array($item['source_urls'] ?? null) ? $item['source_urls'] : [];
            $primarySource = $this->validateUrl($sourceUrls[0] ?? null, $faculty->slug, 'academic_program', $report);

            $creditHours = $this->parseNullablePositiveInt($item['credit_hours'] ?? null);
            $academicYearsRaw = $item['academic_years'] ?? null;
            $durationYears = is_int($academicYearsRaw) && $academicYearsRaw > 0 ? $academicYearsRaw : null;

            $reviewStatus = $this->cleanString($item['review_status'] ?? null) ?: 'draft_review';
            $metadata = [
                'degree_level' => $item['degree_level'] ?? 'undergraduate',
                'academic_years_raw' => $academicYearsRaw,
                'internship_years' => $item['internship_years'] ?? null,
                'program_leader_name_en' => $item['program_leader_name_en'] ?? null,
                'specializations' => $item['specializations'] ?? [],
                'source_urls' => $sourceUrls,
                'translation_draft' => true,
            ];
            $hash = $this->computeHash(['ug_program', $slugEn, $nameEn, $nameAr, $creditHours, $academicYearsRaw, $primarySource, $metadata]);

            $existing = AcademicProgram::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where('slug_en', $slugEn)
                ->first();

            $attrs = [
                'degree_type' => 'bachelor',
                'name_en' => $nameEn,
                'name_ar' => $nameAr ?: $nameEn,
                'summary_en' => $this->cleanString($item['summary']['en'] ?? null),
                'summary_ar' => $this->cleanString($item['summary']['ar'] ?? null),
                'duration_years' => $durationYears,
                'credit_hours' => $creditHours,
                'source_url' => $primarySource,
                'review_status' => $reviewStatus,
                'source_hash' => $hash,
                'import_metadata' => $metadata,
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                $report->record($faculty->slug, 'undergraduate_programs', $outcome, $outcome === 'updated');

                continue;
            }

            AcademicProgram::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'department_id' => null,
                'code' => strtoupper(Str::substr(preg_replace('/[^a-zA-Z0-9]/', '', $slugEn) ?: 'UG', 0, 12)),
                'slug_en' => $slugEn,
                'slug_ar' => $slugAr,
                'status' => 'draft',
                'sort_order' => 100 + $idx,
            ]));
            $report->record($faculty->slug, 'undergraduate_programs', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importPostgraduatePrograms(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $nameEn = $this->cleanString($item['name']['en'] ?? null);
            $nameAr = $this->cleanString($item['name']['ar'] ?? null);
            if ($nameEn === null) {
                $report->addError($faculty->slug, "Postgraduate record #{$idx} missing name.en.");

                continue;
            }

            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'postgraduate', $report);
            $slugEn = 'pg-'.Str::limit(Str::slug($nameEn), 150, '');
            $slugAr = $slugEn.'-ar';

            $creditHours = $this->parseNullablePositiveInt($item['credit_hours'] ?? null);
            $minYearsRaw = $item['minimum_years'] ?? null;
            $durationYears = is_int($minYearsRaw) && $minYearsRaw > 0 ? $minYearsRaw : null;

            $reviewStatus = $this->cleanString($item['review_status'] ?? null) ?: 'draft_verify_intake_and_requirements';
            $metadata = [
                'degree_level' => 'postgraduate',
                'minimum_years_raw' => $minYearsRaw,
                'is_fractional_duration' => is_float($minYearsRaw),
                'translation_draft' => true,
            ];
            $hash = $this->computeHash(['pg_program', $slugEn, $nameEn, $nameAr, $creditHours, $minYearsRaw, $sourceUrl]);

            $existing = AcademicProgram::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where('slug_en', $slugEn)
                ->first();

            $attrs = [
                'degree_type' => 'postgraduate',
                'name_en' => $nameEn,
                'name_ar' => $nameAr ?: $nameEn,
                'duration_years' => $durationYears,
                'credit_hours' => $creditHours,
                'source_url' => $sourceUrl,
                'review_status' => $reviewStatus,
                'source_hash' => $hash,
                'import_metadata' => $metadata,
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                $report->record($faculty->slug, 'postgraduate_programs', $outcome, $outcome === 'updated');

                continue;
            }

            AcademicProgram::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'department_id' => null,
                'code' => 'PG-'.($idx + 1),
                'slug_en' => $slugEn,
                'slug_ar' => $slugAr,
                'status' => 'draft',
                'sort_order' => 200 + $idx,
            ]));
            $report->record($faculty->slug, 'postgraduate_programs', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importAccreditations(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $titleEn = $this->cleanString($item['name']['en'] ?? null);
            $titleAr = $this->cleanString($item['name']['ar'] ?? null);
            if ($titleEn === null) {
                $report->addError($faculty->slug, "Accreditation #{$idx} missing name.en.");

                continue;
            }

            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'accreditation', $report);
            $grantedAt = $this->parseNullableDate($item['date_or_coverage_start'] ?? null, $faculty->slug, 'accreditation.date_or_coverage_start', $report);
            $expiresAt = $this->parseNullableDate($item['coverage_end'] ?? null, $faculty->slug, 'accreditation.coverage_end', $report);
            $scopeNote = $this->cleanString($item['scope_note'] ?? null);
            $reviewStatus = $this->cleanString($item['review_status'] ?? null) ?: 'verify_original_certificate_before_publish';

            $identityKey = 'IMP-'.strtoupper(substr(hash('sha256', $faculty->slug.'|'.$titleEn.'|'.($grantedAt ?? '')), 0, 12));
            $hash = $this->computeHash(['accreditation', $titleEn, $titleAr, $grantedAt, $expiresAt, $scopeNote, $sourceUrl]);

            $existing = Accreditation::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where(fn ($q) => $q->where('certificate_number', $identityKey)->orWhere('source_hash', $hash))
                ->first();

            $attrs = [
                'title_en' => $titleEn,
                'title_ar' => $titleAr ?: $titleEn,
                'body_en' => null,
                'body_ar' => null,
                'granted_at' => $grantedAt,
                'expires_at' => $expiresAt,
                'summary_en' => $scopeNote,
                'summary_ar' => null,
                'source_url' => $sourceUrl,
                'review_status' => $reviewStatus,
                'source_hash' => $hash,
                'import_metadata' => [
                    'scope_note' => $scopeNote,
                    'translation_draft' => true,
                ],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                $report->record($faculty->slug, 'accreditations', $outcome, $outcome === 'updated');

                continue;
            }

            Accreditation::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'certificate_number' => $identityKey,
                'status' => 'draft',
                'sort_order' => 100 + $idx,
            ]));
            $report->record($faculty->slug, 'accreditations', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importFacilities(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $nameEn = $this->cleanString($item['name']['en'] ?? null);
            $nameAr = $this->cleanString($item['name']['ar'] ?? null);
            if ($nameEn === null) {
                $report->addError($faculty->slug, "Facility #{$idx} missing name.en.");

                continue;
            }

            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'facility', $report);
            $summaryEn = $this->cleanString($item['summary']['en'] ?? null);
            $summaryAr = $this->cleanString($item['summary']['ar'] ?? null);
            $reviewStatus = $this->cleanString($item['review_status'] ?? null) ?: 'verify_details_and_photos';

            $slugEn = 'imp-'.Str::limit(Str::slug($nameEn), 150, '');
            $slugAr = $slugEn.'-ar';
            $hash = $this->computeHash(['facility', $slugEn, $nameEn, $nameAr, $summaryEn, $summaryAr, $sourceUrl]);

            $existing = Facility::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where('slug_en', $slugEn)
                ->first();

            $attrs = [
                'name_en' => $nameEn,
                'name_ar' => $nameAr ?: $nameEn,
                'description_en' => $summaryEn ? '<p>'.e($summaryEn).'</p>' : null,
                'description_ar' => $summaryAr ? '<p>'.e($summaryAr).'</p>' : null,
                'capacity' => null,
                'equipment_en' => null,
                'equipment_ar' => null,
                'source_url' => $sourceUrl,
                'review_status' => $reviewStatus,
                'source_hash' => $hash,
                'import_metadata' => [
                    'translation_draft' => true,
                ],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                $report->record($faculty->slug, 'facilities', $outcome, $outcome === 'updated');

                continue;
            }

            Facility::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'department_id' => null,
                'slug_en' => $slugEn,
                'slug_ar' => $slugAr,
                'status' => 'draft',
                'sort_order' => 100 + $idx,
            ]));
            $report->record($faculty->slug, 'facilities', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importResearch(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        ?User $actor,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $titleEn = $this->cleanString($item['name']['en'] ?? null);
            $titleAr = $this->cleanString($item['name']['ar'] ?? null);
            if ($titleEn === null) {
                $report->addError($faculty->slug, "Research record #{$idx} missing name.en.");

                continue;
            }

            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'research', $report);
            $slugEn = 'imp-'.Str::limit(Str::slug($titleEn), 150, '');
            $slugAr = $slugEn.'-ar';
            $hash = $this->computeHash(['research', $slugEn, $titleEn, $titleAr, $sourceUrl]);

            $existing = Research::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where('slug_en', $slugEn)
                ->first();

            $attrs = [
                'title_en' => $titleEn,
                'title_ar' => $titleAr ?: $titleEn,
                'doi' => null,
                'publication_year' => null,
                'research_url' => $sourceUrl,
                'source_url' => $sourceUrl,
                'review_status' => 'draft_review',
                'source_hash' => $hash,
                'import_metadata' => [
                    'translation_draft' => true,
                ],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                $report->record($faculty->slug, 'research', $outcome, $outcome === 'updated');

                continue;
            }

            Research::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'department_id' => null,
                'slug_en' => $slugEn,
                'slug_ar' => $slugAr,
                'status' => 'draft',
                'is_featured' => false,
                'author_id' => $actor?->id,
            ]));
            $report->record($faculty->slug, 'research', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importNews(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        ?User $actor,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $titleEn = $this->cleanString($item['title']['en'] ?? null);
            $titleAr = $this->cleanString($item['title']['ar'] ?? null);
            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'news', $report);

            if ($titleEn === null || $sourceUrl === null) {
                $report->addError($faculty->slug, "News #{$idx} missing required title.en or source_url.");

                continue;
            }

            $summaryEn = $this->cleanString($item['summary']['en'] ?? null);
            $summaryAr = $this->cleanString($item['summary']['ar'] ?? null);
            $publishedAt = $this->parseNullableDate($item['published_at'] ?? null, $faculty->slug, 'news.published_at', $report);
            $reviewStatus = $this->cleanString($item['status'] ?? null) ?: 'source_index_only';

            $slugEn = $this->slugFromUrlOrTitle($sourceUrl, $titleEn);
            $slugAr = $titleAr !== null ? $slugEn.'-ar' : null;
            $hash = $this->computeHash(['news', $sourceUrl, $titleEn, $titleAr, $summaryEn, $summaryAr, $publishedAt]);

            $existing = News::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where(fn ($q) => $q->where('source_url', $sourceUrl)->orWhere('slug_en', $slugEn))
                ->first();

            $attrs = [
                'title_en' => $titleEn,
                'title_ar' => $titleAr,
                'excerpt_en' => $summaryEn,
                'excerpt_ar' => $summaryAr,
                'content_en' => $summaryEn ? '<p>'.e($summaryEn).'</p>' : null,
                'content_ar' => $summaryAr ? '<p>'.e($summaryAr).'</p>' : null,
                'published_at' => $publishedAt ? Carbon::parse($publishedAt)->startOfDay() : null,
                'no_index' => true,
                'source_url' => $sourceUrl,
                'review_status' => $reviewStatus,
                'source_hash' => $hash,
                'import_metadata' => [
                    'archive_url' => $item['archive_url'] ?? null,
                    'review_required' => (bool) ($item['review_required'] ?? true),
                    'translation_missing_ar' => $titleAr === null,
                ],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                $report->record($faculty->slug, 'news', $outcome, $outcome === 'updated');

                continue;
            }

            News::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'slug_en' => $slugEn,
                'slug_ar' => $slugAr,
                'status' => 'draft',
                'is_featured' => false,
                'author_id' => $actor?->id,
            ]));
            $report->record($faculty->slug, 'news', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importEvents(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        ?User $actor,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $item) {
            $titleEn = $this->cleanString($item['title']['en'] ?? null);
            $titleAr = $this->cleanString($item['title']['ar'] ?? null);
            $sourceUrl = $this->validateUrl($item['source_url'] ?? null, $faculty->slug, 'event', $report);

            if ($titleEn === null || $sourceUrl === null) {
                $report->addError($faculty->slug, "Event #{$idx} missing required title.en or source_url.");

                continue;
            }

            $summaryEn = $this->cleanString($item['summary']['en'] ?? null);
            $summaryAr = $this->cleanString($item['summary']['ar'] ?? null);
            // CRITICAL: Never fabricate event starts_at from announcement published_at!
            $eventStartsAt = $this->parseNullableDate($item['event_starts_at'] ?? null, $faculty->slug, 'event.event_starts_at', $report);
            $announcementPublishedAt = $this->parseNullableDate($item['published_at'] ?? null, $faculty->slug, 'event.published_at', $report);
            $reviewStatus = $this->cleanString($item['status'] ?? null) ?: 'source_index_only';

            $slugEn = $this->slugFromUrlOrTitle($sourceUrl, $titleEn);
            $slugAr = $titleAr !== null ? $slugEn.'-ar' : null;
            $hash = $this->computeHash(['event', $sourceUrl, $titleEn, $titleAr, $summaryEn, $summaryAr, $eventStartsAt, $announcementPublishedAt]);

            $existing = Event::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where(fn ($q) => $q->where('source_url', $sourceUrl)->orWhere('slug_en', $slugEn))
                ->first();

            $attrs = [
                'title_en' => $titleEn,
                'title_ar' => $titleAr,
                'summary_en' => $summaryEn,
                'summary_ar' => $summaryAr,
                'description_en' => $summaryEn ? '<p>'.e($summaryEn).'</p>' : null,
                'description_ar' => $summaryAr ? '<p>'.e($summaryAr).'</p>' : null,
                'starts_at' => $eventStartsAt ? Carbon::parse($eventStartsAt)->startOfDay() : null,
                'ends_at' => null,
                'published_at' => $announcementPublishedAt ? Carbon::parse($announcementPublishedAt)->startOfDay() : null,
                'source_url' => $sourceUrl,
                'review_status' => $reviewStatus,
                'source_hash' => $hash,
                'import_metadata' => [
                    'archive_url' => $item['archive_url'] ?? null,
                    'announcement_published_at' => $announcementPublishedAt,
                    'review_required' => (bool) ($item['review_required'] ?? true),
                    'starts_at_unknown' => $eventStartsAt === null,
                    'translation_missing_ar' => $titleAr === null,
                ],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                $report->record($faculty->slug, 'events', $outcome, $outcome === 'updated');

                continue;
            }

            Event::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'slug_en' => $slugEn,
                'slug_ar' => $slugAr,
                'status' => 'draft',
                'is_featured' => false,
                'author_id' => $actor?->id,
            ]));
            $report->record($faculty->slug, 'events', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $pages
     */
    private function importDraftPages(
        Faculty $faculty,
        array $pages,
        FacultyImportReport $report,
        ?User $actor,
        bool $allowUpdate,
    ): void {
        foreach ($pages as $idx => $pageData) {
            $rawSlug = $this->cleanString($pageData['slug'] ?? null);
            $titleEn = $this->cleanString($pageData['title']['en'] ?? null);
            $titleAr = $this->cleanString($pageData['title']['ar'] ?? null);
            if ($rawSlug === null || $titleEn === null) {
                $report->addError($faculty->slug, "Page #{$idx} missing slug or title.en.");

                continue;
            }

            $sourceUrl = $this->validateUrl($pageData['source_url'] ?? null, $faculty->slug, 'page', $report);
            $sections = is_array($pageData['sections'] ?? null) ? $pageData['sections'] : [];

            // Never collide with or overwrite live pages; stage proposed import pages under draft-import-*
            $draftSlugEn = 'draft-import-'.Str::slug($rawSlug);
            $draftSlugAr = $draftSlugEn.'-ar';
            $hash = $this->computeHash(['draft_page', $draftSlugEn, $titleEn, $titleAr, $sourceUrl, $sections]);

            $existing = Page::withTrashed()
                ->where('faculty_id', $faculty->id)
                ->where('slug_en', $draftSlugEn)
                ->first();

            $attrs = [
                'title_en' => $titleEn,
                'title_ar' => $titleAr ?: $titleEn,
                'template' => $rawSlug === 'home' ? 'homepage_draft' : 'default',
                'status' => 'draft',
                'is_homepage' => false,
                'no_index' => true,
                'source_url' => $sourceUrl,
                'review_status' => 'draft_proposed_page',
                'source_hash' => $hash,
                'import_metadata' => [
                    'proposed_target_slug' => $rawSlug,
                    'program_slugs' => $pageData['program_slugs'] ?? [],
                ],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                if ($outcome === 'updated' && ! empty($sections)) {
                    $this->syncDraftPageSections($existing, $faculty, $sections);
                }
                $report->record($faculty->slug, 'draft_pages', $outcome, $outcome === 'updated');

                continue;
            }

            $page = Page::query()->create(array_merge($attrs, [
                'faculty_id' => $faculty->id,
                'slug_en' => $draftSlugEn,
                'slug_ar' => $draftSlugAr,
                'author_id' => $actor?->id,
                'sort_order' => 100 + $idx,
            ]));

            if (! empty($sections)) {
                $this->syncDraftPageSections($page, $faculty, $sections);
            }

            $report->record($faculty->slug, 'draft_pages', 'created', true);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $sections
     */
    private function syncDraftPageSections(Page $page, Faculty $faculty, array $sections): void
    {
        $page->sections()->delete();

        foreach ($sections as $sIdx => $sec) {
            $type = $this->cleanString($sec['type'] ?? null) ?: 'rich_text';
            $headingEn = $this->cleanString($sec['heading']['en'] ?? null);
            $headingAr = $this->cleanString($sec['heading']['ar'] ?? null);

            PageSection::query()->create([
                'page_id' => $page->id,
                'faculty_id' => $faculty->id,
                'type' => Str::limit($type, 40, ''),
                'title_en' => $headingEn,
                'title_ar' => $headingAr,
                'content_en' => [
                    'description' => $sec['description']['en'] ?? null,
                    'items' => $sec['items'] ?? null,
                    'cta_url' => $sec['cta_url'] ?? null,
                    'media_url' => $sec['media_url'] ?? null,
                ],
                'content_ar' => [
                    'description' => $sec['description']['ar'] ?? null,
                    'items' => $sec['items'] ?? null,
                    'cta_url' => $sec['cta_url'] ?? null,
                ],
                'settings' => [
                    'draft_import' => true,
                    'source_url' => $sec['source_url'] ?? null,
                    'source_urls' => $sec['source_urls'] ?? null,
                ],
                'sort_order' => $sIdx + 1,
                'is_enabled' => false,
            ]);
        }
    }

    /**
     * @param  array<string, mixed>  $menus
     */
    private function importMenus(
        Faculty $faculty,
        array $menus,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        // A. Legacy faculty navigation menu retained as inactive legacy reference
        if (isset($menus['legacy_faculty_navigation']) && is_array($menus['legacy_faculty_navigation'])) {
            $legacy = $menus['legacy_faculty_navigation'];
            $sourceUrl = $this->validateUrl($legacy['source_url'] ?? null, $faculty->slug, 'menu', $report);
            $items = is_array($legacy['items'] ?? null) ? $legacy['items'] : [];
            $hash = $this->computeHash(['legacy_menu', $sourceUrl, $items]);

            $existing = Menu::query()
                ->where('faculty_id', $faculty->id)
                ->where('slug', 'legacy-faculty-navigation')
                ->first();

            $attrs = [
                'name_en' => $this->cleanString($legacy['name_en'] ?? null) ?: 'Original Faculty Navigation (Legacy Reference)',
                'name_ar' => 'قائمة التنقل الأصلية للكلية (مرجع أرشيفي)',
                'location' => 'legacy_reference',
                'is_active' => false,
                'source_url' => $sourceUrl,
                'review_status' => 'legacy_reference_only',
                'source_hash' => $hash,
                'import_metadata' => [
                    'notes' => $legacy['notes'] ?? null,
                ],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                if ($outcome === 'updated') {
                    $this->rebuildLegacyMenuItems($existing, $faculty, $items);
                }
                $report->record($faculty->slug, 'menus', $outcome, $outcome === 'updated');
            } else {
                $menu = Menu::query()->create(array_merge($attrs, [
                    'faculty_id' => $faculty->id,
                    'slug' => 'legacy-faculty-navigation',
                ]));
                $this->rebuildLegacyMenuItems($menu, $faculty, $items);
                $report->record($faculty->slug, 'menus', 'created', true);
            }
        }

        // B. Proposed primary menu staged as inactive draft (does not replace active main-navigation)
        if (isset($menus['proposed_primary']) && is_array($menus['proposed_primary'])) {
            $proposed = $menus['proposed_primary'];
            $items = is_array($proposed['items'] ?? null) ? $proposed['items'] : [];
            $hash = $this->computeHash(['proposed_primary_menu', $items]);

            $existing = Menu::query()
                ->where('faculty_id', $faculty->id)
                ->where('slug', 'proposed-primary-draft')
                ->first();

            $attrs = [
                'name_en' => 'Proposed Primary Navigation (Draft)',
                'name_ar' => 'القائمة الرئيسية المقترحة (مسودة)',
                'location' => 'primary_draft',
                'is_active' => false,
                'source_url' => null,
                'review_status' => 'draft_proposed_menu',
                'source_hash' => $hash,
                'import_metadata' => ['proposed_items_count' => count($items)],
            ];

            if ($existing) {
                $outcome = $this->reconcileExisting($existing, $hash, $allowUpdate, $attrs);
                if ($outcome === 'updated') {
                    $this->rebuildProposedMenuItems($existing, $faculty, $items);
                }
                $report->record($faculty->slug, 'menus', $outcome, $outcome === 'updated');
            } else {
                $menu = Menu::query()->create(array_merge($attrs, [
                    'faculty_id' => $faculty->id,
                    'slug' => 'proposed-primary-draft',
                ]));
                $this->rebuildProposedMenuItems($menu, $faculty, $items);
                $report->record($faculty->slug, 'menus', 'created', true);
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function rebuildLegacyMenuItems(Menu $menu, Faculty $faculty, array $items, ?int $parentId = null): void
    {
        if ($parentId === null) {
            $menu->items()->delete();
        }

        foreach ($items as $idx => $item) {
            $labelEn = $this->cleanString($item['label_en'] ?? null);
            if ($labelEn === null) {
                continue;
            }

            $url = $this->cleanString($item['source_url'] ?? null);
            $created = MenuItem::query()->create([
                'menu_id' => $menu->id,
                'faculty_id' => $faculty->id,
                'parent_id' => $parentId,
                'label_en' => $labelEn,
                'label_ar' => $this->cleanString($item['label_ar'] ?? null) ?: $labelEn,
                'type' => $url ? 'custom_url' : 'heading',
                'url_en' => $url,
                'url_ar' => $url,
                'target' => '_blank',
                'sort_order' => $idx + 1,
                'is_active' => false,
            ]);

            if (! empty($item['children']) && is_array($item['children'])) {
                $this->rebuildLegacyMenuItems($menu, $faculty, $item['children'], $created->id);
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function rebuildProposedMenuItems(Menu $menu, Faculty $faculty, array $items, ?int $parentId = null): void
    {
        if ($parentId === null) {
            $menu->items()->delete();
        }

        foreach ($items as $idx => $item) {
            $slug = $this->cleanString($item['page_slug'] ?? null);
            $labelEn = $this->cleanString($item['label']['en'] ?? null) ?: ($slug ? Str::title(str_replace('-', ' ', $slug)) : null);
            $labelAr = $this->cleanString($item['label']['ar'] ?? null) ?: $labelEn;
            if ($labelEn === null) {
                continue;
            }

            $url = $slug ? '/'.$slug : null;
            $created = MenuItem::query()->create([
                'menu_id' => $menu->id,
                'faculty_id' => $faculty->id,
                'parent_id' => $parentId,
                'label_en' => $labelEn,
                'label_ar' => $labelAr,
                'type' => $url ? 'custom_url' : 'heading',
                'url_en' => $url,
                'url_ar' => $url,
                'target' => '_self',
                'sort_order' => $idx + 1,
                'is_active' => false,
            ]);

            if (! empty($item['children']) && is_array($item['children'])) {
                $this->rebuildProposedMenuItems($menu, $faculty, $item['children'], $created->id);
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importDocuments(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $doc) {
            $url = $this->validateUrl($doc['url'] ?? null, $faculty->slug, 'document', $report);
            $titleEn = $this->cleanString($doc['title_en'] ?? null);
            if ($url === null || $titleEn === null) {
                $report->addError($faculty->slug, "Document #{$idx} missing required url or title_en.");

                continue;
            }

            $this->upsertSourceRecord(
                faculty: $faculty,
                recordType: MigrationSourceRecord::TYPE_DOCUMENT_LINK,
                keyPayload: [$url, $titleEn],
                attributes: [
                    'source_url' => $url,
                    'title_en' => $titleEn,
                    'status' => 'draft',
                    'review_status' => $this->cleanString($doc['review_status'] ?? null) ?: 'verify_file_version_access',
                    'metadata' => [
                        'source_page_title' => $doc['source_page_title'] ?? null,
                        'source_page_url' => $doc['source_page_url'] ?? null,
                        'format' => $doc['format'] ?? null,
                        'content_status' => $doc['content_status'] ?? 'link_only_not_downloaded',
                        'provider_title' => $doc['provider_title'] ?? null,
                    ],
                ],
                report: $report,
                entityLabel: 'document_links',
                allowUpdate: $allowUpdate,
                needsReview: true,
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importMediaLinks(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $media) {
            $url = $this->validateUrl($media['url'] ?? null, $faculty->slug, 'media', $report);
            $titleEn = $this->cleanString($media['title_en'] ?? null);
            if ($url === null || $titleEn === null) {
                $report->addError($faculty->slug, "Media link #{$idx} missing required url or title_en.");

                continue;
            }

            $this->upsertSourceRecord(
                faculty: $faculty,
                recordType: MigrationSourceRecord::TYPE_MEDIA_LINK,
                keyPayload: [$url, $titleEn],
                attributes: [
                    'source_url' => $url,
                    'title_en' => $titleEn,
                    'status' => 'draft',
                    'review_status' => $this->cleanString($media['status'] ?? null) ?: 'source_link_only_asset_not_copied',
                    'metadata' => [
                        'media_type' => $media['type'] ?? 'image',
                        'source_page_url' => $media['source_page_url'] ?? null,
                        'binary_downloaded' => false,
                    ],
                ],
                report: $report,
                entityLabel: 'media_links',
                allowUpdate: $allowUpdate,
                needsReview: true,
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private function importStudentActivities(
        Faculty $faculty,
        array $items,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($items as $idx => $activity) {
            $nameEn = $this->cleanString($activity['name']['en'] ?? null);
            $nameAr = $this->cleanString($activity['name']['ar'] ?? null);
            $sourceUrl = $this->validateUrl($activity['source_url'] ?? null, $faculty->slug, 'student_activity', $report);

            if ($nameEn === null) {
                $report->addError($faculty->slug, "Student activity #{$idx} missing name.en.");

                continue;
            }

            $this->upsertSourceRecord(
                faculty: $faculty,
                recordType: MigrationSourceRecord::TYPE_STUDENT_ACTIVITY,
                keyPayload: [$nameEn, $sourceUrl],
                attributes: [
                    'source_url' => $sourceUrl,
                    'title_en' => $nameEn,
                    'title_ar' => $nameAr,
                    'status' => 'draft',
                    'review_status' => 'draft_review',
                    'metadata' => ['translation_draft' => true],
                ],
                report: $report,
                entityLabel: 'student_activities',
                allowUpdate: $allowUpdate,
                needsReview: true,
            );
        }
    }

    /**
     * @param  list<array<string, mixed>>  $pages
     */
    private function importSourcePagesAndRedirects(
        Faculty $faculty,
        string $jsonSlug,
        array $pages,
        FacultyImportReport $report,
        bool $allowUpdate,
    ): void {
        foreach ($pages as $idx => $page) {
            $sourceUrl = $this->validateUrl($page['source_url'] ?? null, $faculty->slug, 'source_page', $report);
            $titleEn = $this->cleanString($page['title']['en'] ?? null);
            if ($sourceUrl === null || $titleEn === null) {
                $report->addError($faculty->slug, "Source page #{$idx} missing required source_url or title.en.");

                continue;
            }

            $titleAr = $this->cleanString($page['title']['ar'] ?? null);
            $category = $this->cleanString($page['category'] ?? null) ?: 'uncategorized';
            $legacyPath = $this->extractLegacyPathIfFacultyScoped($sourceUrl, $jsonSlug, $category);

            $this->upsertSourceRecord(
                faculty: $faculty,
                recordType: MigrationSourceRecord::TYPE_SOURCE_PAGE,
                keyPayload: [$sourceUrl, $category],
                attributes: [
                    'source_url' => $sourceUrl,
                    'legacy_path' => $legacyPath,
                    'title_en' => $titleEn,
                    'title_ar' => $titleAr,
                    'summary_en' => $this->cleanString($page['summary']['en'] ?? null),
                    'summary_ar' => $this->cleanString($page['summary']['ar'] ?? null),
                    'status' => 'draft',
                    'review_status' => $this->cleanString($page['content_migration_status'] ?? null) ?: 'inventory_only',
                    'metadata' => [
                        'category' => $category,
                        'verification_status' => $page['verification_status'] ?? null,
                        'requires_editor_review' => (bool) ($page['requires_editor_review'] ?? true),
                        'document_count' => $page['document_count'] ?? null,
                    ],
                ],
                report: $report,
                entityLabel: 'source_pages',
                allowUpdate: $allowUpdate,
                needsReview: (bool) ($page['requires_editor_review'] ?? true),
            );

            // Stage a tenant-scoped 301 redirect candidate ONLY for non-shared faculty legacy paths
            if ($legacyPath !== null) {
                $this->upsertSourceRecord(
                    faculty: $faculty,
                    recordType: MigrationSourceRecord::TYPE_LEGACY_REDIRECT,
                    keyPayload: [$legacyPath],
                    attributes: [
                        'source_url' => $sourceUrl,
                        'legacy_path' => $legacyPath,
                        'title_en' => $titleEn,
                        'title_ar' => $titleAr,
                        'status' => 'draft',
                        'review_status' => 'pending_route_mapping',
                        'metadata' => [
                            'category' => $category,
                            'proposed_status_code' => 301,
                            'activated' => false,
                        ],
                    ],
                    report: $report,
                    entityLabel: 'legacy_redirect_candidates',
                    allowUpdate: $allowUpdate,
                    needsReview: true,
                );
            }
        }
    }

    /**
     * @param  list<mixed>  $keyPayload
     * @param  array<string, mixed>  $attributes
     */
    private function upsertSourceRecord(
        Faculty $faculty,
        string $recordType,
        array $keyPayload,
        array $attributes,
        FacultyImportReport $report,
        string $entityLabel,
        bool $allowUpdate,
        bool $needsReview,
    ): void {
        $identityHash = $this->computeHash(array_merge([$faculty->id, $recordType], $keyPayload));
        $contentHash = $this->computeHash([$identityHash, $attributes]);

        $existing = MigrationSourceRecord::query()
            ->where('faculty_id', $faculty->id)
            ->where('record_type', $recordType)
            ->where('source_hash', $identityHash)
            ->first();

        $attributes['metadata'] = array_merge($attributes['metadata'] ?? [], ['content_hash' => $contentHash]);

        if (! $existing) {
            MigrationSourceRecord::query()->create(array_merge($attributes, [
                'faculty_id' => $faculty->id,
                'record_type' => $recordType,
                'source_hash' => $identityHash,
            ]));
            $report->record($faculty->slug, $entityLabel, 'created', $needsReview);

            return;
        }

        $storedContentHash = is_array($existing->metadata) ? ($existing->metadata['content_hash'] ?? null) : null;
        if ($storedContentHash === $contentHash) {
            $report->record($faculty->slug, $entityLabel, 'skipped', false);

            return;
        }

        if ($allowUpdate) {
            $existing->update($attributes);
            $report->record($faculty->slug, $entityLabel, 'updated', $needsReview);
        } else {
            $report->record($faculty->slug, $entityLabel, 'skipped', false);
        }
    }

    /**
     * Protect existing live/non-imported content from being overwritten; keep re-runs strictly idempotent.
     *
     * @param  array<string, mixed>  $attributes
     */
    private function reconcileExisting(object $existing, string $newHash, bool $allowUpdate, array $attributes): string
    {
        // Pre-existing live/editorial record (never imported by us): NEVER overwrite
        if (empty($existing->source_hash)) {
            return 'skipped';
        }

        // Already imported with identical payload: strictly idempotent skip
        if ($existing->source_hash === $newHash) {
            return 'skipped';
        }

        // Changed payload on an imported draft: update only when explicitly opted in
        if ($allowUpdate && ($existing->status ?? 'draft') === 'draft') {
            $existing->update($attributes);

            return 'updated';
        }

        return 'skipped';
    }

    /**
     * Extract a legacy path ONLY when the URL is a faculty-scoped msa.edu.eg route,
     * explicitly excluding shared university routes (admissions, campus, centers, downloads).
     */
    private function extractLegacyPathIfFacultyScoped(string $url, string $jsonSlug, string $category): ?string
    {
        if ($category === 'shared_reference') {
            return null;
        }

        $parsed = parse_url($url);
        $host = strtolower((string) ($parsed['host'] ?? ''));
        $path = (string) ($parsed['path'] ?? '');

        if ($host !== 'msa.edu.eg' || $path === '') {
            return null;
        }

        foreach (self::SHARED_UNIVERSITY_PREFIXES as $sharedPrefix) {
            if (str_starts_with(strtolower($path), $sharedPrefix)) {
                return null;
            }
        }

        $lowerPath = strtolower($path);
        $isFacultyScoped = str_starts_with($lowerPath, '/msauniversity/faculties/')
            || str_starts_with($lowerPath, '/msauniversity/postgraduate-studies/')
            || str_starts_with($lowerPath, '/msauniversity/category/')
            || str_starts_with($lowerPath, '/msauniversity/tp-event-type/');

        if (! $isFacultyScoped) {
            return null;
        }

        return rtrim($path, '/').'/';
    }

    private function slugFromUrlOrTitle(string $url, string $titleEn): string
    {
        $path = trim((string) (parse_url($url, PHP_URL_PATH) ?? ''), '/');
        $segments = $path !== '' ? explode('/', $path) : [];
        $last = end($segments);
        $base = is_string($last) && $last !== '' ? Str::slug($last) : Str::slug($titleEn);
        $suffix = substr(hash('sha256', $url), 0, 6);

        return Str::limit($base ?: 'item', 165, '').'-'.$suffix;
    }

    private function validateUrl(mixed $value, string $facultySlug, string $context, FacultyImportReport $report): ?string
    {
        $clean = $this->cleanString($value);
        if ($clean === null) {
            return null;
        }

        if (filter_var($clean, FILTER_VALIDATE_URL) === false) {
            $report->addError($facultySlug, "Invalid URL in {$context}: {$clean}");

            return null;
        }

        return Str::limit($clean, 500, '');
    }

    private function parseNullableDate(mixed $value, string $facultySlug, string $context, FacultyImportReport $report): ?string
    {
        $clean = $this->cleanString($value);
        if ($clean === null) {
            return null;
        }

        if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', $clean)) {
            $report->addError($facultySlug, "Non-ISO date in {$context}: {$clean}");

            return null;
        }

        return $clean;
    }

    private function parseNullablePositiveInt(mixed $value): ?int
    {
        if (is_int($value) && $value > 0) {
            return $value;
        }

        if (is_string($value) && ctype_digit($value) && (int) $value > 0) {
            return (int) $value;
        }

        return null;
    }

    private function cleanString(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        return $trimmed === '' ? null : $trimmed;
    }

    /**
     * @param  array<mixed>  $payload
     */
    private function computeHash(array $payload): string
    {
        return hash('sha256', (string) json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }
}
