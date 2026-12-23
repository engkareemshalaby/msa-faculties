<?php

namespace Tests\Feature;

use App\Models\AcademicProgram;
use App\Models\Accreditation;
use App\Models\ActivityLog;
use App\Models\Department;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\FacultySetting;
use App\Models\FacultyUser;
use App\Models\Menu;
use App\Models\MigrationSourceRecord;
use App\Models\News;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Role;
use App\Models\User;
use App\Services\Import\FacultyContentImporter;
use App\Services\TenantContext;
use Database\Seeders\DemoFacultiesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class FacultyContentImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
        $this->seed(DemoFacultiesSeeder::class);
    }

    private function packagePath(): string
    {
        $storageCopy = storage_path('app/import/msa-faculties/MSA_Remaining_Faculties_Content.json');

        return is_file($storageCopy) ? $storageCopy : base_path('MSA_Remaining_Faculties_Content.json');
    }

    public function test_dry_run_validates_all_ten_faculties_without_persisting_changes(): void
    {
        $superAdmin = User::query()->where('is_super_admin', true)->firstOrFail();

        $beforePrograms = AcademicProgram::query()->count();
        $beforeNews = News::query()->count();
        $beforeEvents = Event::query()->count();
        $beforeSourceRecords = MigrationSourceRecord::query()->count();
        $beforeLogs = ActivityLog::query()->where('action', 'import.faculties_draft')->count();

        $this->artisan('msa:import-faculties', [
            'path' => $this->packagePath(),
            '--dry-run' => true,
            '--actor' => $superAdmin->email,
        ])->assertSuccessful();

        $this->assertSame($beforePrograms, AcademicProgram::query()->count());
        $this->assertSame($beforeNews, News::query()->count());
        $this->assertSame($beforeEvents, Event::query()->count());
        $this->assertSame($beforeSourceRecords, MigrationSourceRecord::query()->count());
        $this->assertSame($beforeLogs, ActivityLog::query()->where('action', 'import.faculties_draft')->count());
    }

    public function test_draft_import_is_idempotent_preserves_nulls_protects_engineering_and_separates_concepts(): void
    {
        $superAdmin = User::query()->where('is_super_admin', true)->firstOrFail();
        $engineering = Faculty::query()->where('slug', 'engineering')->firstOrFail();
        $dentistry = Faculty::query()->where('slug', 'dentistry')->firstOrFail();
        $pharmacy = Faculty::query()->where('slug', 'pharmacy')->firstOrFail();
        $cs = Faculty::query()->where('slug', 'cs')->firstOrFail();

        // Pre-existing live record that must NOT be overwritten
        $liveProgram = AcademicProgram::query()->create([
            'faculty_id' => $dentistry->id,
            'code' => 'LIVE-EXISTING',
            'degree_type' => 'bachelor',
            'name_en' => 'Existing Live Dental Program',
            'name_ar' => 'برنامج طب الأسنان المنشور حالياً',
            'slug_en' => 'dental-medicine-surgery',
            'slug_ar' => 'dental-medicine-surgery-ar',
            'status' => 'published',
        ]);

        $engProgramCountBefore = AcademicProgram::query()->where('faculty_id', $engineering->id)->count();
        $engNewsCountBefore = News::query()->where('faculty_id', $engineering->id)->count();

        // First live import run
        $reportPath = storage_path('framework/testing/import-report-test.json');
        $this->artisan('msa:import-faculties', [
            'path' => $this->packagePath(),
            '--actor' => $superAdmin->email,
            '--report' => $reportPath,
        ])->assertSuccessful();

        $this->assertFileExists($reportPath);
        $reportJson = json_decode((string) file_get_contents($reportPath), true);
        $this->assertSame(0, $reportJson['totals']['errors']);
        $this->assertGreaterThan(1000, $reportJson['totals']['created']);
        File::delete($reportPath);

        // Engineering must be 100% untouched
        $this->assertSame($engProgramCountBefore, AcademicProgram::query()->where('faculty_id', $engineering->id)->count());
        $this->assertSame($engNewsCountBefore, News::query()->where('faculty_id', $engineering->id)->count());
        $this->assertSame(0, MigrationSourceRecord::query()->where('faculty_id', $engineering->id)->count());

        // Pre-existing live program must NOT have been overwritten
        $liveProgram->refresh();
        $this->assertSame('published', $liveProgram->status);
        $this->assertSame('Existing Live Dental Program', $liveProgram->name_en);
        $this->assertNull($liveProgram->source_hash);

        // Distinguish fields_of_study from departments on Dentistry (departments=[], fields_of_study=9)
        $this->assertSame(0, Department::query()->where('faculty_id', $dentistry->id)->whereNotNull('source_hash')->count());
        $this->assertSame(9, MigrationSourceRecord::query()
            ->where('faculty_id', $dentistry->id)
            ->where('record_type', MigrationSourceRecord::TYPE_FIELD_OF_STUDY)
            ->count());

        // Computer Science has exactly 2 imported undergraduate awards (no 4 dummy majors)
        $csImportedUg = AcademicProgram::query()
            ->where('faculty_id', $cs->id)
            ->where('degree_type', 'bachelor')
            ->whereNotNull('source_hash')
            ->get();
        $this->assertCount(2, $csImportedUg);
        $this->assertTrue($csImportedUg->every(fn (AcademicProgram $p) => $p->status === 'draft' && $p->credit_hours === null && $p->duration_years === null));

        // Pharmacy PG preserves fractional minimum_years (2.5) without truncating into duration_years
        $pharmPg = AcademicProgram::query()
            ->where('faculty_id', $pharmacy->id)
            ->where('degree_type', 'postgraduate')
            ->whereNotNull('source_hash')
            ->firstOrFail();
        $this->assertSame('draft', $pharmPg->status);
        $this->assertSame(40, $pharmPg->credit_hours);
        $this->assertNull($pharmPg->duration_years);
        $this->assertEquals(2.5, $pharmPg->import_metadata['minimum_years_raw'] ?? null);

        // Events preserve null starts_at when event_starts_at is unknown (never fabricated from published_at)
        $tmdEvent = Event::query()
            ->where('faculty_id', $dentistry->id)
            ->where('title_en', 'like', 'Temporomandibular Disorders%')
            ->firstOrFail();
        $this->assertSame('draft', $tmdEvent->status);
        $this->assertNull($tmdEvent->starts_at);

        $photoDayEvent = Event::query()
            ->where('faculty_id', $dentistry->id)
            ->where('title_en', 'Photo Day – Class of 2026 Graduates')
            ->firstOrFail();
        $this->assertSame('2026-07-09', $photoDayEvent->starts_at?->toDateString());

        // Missing Arabic title stays null (no invented Arabic translation)
        $indexOnlyNews = News::query()
            ->where('faculty_id', $dentistry->id)
            ->where('review_status', 'source_index_only')
            ->firstOrFail();
        $this->assertSame('draft', $indexOnlyNews->status);
        $this->assertNull($indexOnlyNews->title_ar);
        $this->assertTrue($indexOnlyNews->no_index);

        // Proposed pages & sections imported ONLY as drafts and disabled
        $draftHome = Page::query()
            ->where('faculty_id', $dentistry->id)
            ->where('slug_en', 'draft-import-home')
            ->firstOrFail();
        $this->assertSame('draft', $draftHome->status);
        $this->assertFalse($draftHome->is_homepage);
        $this->assertTrue($draftHome->no_index);
        $this->assertGreaterThan(0, $draftHome->sections()->count());
        $this->assertSame(0, PageSection::query()->where('page_id', $draftHome->id)->where('is_enabled', true)->count());

        // Legacy faculty navigation retained as inactive legacy reference
        $legacyMenu = Menu::query()
            ->where('faculty_id', $dentistry->id)
            ->where('slug', 'legacy-faculty-navigation')
            ->firstOrFail();
        $this->assertFalse($legacyMenu->is_active);
        $this->assertSame('legacy_reference', $legacyMenu->location);
        $this->assertGreaterThan(10, $legacyMenu->items()->count());

        // Faculty draft dossier staged in faculty_settings without clobbering live faculty table
        $this->assertTrue(FacultySetting::query()
            ->where('faculty_id', $dentistry->id)
            ->where('group', 'migration_draft')
            ->where('key', 'profile_draft')
            ->exists());

        // Shared university paths MUST NEVER be staged as faculty-scoped legacy redirect candidates
        $badRedirects = MigrationSourceRecord::query()
            ->where('record_type', MigrationSourceRecord::TYPE_LEGACY_REDIRECT)
            ->where(function ($q): void {
                $q->where('legacy_path', 'like', '/msauniversity/admission-guide/%')
                    ->orWhere('legacy_path', 'like', '/msauniversity/campus/%')
                    ->orWhere('legacy_path', 'like', '/msauniversity/centers-and-units/%');
            })
            ->count();
        $this->assertSame(0, $badRedirects);

        // Activity log recorded for all 10 faculties
        $this->assertSame(10, ActivityLog::query()->where('action', 'import.faculties_draft')->count());

        // Second run must be 100% idempotent (0 created, 0 updated, 0 errors)
        $importer = app(FacultyContentImporter::class);
        $secondReport = $importer->import(
            sourcePath: $this->packagePath(),
            dryRun: false,
            actor: $superAdmin,
        );
        $this->assertSame(0, $secondReport->totals()['created']);
        $this->assertSame(0, $secondReport->totals()['updated']);
        $this->assertSame(0, $secondReport->totals()['errors']);
        $this->assertGreaterThan(1000, $secondReport->totals()['skipped']);
    }

    public function test_importer_enforces_rbac_and_strict_tenant_isolation(): void
    {
        $cs = Faculty::query()->where('slug', 'cs')->firstOrFail();
        $dentistry = Faculty::query()->where('slug', 'dentistry')->firstOrFail();
        $facultyAdminRole = Role::query()->where('slug', Role::FACULTY_ADMIN)->firstOrFail();
        $editorRole = Role::query()->where('slug', Role::CONTENT_EDITOR)->firstOrFail();
        $superAdmin = User::query()->where('is_super_admin', true)->firstOrFail();

        $csAdmin = User::factory()->create(['is_active' => true]);
        FacultyUser::query()->create([
            'faculty_id' => $cs->id,
            'user_id' => $csAdmin->id,
            'role_id' => $facultyAdminRole->id,
            'is_primary' => true,
        ]);

        $csEditor = User::factory()->create(['is_active' => true]);
        FacultyUser::query()->create([
            'faculty_id' => $cs->id,
            'user_id' => $csEditor->id,
            'role_id' => $editorRole->id,
            'is_primary' => true,
        ]);

        $importer = app(FacultyContentImporter::class);

        // 1. Faculty Admin for CS CAN import computer-science (-> cs)
        $csReport = $importer->import(
            sourcePath: $this->packagePath(),
            dryRun: false,
            onlyFaculties: ['computer-science'],
            actor: $csAdmin,
        );
        $this->assertSame(0, $csReport->totals()['errors']);
        $this->assertArrayHasKey('cs', $csReport->faculties);
        $this->assertCount(1, $csReport->faculties);

        // 2. Faculty Admin for CS CANNOT import Dentistry (AuthorizationException)
        $this->expectException(AuthorizationException::class);
        try {
            $importer->import(
                sourcePath: $this->packagePath(),
                dryRun: false,
                onlyFaculties: ['dentistry'],
                actor: $csAdmin,
            );
        } finally {
            // 3. Content Editor CANNOT import even their own faculty
            $this->artisan('msa:import-faculties', [
                'path' => $this->packagePath(),
                '--faculty' => ['computer-science'],
                '--actor' => $csEditor->email,
            ])->assertFailed();

            // 4. Super Admin imports Dentistry too; verify CS Admin tenant queries NEVER see Dentistry records
            $importer->import(
                sourcePath: $this->packagePath(),
                dryRun: false,
                onlyFaculties: ['dentistry'],
                actor: $superAdmin,
            );

            app(TenantContext::class)->clear();

            $visibleSourceFacultyIds = MigrationSourceRecord::query()
                ->forCurrentTenant($csAdmin)
                ->distinct()
                ->pluck('faculty_id')
                ->all();
            $this->assertSame([$cs->id], $visibleSourceFacultyIds);

            $visibleAccreditationFacultyIds = Accreditation::query()
                ->forCurrentTenant($csAdmin)
                ->distinct()
                ->pluck('faculty_id')
                ->all();
            $this->assertSame([$cs->id], $visibleAccreditationFacultyIds);
        }
    }

    public function test_importer_supports_directory_package_and_reports_validation_errors(): void
    {
        $superAdmin = User::query()->where('is_super_admin', true)->firstOrFail();
        $tmpDir = storage_path('framework/testing/msa-import-dir-'.uniqid());
        File::makeDirectory($tmpDir, 0755, true);

        try {
            File::put($tmpDir.'/index.json', (string) json_encode([
                'faculties' => [
                    ['slug' => 'languages', 'file' => 'languages.json'],
                    ['slug' => 'engineering', 'file' => 'engineering.json'],
                ],
            ]));

            File::put($tmpDir.'/engineering.json', (string) json_encode([
                'faculty' => ['slug' => 'engineering', 'name' => ['en' => 'Faculty of Engineering']],
            ]));

            File::put($tmpDir.'/languages.json', (string) json_encode([
                'faculty' => [
                    'slug' => 'languages',
                    'name' => ['en' => 'Faculty of Languages', 'ar' => 'كلية اللغات'],
                ],
                'accreditations' => [
                    [
                        'name' => ['en' => 'Bad Date Accreditation'],
                        'date_or_coverage_start' => 'not-a-date',
                        'source_url' => 'not-a-valid-url',
                    ],
                ],
                'news' => [
                    [
                        'title' => ['en' => 'Missing URL News'],
                        'source_url' => null,
                    ],
                ],
            ]));

            $report = app(FacultyContentImporter::class)->import(
                sourcePath: $tmpDir,
                dryRun: true,
                actor: $superAdmin,
            );

            $this->assertArrayNotHasKey('engineering', $report->faculties);
            $this->assertNotEmpty($report->notices);
            $this->assertTrue($report->hasErrors());
            $this->assertGreaterThanOrEqual(3, count($report->faculties['languages']['errors']));
        } finally {
            File::deleteDirectory($tmpDir);
        }
    }
}
