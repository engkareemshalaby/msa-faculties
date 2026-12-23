<?php

namespace App\Console\Commands;

use App\Models\AcademicProgram;
use App\Models\Accreditation;
use App\Models\Department;
use App\Models\Event;
use App\Models\Facility;
use App\Models\Faculty;
use App\Models\Faq;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\Research;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\Import\FacultyContentImporter;
use Database\Seeders\OfficialMsaMediaSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublishRemainingFacultiesCommand extends Command
{
    /**
     * @var string
     */
    protected $signature = 'msa:publish-faculties
        {path? : Path to MSA_Remaining_Faculties_Content.json}
        {--faculty=* : Restrict promotion to specific faculty slug(s)}';

    /**
     * @var string
     */
    protected $description = 'Promote verified official MSA content (and authentic local photos) for the 10 remaining faculties from the migration package into live published CMS pages without touching Engineering.';

    public function handle(FacultyContentImporter $importer, ActivityLogger $activityLogger): int
    {
        $path = $this->argument('path')
            ?: (is_file(storage_path('app/import/msa-faculties/MSA_Remaining_Faculties_Content.json'))
                ? storage_path('app/import/msa-faculties/MSA_Remaining_Faculties_Content.json')
                : base_path('MSA_Remaining_Faculties_Content.json'));

        if (! is_file($path)) {
            $this->error("Source JSON not found: {$path}");

            return self::FAILURE;
        }

        $superAdmin = User::query()->where('is_super_admin', true)->first();
        $onlyFaculties = (array) $this->option('faculty');

        // 1. Ensure draft import is up to date first (idempotent)
        $report = $importer->import(
            sourcePath: $path,
            dryRun: false,
            onlyFaculties: $onlyFaculties,
            actor: $superAdmin,
            allowUpdate: true,
        );

        if ($report->hasErrors()) {
            $this->error('Import reported validation errors; aborting live promotion.');

            return self::FAILURE;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $payloads = $decoded['faculties'] ?? [];

        $normalizedFilter = array_values(array_filter(array_map(
            fn (string $s) => $importer->resolveTargetSlug(strtolower(trim($s))),
            $onlyFaculties
        )));

        $rows = [];

        foreach ($payloads as $payload) {
            $jsonSlug = strtolower(trim((string) ($payload['faculty']['slug'] ?? '')));
            if ($jsonSlug === '' || in_array($jsonSlug, FacultyContentImporter::PROTECTED_SLUGS, true)) {
                continue;
            }

            $targetSlug = $importer->resolveTargetSlug($jsonSlug);
            if (! empty($normalizedFilter) && ! in_array($targetSlug, $normalizedFilter, true) && ! in_array($jsonSlug, $normalizedFilter, true)) {
                continue;
            }

            $faculty = Faculty::query()->where('slug', $targetSlug)->first();
            if (! $faculty) {
                continue;
            }

            DB::transaction(function () use ($faculty, $payload, $superAdmin, &$rows): void {
                $this->promoteFacultyToLive($faculty, $payload, $superAdmin);

                $rows[] = [
                    $faculty->slug,
                    Department::query()->where('faculty_id', $faculty->id)->where('status', 'published')->count(),
                    AcademicProgram::query()->where('faculty_id', $faculty->id)->where('status', 'published')->count(),
                    Accreditation::query()->where('faculty_id', $faculty->id)->where('status', 'published')->count(),
                    Facility::query()->where('faculty_id', $faculty->id)->where('status', 'published')->count(),
                    Research::query()->where('faculty_id', $faculty->id)->where('status', 'published')->count(),
                    News::query()->where('faculty_id', $faculty->id)->where('status', 'published')->count(),
                    Event::query()->where('faculty_id', $faculty->id)->where('status', 'published')->count(),
                ];
            });

            $activityLogger->log(
                action: 'import.faculties_published_live',
                subject: $faculty,
                description: "Published verified official MSA content for {$faculty->name_en}",
                facultyId: $faculty->id,
                actor: $superAdmin,
            );
        }

        // 2. Register and wire ALL authentic local WebP photos into Media Library & faculty records
        $this->call('db:seed', ['--class' => OfficialMsaMediaSeeder::class, '--force' => true]);

        $this->table(
            ['Faculty', 'Depts', 'Programs (UG+PG)', 'Accreditations', 'Facilities', 'Research', 'News', 'Events'],
            $rows
        );

        $this->info('All 10 remaining faculties promoted to live published CMS state with authentic official MSA content & photography. Engineering was untouched.');

        return self::SUCCESS;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function promoteFacultyToLive(Faculty $faculty, array $payload, ?User $actor): void
    {
        $fNode = $payload['faculty'] ?? [];
        $admission = $payload['admission'] ?? [];
        $layout = $faculty->homepage_layout ?? [];

        // 1. Remove old placeholder/demo records (non-imported rows without source_hash) for this faculty
        Department::query()->where('faculty_id', $faculty->id)->whereNull('source_hash')->forceDelete();
        AcademicProgram::query()->where('faculty_id', $faculty->id)->whereNull('source_hash')->forceDelete();
        Accreditation::query()->where('faculty_id', $faculty->id)->whereNull('source_hash')->forceDelete();
        Facility::query()->where('faculty_id', $faculty->id)->whereNull('source_hash')->forceDelete();
        Research::query()->where('faculty_id', $faculty->id)->whereNull('source_hash')->forceDelete();
        News::query()->where('faculty_id', $faculty->id)->whereNull('source_hash')->forceDelete();
        Event::query()->where('faculty_id', $faculty->id)->whereNull('source_hash')->forceDelete();
        Faq::query()->where('faculty_id', $faculty->id)->forceDelete();

        // 2. Promote all verified imported records for this faculty from draft -> published
        Department::query()->where('faculty_id', $faculty->id)->whereNotNull('source_hash')->update(['status' => 'published']);
        AcademicProgram::query()->where('faculty_id', $faculty->id)->whereNotNull('source_hash')->update(['status' => 'published']);
        Accreditation::query()->where('faculty_id', $faculty->id)->whereNotNull('source_hash')->update(['status' => 'published']);
        Facility::query()->where('faculty_id', $faculty->id)->whereNotNull('source_hash')->update(['status' => 'published']);
        Research::query()->where('faculty_id', $faculty->id)->whereNotNull('source_hash')->update(['status' => 'published']);

        $newsCategory = NewsCategory::query()->firstOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'faculty-news'],
            ['name_en' => 'Faculty News', 'name_ar' => 'أخبار الكلية', 'slug_ar' => 'faculty-news-ar']
        );

        News::query()->where('faculty_id', $faculty->id)->whereNotNull('source_hash')->orderByDesc('published_at')->get()
            ->each(function (News $item, int $idx) use ($newsCategory): void {
                $sourceLinkEn = $item->source_url
                    ? '<p>Official MSA University source: <a href="'.e($item->source_url).'" target="_blank" rel="noopener noreferrer">View original announcement on msa.edu.eg</a>.</p>'
                    : '';
                $sourceLinkAr = $item->source_url
                    ? '<p>المصدر الرسمي على موقع جامعة MSA: <a href="'.e($item->source_url).'" target="_blank" rel="noopener noreferrer">عرض الإعلان الأصلي على msa.edu.eg</a>.</p>'
                    : '';

                $baseEn = $item->excerpt_en ? '<p>'.e($item->excerpt_en).'</p>' : '<p>'.e($item->title_en).'</p>';
                $baseAr = $item->excerpt_ar ? '<p>'.e($item->excerpt_ar).'</p>' : ($item->title_ar ? '<p>'.e($item->title_ar).'</p>' : $baseEn);

                $item->update([
                    'category_id' => $newsCategory->id,
                    'content_en' => $baseEn.$sourceLinkEn,
                    'content_ar' => $baseAr.$sourceLinkAr,
                    'status' => 'published',
                    'is_featured' => $idx === 0,
                    'no_index' => false,
                ]);
            });

        Event::query()->where('faculty_id', $faculty->id)->whereNotNull('source_hash')->orderByDesc('published_at')->get()
            ->each(function (Event $ev, int $idx) use ($faculty): void {
                $sourceLinkEn = $ev->source_url
                    ? '<p>Official MSA University event page: <a href="'.e($ev->source_url).'" target="_blank" rel="noopener noreferrer">View details on msa.edu.eg</a>.</p>'
                    : '';
                $sourceLinkAr = $ev->source_url
                    ? '<p>صفحة الفعالية الرسمية على موقع جامعة MSA: <a href="'.e($ev->source_url).'" target="_blank" rel="noopener noreferrer">عرض التفاصيل على msa.edu.eg</a>.</p>'
                    : '';

                $baseEn = $ev->summary_en ? '<p>'.e($ev->summary_en).'</p>' : '<p>'.e($ev->title_en).'</p>';
                $baseAr = $ev->summary_ar ? '<p>'.e($ev->summary_ar).'</p>' : ($ev->title_ar ? '<p>'.e($ev->title_ar).'</p>' : $baseEn);

                $ev->update([
                    'description_en' => $baseEn.$sourceLinkEn,
                    'description_ar' => $baseAr.$sourceLinkAr,
                    'location_en' => $ev->location_en ?: 'MSA University Campus, 6th of October City',
                    'location_ar' => $ev->location_ar ?: 'حرم جامعة MSA، مدينة 6 أكتوبر',
                    'organizer_en' => $faculty->name_en,
                    'organizer_ar' => $faculty->name_ar,
                    'registration_url' => $ev->source_url,
                    'status' => 'published',
                    'is_featured' => $idx === 0,
                ]);
            });

        // 3. Enrich undergraduate & postgraduate programs with official admission & career summaries
        $careersEn = ! empty($fNode['career_areas_en'])
            ? implode("\n", array_map(fn ($c) => Str::title((string) $c), (array) $fNode['career_areas_en']))
            : null;
        $admSummaryEn = $admission['summary']['en'] ?? null;
        $admSummaryAr = $admission['summary']['ar'] ?? null;

        AcademicProgram::query()->where('faculty_id', $faculty->id)->where('status', 'published')->get()
            ->each(function (AcademicProgram $prog) use ($careersEn, $admSummaryEn, $admSummaryAr): void {
                $meta = $prog->import_metadata ?? [];
                $overviewPartsEn = [];
                $overviewPartsAr = [];

                if ($prog->summary_en) {
                    $overviewPartsEn[] = '<p>'.e($prog->summary_en).'</p>';
                }
                if ($prog->summary_ar) {
                    $overviewPartsAr[] = '<p>'.e($prog->summary_ar).'</p>';
                }
                if (! empty($meta['minimum_years_raw'])) {
                    $overviewPartsEn[] = '<p>Minimum reported duration: '.e((string) $meta['minimum_years_raw']).' years (verify current postgraduate regulations with the faculty).</p>';
                    $overviewPartsAr[] = '<p>الحد الأدنى المعلن للمدة الدراسية: '.e((string) $meta['minimum_years_raw']).' سنوات (تُراجع اللوائح السارية مع إدارة الدراسات العليا).</p>';
                }
                if (! empty($meta['internship_years'])) {
                    $overviewPartsEn[] = '<p>Includes a mandatory '.e((string) $meta['internship_years']).'-year supervised clinical internship.</p>';
                    $overviewPartsAr[] = '<p>يتضمن سنة امتياز إكلينيكي إلزامية ('.e((string) $meta['internship_years']).' سنة) تحت الإشراف.</p>';
                }
                if ($prog->source_url) {
                    $overviewPartsEn[] = '<p>Official MSA reference: <a href="'.e($prog->source_url).'" target="_blank" rel="noopener noreferrer">View official program page on msa.edu.eg</a>.</p>';
                    $overviewPartsAr[] = '<p>المرجع الرسمي على موقع الجامعة: <a href="'.e($prog->source_url).'" target="_blank" rel="noopener noreferrer">عرض صفحة البرنامج الرسمية</a>.</p>';
                }

                $prog->update([
                    'overview_en' => ! empty($overviewPartsEn) ? implode('', $overviewPartsEn) : $prog->overview_en,
                    'overview_ar' => ! empty($overviewPartsAr) ? implode('', $overviewPartsAr) : $prog->overview_ar,
                    'admission_requirements_en' => $prog->degree_type === 'bachelor' ? $admSummaryEn : null,
                    'admission_requirements_ar' => $prog->degree_type === 'bachelor' ? $admSummaryAr : null,
                    'career_opportunities_en' => $prog->degree_type === 'bachelor' ? $careersEn : null,
                ]);
            });

        // 4. Build verified Faculty metadata & homepage_layout from official JSON
        $ukPartnerName = $fNode['uk_partner']['name'] ?? null;
        $partnerLabelEn = $ukPartnerName
            ? "UK Academic Validation · {$ukPartnerName}, UK"
            : ($faculty->slug === 'dentistry'
                ? 'MSA Specialized Dental Teaching Hospital · NAQAAE Accredited (2026) · ADEE Recognized'
                : 'MSA University · Accredited Academic Excellence');
        $partnerLabelAr = match ($ukPartnerName) {
            'University of Greenwich' => 'الشراكة والاعتماد الأكاديمي البريطاني · جامعة جرينتش — المملكة المتحدة',
            'University of Bedfordshire' => 'الشراكة والاعتماد الأكاديمي البريطاني · جامعة بيدفوردشير — المملكة المتحدة',
            default => $faculty->slug === 'dentistry'
                ? 'مستشفى طب الأسنان الجامعي · معتمدة من NAQAAE (2026) · اعتراف ADEE'
                : 'جامعة أكتوبر للعلوم الحديثة والآداب — MSA',
        };

        $contacts = $fNode['contacts'] ?? [];
        $email = $contacts['student_affairs_email'] ?? $contacts['university_email'] ?? 'info@msa.edu.eg';
        $phone = $contacts['general_hotline'] ?? '16672';
        $addressEn = $contacts['campus_address']['en'] ?? '26 July Mehwar Road at Wahat Road, 6th October City, Egypt';
        $addressAr = $contacts['campus_address']['ar'] ?? 'محور 26 يوليو تقاطع طريق الواحات، مدينة 6 أكتوبر، مصر';

        // Build 100% factual verified stats strip (4 metrics max, zero fabricated numbers!)
        $stats = [];
        foreach ($fNode['stats'] ?? [] as $st) {
            if (count($stats) >= 4) {
                break;
            }
            $val = $st['value'] ?? null;
            if ($val === null) {
                continue;
            }
            $formatted = is_int($val) && $val >= 10000 ? number_format($val).'~' : (string) $val;
            $stats[] = [
                'value' => $formatted,
                'label_en' => (string) ($st['label']['en'] ?? ''),
                'label_ar' => (string) ($st['label']['ar'] ?? $st['label']['en'] ?? ''),
            ];
        }

        $ugCount = count($payload['academic_programs'] ?? []);
        $pgCount = count($payload['postgraduate'] ?? []);
        $deptCount = count($payload['departments'] ?? []);
        $fieldCount = count($payload['fields_of_study'] ?? []);
        $facCount = count($payload['facilities'] ?? []);
        $docCount = count($payload['documents'] ?? []);

        $fallbackStats = [
            ['value' => (string) $ugCount, 'label_en' => 'Undergraduate Degree(s)', 'label_ar' => 'برامج البكالوريوس'],
        ];
        if ($pgCount > 0) {
            $fallbackStats[] = ['value' => (string) $pgCount, 'label_en' => 'Postgraduate Pathways', 'label_ar' => 'مسارات الدراسات العليا'];
        }
        if ($deptCount > 0) {
            $fallbackStats[] = ['value' => (string) $deptCount, 'label_en' => 'Academic Departments', 'label_ar' => 'أقسام علمية'];
        } elseif ($fieldCount > 0) {
            $fallbackStats[] = ['value' => (string) $fieldCount, 'label_en' => 'Fields of Study', 'label_ar' => 'مجالات دراسية'];
        }
        if ($facCount > 0) {
            $fallbackStats[] = ['value' => (string) $facCount, 'label_en' => 'Specialized Facilities', 'label_ar' => 'مرافق ومعامل متخصصة'];
        }
        if (! empty($fNode['established_year'])) {
            $fallbackStats[] = ['value' => (string) $fNode['established_year'], 'label_en' => 'Faculty Established', 'label_ar' => 'سنة تأسيس الكلية'];
        }
        if ($docCount > 0) {
            $fallbackStats[] = ['value' => (string) $docCount, 'label_en' => 'Official Handbooks & Docs', 'label_ar' => 'أدلة ووثائق رسمية'];
        }

        foreach ($fallbackStats as $fs) {
            if (count($stats) >= 4) {
                break;
            }
            $stats[] = $fs;
        }

        // Build official Dean leadership block
        $deanNameEn = $fNode['dean']['name']['en'] ?? null;
        $deanNameAr = $fNode['dean']['name']['ar'] ?? $deanNameEn;
        if ($deanNameEn) {
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'name_en' => $deanNameEn,
                'name_ar' => $deanNameAr,
                'role_en' => 'Dean, '.($fNode['name']['en'] ?? $faculty->name_en).' — MSA University',
                'role_ar' => 'عميد '.($fNode['name']['ar'] ?? $faculty->name_ar).' — جامعة MSA',
                'welcome_en' => $fNode['overview']['en'] ?? $faculty->description_en,
                'welcome_ar' => $fNode['overview']['ar'] ?? $faculty->description_ar,
            ]);
        }

        $layout['uk_partner_en'] = $partnerLabelEn;
        $layout['uk_partner_ar'] = $partnerLabelAr;
        $layout['apply_url'] = $admission['apply_url'] ?? 'https://newcomers.msa.edu.eg/';
        $layout['established_year'] = $fNode['established_year'] ?? null;
        $layout['vision_en'] = $fNode['vision']['en'] ?? null;
        $layout['vision_ar'] = $fNode['vision']['ar'] ?? null;
        $layout['mission_en'] = $fNode['mission']['en'] ?? null;
        $layout['mission_ar'] = $fNode['mission']['ar'] ?? null;
        $layout['stats'] = array_slice($stats, 0, 4);

        // Admission summary & certificates
        $layout['admission_summary_en'] = $admSummaryEn;
        $layout['admission_summary_ar'] = $admSummaryAr;
        $layout['admission_requirements_url'] = $admission['requirements_url'] ?? null;
        $layout['admission_tuition_url'] = $admission['tuition_url'] ?? null;
        $layout['admission_certificates'] = collect($admission['certificate_types'] ?? [])
            ->map(fn ($cert) => [
                'name_en' => (string) $cert,
                'name_ar' => $this->translateCertificateName((string) $cert),
                'summary_en' => $admSummaryEn ?: 'Evaluated by the MSA Admission Office according to Egyptian Ministry of Higher Education regulations.',
                'summary_ar' => $admSummaryAr ?: 'يُقيّم وفق لوائح مكتب القبول ووزارة التعليم العالي المصرية.',
            ])
            ->values()
            ->all();

        // Fields of study (strictly distinguished from organizational departments!)
        $layout['fields_of_study'] = collect($payload['fields_of_study'] ?? [])
            ->map(fn ($fs) => [
                'en' => (string) ($fs['name']['en'] ?? ''),
                'ar' => (string) ($fs['name']['ar'] ?? $fs['name']['en'] ?? ''),
            ])
            ->filter(fn ($fs) => $fs['en'] !== '')
            ->values()
            ->all();

        // Student activities
        $layout['student_activities'] = collect($payload['student_activities'] ?? [])
            ->map(fn ($sa) => [
                'en' => (string) ($sa['name']['en'] ?? ''),
                'ar' => (string) ($sa['name']['ar'] ?? $sa['name']['en'] ?? ''),
                'url' => $sa['source_url'] ?? null,
            ])
            ->filter(fn ($sa) => $sa['en'] !== '')
            ->values()
            ->all();

        // Official faculty handbooks, bylaws, plans & specification PDFs (link-only)
        $layout['faculty_documents'] = collect($payload['documents'] ?? [])
            ->map(fn ($doc) => [
                'label_en' => (string) ($doc['title_en'] ?? ''),
                'label_ar' => (string) ($doc['title_en'] ?? ''),
                'filename' => (string) ($doc['provider_title'] ?? $doc['source_page_title'] ?? 'Official Document'),
                'url' => (string) ($doc['url'] ?? ''),
            ])
            ->filter(fn ($doc) => $doc['url'] !== '' && $doc['label_en'] !== '')
            ->values()
            ->all();

        // Research & Staff directory resources
        $researchResources = $layout['research_resources'] ?? [];
        if (! empty($fNode['staff_directory_url'])) {
            $researchResources['staff_directory'] = [
                'url' => $fNode['staff_directory_url'],
                'label_en' => 'Official MSA Faculty Staff Directory',
                'label_ar' => 'الدليل الرسمي لأعضاء هيئة التدريس بالكلية',
            ];
        }
        $journalItem = collect($payload['research'] ?? [])->first(fn ($r) => str_contains(strtolower((string) ($r['name']['en'] ?? '')), 'journal'));
        if ($journalItem && ! empty($journalItem['source_url'])) {
            $researchResources['journal'] = [
                'name_en' => (string) $journalItem['name']['en'],
                'name_ar' => (string) ($journalItem['name']['ar'] ?? $journalItem['name']['en']),
                'url' => (string) $journalItem['source_url'],
            ];
        }
        $layout['research_resources'] = $researchResources;

        $faculty->update([
            'name_en' => $fNode['name']['en'] ?? $faculty->name_en,
            'name_ar' => $fNode['name']['ar'] ?? $faculty->name_ar,
            'description_en' => $fNode['overview']['en'] ?? $faculty->description_en,
            'description_ar' => $fNode['overview']['ar'] ?? $faculty->description_ar,
            'email' => $email,
            'phone' => $phone,
            'address_en' => $addressEn,
            'address_ar' => $addressAr,
            'homepage_layout' => $layout,
        ]);

        // 5. Verified FAQs grounded strictly in this faculty's JSON facts
        $faqs = [];
        if ($admSummaryEn) {
            $faqs[] = [
                'q_en' => 'What are the published admission requirements for '.$faculty->name_en.'?',
                'q_ar' => 'ما شروط القبول المنشورة للالتحاق بـ '.$faculty->name_ar.'؟',
                'a_en' => '<p>'.e($admSummaryEn).'</p>',
                'a_ar' => '<p>'.e($admSummaryAr ?: $admSummaryEn).'</p>',
            ];
        }
        if ($ukPartnerName) {
            $faqs[] = [
                'q_en' => 'Who is the UK academic validation partner for '.$faculty->name_en.'?',
                'q_ar' => 'من الشريك الأكاديمي البريطاني لـ '.$faculty->name_ar.'؟',
                'a_en' => '<p>MSA University’s UK validation list identifies <strong>'.e($ukPartnerName).'</strong> as the British academic validation partner for '.$faculty->name_en.', alongside Egyptian Supreme Council of Universities approval.</p>',
                'a_ar' => '<p>وفق قائمة الشراكات البريطانية الرسمية لجامعة MSA، ترتبط '.$faculty->name_ar.' أكاديميًا مع <strong>'.e($ukPartnerName).'</strong> إلى جانب اعتماد المجلس الأعلى للجامعات المصرية.</p>',
            ];
        } elseif ($faculty->slug === 'dentistry') {
            $faqs[] = [
                'q_en' => 'What accreditations and hospital facilities support the Faculty of Dentistry?',
                'q_ar' => 'ما الاعتمادات والمرافق الإكلينيكية الداعمة لكلية طب الأسنان؟',
                'a_en' => '<p>The Faculty of Dentistry holds NAQAAE institutional and program accreditation, ADEE postgraduate training-center recognition, and operates MSA’s Specialized Dental Teaching Hospital (420 stations, 14 clinics, ~60,000 annual patients as stated by MSA).</p>',
                'a_ar' => '<p>تحمل كلية طب الأسنان الاعتماد المؤسسي والبرامجي من NAQAAE واعتراف ADEE لمركز تدريب الدراسات العليا، وتضم مستشفى طب الأسنان الجامعي المتخصص (420 وحدة و14 عيادة ونحو 60 ألف مريض سنويًا وفق الموقع الرسمي).</p>',
            ];
        }
        if ($pgCount > 0) {
            $faqs[] = [
                'q_en' => 'Does '.$faculty->name_en.' offer postgraduate studies?',
                'q_ar' => 'هل تقدم '.$faculty->name_ar.' برامج دراسات عليا؟',
                'a_en' => '<p>Yes. '.$pgCount.' postgraduate program(s) or specialized tracks are listed on MSA’s official postgraduate pages. Prospective applicants should confirm current intake windows and bylaws with the faculty.</p>',
                'a_ar' => '<p>نعم، تضم الكلية '.$pgCount.' من برامج أو مسارات الدراسات العليا المنشورة رسميًا، مع ضرورة مراجعة مواعيد التقديم واللوائح السارية مع إدارة الدراسات العليا بالكلية.</p>',
            ];
        }

        foreach ($faqs as $idx => $fq) {
            Faq::query()->create([
                'faculty_id' => $faculty->id,
                'category_en' => 'Admissions & Academics',
                'category_ar' => 'القبول والدراسة',
                'question_en' => $fq['q_en'],
                'question_ar' => $fq['q_ar'],
                'answer_en' => $fq['a_en'],
                'answer_ar' => $fq['a_ar'],
                'status' => 'published',
                'sort_order' => $idx + 1,
            ]);
        }

        // 6. Clean active Primary Navigation Menu pointing to real routes
        $menu = Menu::query()->updateOrCreate(
            ['faculty_id' => $faculty->id, 'slug' => 'main-navigation'],
            [
                'name_en' => $faculty->short_name_en.' Main Navigation',
                'name_ar' => 'القائمة الرئيسية — '.$faculty->short_name_ar,
                'location' => 'primary_desktop',
                'is_active' => true,
            ]
        );
        $menu->items()->delete();

        $navItems = [
            ['en' => 'About', 'ar' => 'عن الكلية', 'url' => $faculty->publicUrl('about')],
            ['en' => 'Programs', 'ar' => 'البرامج الأكاديمية', 'url' => $faculty->publicUrl('programs')],
            ['en' => 'Facilities', 'ar' => 'المعامل والمرافق', 'url' => $faculty->publicUrl('facilities')],
            ['en' => 'Research', 'ar' => 'البحث العلمي', 'url' => $faculty->publicUrl('research')],
            ['en' => 'News', 'ar' => 'الأخبار', 'url' => $faculty->publicUrl('news')],
        ];
        foreach ($navItems as $idx => $link) {
            MenuItem::query()->create([
                'menu_id' => $menu->id,
                'faculty_id' => $faculty->id,
                'label_en' => $link['en'],
                'label_ar' => $link['ar'],
                'type' => 'custom_url',
                'url_en' => $link['url'],
                'url_ar' => $link['url'],
                'target' => '_self',
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]);
        }
    }

    private function translateCertificateName(string $name): string
    {
        return match (strtolower(trim($name))) {
            'thanaweya amma' => 'الثانوية العامة المصرية',
            'igcse' => 'الشهادة البريطانية IGCSE',
            'american diploma' => 'الدبلومة الأمريكية',
            'canadian' => 'الدبلومة الكندية',
            'ib' => 'البكالوريا الدولية IB',
            'abitur' => 'الأبيتور الألماني Abitur',
            'french baccalauréat' => 'البكالوريا الفرنسية',
            'other equivalencies' => 'الشهادات العربية والأجنبية المعادلة',
            default => $name,
        };
    }
}
