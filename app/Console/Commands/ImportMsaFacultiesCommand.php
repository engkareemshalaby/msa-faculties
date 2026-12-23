<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\Import\FacultyContentImporter;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Throwable;

class ImportMsaFacultiesCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'msa:import-faculties
        {path? : Path to consolidated JSON file or directory containing index.json}
        {--faculty=* : Restrict import to one or more faculty slugs (JSON or tenant slug)}
        {--dry-run : Validate and simulate inside rolled-back per-faculty transactions without saving}
        {--actor= : User email or ID for RBAC permission verification and audit logging}
        {--report= : Optional path to write the structured JSON import report}
        {--allow-update : Allow updating previously imported draft records whose payload changed (never touches live records)}';

    /**
     * @var string
     */
    protected $description = 'Idempotent, tenant-scoped bilingual draft import for MSA faculties with dry-run, provenance, review statuses, and audit logging.';

    public function handle(FacultyContentImporter $importer): int
    {
        $path = $this->resolveSourcePath();
        $dryRun = (bool) $this->option('dry-run');
        $allowUpdate = (bool) $this->option('allow-update');
        $faculties = (array) $this->option('faculty');
        $actor = $this->resolveActor();

        if ($this->option('actor') !== null && $actor === null) {
            $this->error('Specified --actor user was not found.');

            return self::FAILURE;
        }

        $this->info(($dryRun ? '[DRY-RUN] ' : '')."Importing MSA faculty draft package from: {$path}");

        try {
            $report = $importer->import(
                sourcePath: $path,
                dryRun: $dryRun,
                onlyFaculties: $faculties,
                actor: $actor,
                allowUpdate: $allowUpdate,
            );
        } catch (AuthorizationException $e) {
            $this->error('Authorization denied: '.$e->getMessage());

            return self::FAILURE;
        } catch (Throwable $e) {
            $this->error('Import failed: '.$e->getMessage());

            return self::FAILURE;
        }

        foreach ($report->notices as $notice) {
            $this->warn($notice);
        }

        $rows = [];
        foreach ($report->faculties as $row) {
            $rows[] = [
                $row['faculty_slug'],
                $row['json_slug'],
                $row['status'],
                $row['created'],
                $row['updated'],
                $row['skipped'],
                $row['needs_review'],
                count($row['errors']),
            ];
        }

        $this->table(
            ['Tenant Slug', 'Source Slug', 'Status', 'Created', 'Updated', 'Skipped', 'Needs Review', 'Errors'],
            $rows
        );

        $totals = $report->totals();
        $this->line(sprintf(
            'Totals — Created: %d | Updated: %d | Skipped: %d | Needs Review: %d | Errors: %d',
            $totals['created'],
            $totals['updated'],
            $totals['skipped'],
            $totals['needs_review'],
            $totals['errors'],
        ));

        foreach ($report->globalErrors as $err) {
            $this->error($err);
        }

        foreach ($report->faculties as $row) {
            foreach ($row['errors'] as $err) {
                $this->error("[{$row['faculty_slug']}] {$err}");
            }
        }

        $reportPath = $this->option('report');
        if (is_string($reportPath) && trim($reportPath) !== '') {
            $dir = dirname($reportPath);
            if (! is_dir($dir)) {
                File::makeDirectory($dir, 0755, true);
            }
            File::put($reportPath, (string) json_encode($report->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
            $this->info("Import report written to: {$reportPath}");
        }

        return $report->hasErrors() ? self::FAILURE : self::SUCCESS;
    }

    private function resolveSourcePath(): string
    {
        $arg = $this->argument('path');
        if (is_string($arg) && trim($arg) !== '') {
            return $arg;
        }

        $candidates = [
            storage_path('app/import/msa-faculties/MSA_Remaining_Faculties_Content.json'),
            storage_path('app/import/msa-faculties'),
            base_path('MSA_Remaining_Faculties_Content.json'),
        ];

        foreach ($candidates as $candidate) {
            if (is_file($candidate) || (is_dir($candidate) && is_file($candidate.DIRECTORY_SEPARATOR.'index.json'))) {
                return $candidate;
            }
        }

        return base_path('MSA_Remaining_Faculties_Content.json');
    }

    private function resolveActor(): ?User
    {
        $actorOpt = $this->option('actor');
        if (! is_string($actorOpt) || trim($actorOpt) === '') {
            return null;
        }

        $needle = trim($actorOpt);

        return ctype_digit($needle)
            ? User::query()->find((int) $needle)
            : User::query()->where('email', $needle)->first();
    }
}
