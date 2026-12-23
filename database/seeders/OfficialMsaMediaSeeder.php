<?php

namespace Database\Seeders;

use App\Models\AcademicProgram;
use App\Models\Faculty;
use App\Models\Media;
use App\Models\MediaFolder;
use App\Models\News;
use App\Models\User;
use Illuminate\Database\Seeder;

class OfficialMsaMediaSeeder extends Seeder
{
    public function run(): void
    {
        $uploaderId = User::query()->where('is_super_admin', true)->value('id');

        $registerMedia = function (Faculty $faculty, string $relPath, string $titleEn, string $titleAr, array $tags = []) use ($uploaderId): ?Media {
            $absPath = public_path($relPath);
            if (! is_file($absPath)) {
                return null;
            }

            $folder = MediaFolder::query()->firstOrCreate(
                ['faculty_id' => $faculty->id, 'slug' => 'official-msa'],
                ['name_en' => 'Official MSA Photography', 'name_ar' => 'صور جامعة MSA الرسمية']
            );

            $info = @getimagesize($absPath);
            $fileName = basename($relPath);

            return Media::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'path' => $relPath],
                [
                    'folder_id' => $folder->id,
                    'uploaded_by' => $uploaderId,
                    'disk' => 'public',
                    'thumbnail_path' => $relPath,
                    'webp_path' => $relPath,
                    'original_name' => $fileName,
                    'file_name' => $fileName,
                    'mime_type' => 'image/webp',
                    'extension' => 'webp',
                    'file_type' => 'image',
                    'size' => (int) filesize($absPath),
                    'width' => $info[0] ?? null,
                    'height' => $info[1] ?? null,
                    'title_en' => $titleEn,
                    'title_ar' => $titleAr,
                    'alt_en' => $titleEn,
                    'alt_ar' => $titleAr,
                    'tags' => $tags,
                    'is_shared' => false,
                ]
            );
        };

        $assignNewsPool = function (Faculty $faculty, array $mediaList): void {
            $pool = array_values(array_filter($mediaList));
            if (empty($pool)) {
                return;
            }

            News::query()
                ->where('faculty_id', $faculty->id)
                ->orderByDesc('is_featured')
                ->orderByDesc('published_at')
                ->get()
                ->each(function (News $item, int $idx) use ($pool): void {
                    $item->update(['featured_image_id' => $pool[$idx % count($pool)]->id]);
                });
        };

        $bySlug = Faculty::query()->get()->keyBy('slug');

        // 1. ENGINEERING (16 official assets — untouched)
        if ($eng = $bySlug->get('engineering')) {
            $engMajors = [
                'ASE' => ['images/faculties/official/eng-ase.webp', 'Architectural Systems Engineering Studio', 'استوديو هندسة النظم المعمارية'],
                'CES' => ['images/faculties/official/eng-ces.webp', 'Civil Engineering Systems Blueprint', 'مخططات هندسة النظم المدنية'],
                'CSE' => ['images/faculties/official/eng-cse.webp', 'Computer Systems Engineering Hardware Lab', 'معمل هندسة نظم الحاسب'],
                'ECE' => ['images/faculties/official/eng-ece.webp', 'Electrical Communication & Electronics Lab', 'معمل هندسة الاتصالات والإلكترونيات'],
                'ISE' => ['images/faculties/official/eng-ise.webp', 'Industrial Systems & Robotics Automation', 'هندسة النظم الصناعية والأتمتة'],
                'MSE' => ['images/faculties/official/eng-mse.webp', 'Mechatronics Systems & Embedded Control', 'هندسة نظم الميكاترونكس والتحكم'],
            ];

            $engMediaByCode = [];
            foreach ($engMajors as $code => [$path, $en, $ar]) {
                $media = $registerMedia($eng, $path, $en, $ar, ['official', 'program', strtolower($code)]);
                if ($media) {
                    $engMediaByCode[$code] = $media;
                    AcademicProgram::query()->where('faculty_id', $eng->id)->where('code', $code)->update(['featured_image_id' => $media->id]);
                }
            }

            $registerMedia($eng, 'images/faculties/official/eng-gse.webp', 'General Systems Engineering Preparatory Year', 'السنة الإعدادية الهندسية الموحدة', ['official', 'foundation']);
            $registerMedia($eng, 'images/faculties/official/eng-cert-naqaae.webp', 'MSA Faculty of Engineering NAQAAE Accreditation Certificate', 'شهادة اعتماد الهيئة القومية لضمان الجودة NAQAAE لكلية الهندسة', ['official', 'accreditation']);
            $registerMedia($eng, 'images/faculties/official/eng-cert-fae.webp', 'Federation of Arab Engineers Accreditation Certificate 2026', 'شهادة اعتماد اتحاد المهندسين العرب 2026', ['official', 'accreditation']);
            $outstandingMedia = $registerMedia($eng, 'images/faculties/official/eng-outstanding-hub.webp', 'Faculty of Engineering Outstanding Hub Research Initiative', 'مبادرة Outstanding Hub للبحث العلمي بكلية الهندسة', ['official', 'research']);
            $gradMedia = $registerMedia($eng, 'images/faculties/official/msa-greenwich-graduates.webp', 'MSA Graduates at University of Greenwich London', 'خريجو جامعة MSA في جامعة جرينتش بلندن', ['official', 'graduates']);

            $registerMedia($eng, 'images/faculties/official/eng-dean-nahed-sobhi.webp', 'Prof. Dr. Nahed Sobhi — Dean of Faculty of Engineering', 'أ.د. ناهد صبحي — عميدة كلية الهندسة', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-maysa-omar.webp', 'Prof. Dr. Maysa Omar — Architectural Systems Engineering', 'أ.د. مايسة عمر — هندسة النظم المعمارية', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-emad-helal.webp', 'Assoc. Prof. Emad Helal — Civil Engineering Systems', 'أ.م.د. عماد هلال — هندسة النظم المدنية', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-ahmed-diaa.webp', 'Dr. Ahmed Mohamed Diaa Eldeen — Electrical Communication & Electronics', 'د. أحمد محمد ضياء الدين — هندسة الاتصالات والإلكترونيات', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-mohamed-elsaed.webp', 'Dr. Mohamed Elsaed Hassan — Industrial Systems Engineering', 'د. محمد السعيد حسن — هندسة النظم الصناعية', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-mostafa-zaki.webp', 'Prof. Mostafa Zaki — Mechatronics Systems Engineering', 'أ.د. مصطفى زكي — هندسة نظم الميكاترونكس', ['official', 'leadership']);

            $engNewsBySlug = [
                'riba-part-1-unconditional-validation-architectural-engineering' => $engMediaByCode['ASE'] ?? null,
                'project-management-feasibility-studies-construction-projects' => $engMediaByCode['CES'] ?? null,
                'ibm-data-engineering-series-cse' => $engMediaByCode['CSE'] ?? null,
                'green-technology-cooperation-with-china' => $engMediaByCode['ISE'] ?? null,
                'second-engineering-conference-intelligent-sustainable-environment' => $engMediaByCode['ECE'] ?? null,
                'students-research-publications-peer-reviewed-journals' => $outstandingMedia,
                'faculty-of-engineering-graduation-projects-showcase' => $gradMedia,
            ];
            News::query()->where('faculty_id', $eng->id)->orderByDesc('published_at')->get()->each(function (News $item) use ($engNewsBySlug, $gradMedia): void {
                $matched = $engNewsBySlug[$item->slug_en] ?? $gradMedia;
                if ($matched) {
                    $item->update(['featured_image_id' => $matched->id]);
                }
            });

            $layout = $eng->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/official/eng-gse.webp', 'images/faculties/official/eng-ase.webp', 'images/faculties/official/eng-cse.webp', 'images/faculties/official/eng-ise.webp', 'images/faculties/engineering-expo.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/engineering-studio.webp';
            $layout['story_image'] = 'images/faculties/official/msa-greenwich-graduates.webp';
            $layout['news_images'] = ['images/faculties/official/eng-ase.webp', 'images/faculties/official/eng-ces.webp', 'images/faculties/official/eng-cse.webp', 'images/faculties/official/eng-outstanding-hub.webp'];
            $layout['gallery_images'] = ['images/faculties/engineering-studio.webp', 'images/faculties/official/eng-ise.webp', 'images/faculties/official/eng-mse.webp', 'images/faculties/engineering-expo.webp'];
            $layout['certificates'] = [
                ['image' => 'images/faculties/official/eng-cert-naqaae.webp', 'title_en' => 'NAQAAE Institutional Accreditation Certificate (Initial Award: April 2021)', 'title_ar' => 'شهادة الاعتماد المؤسسي من الهيئة القومية لضمان الجودة NAQAAE (منح أولي: أبريل 2021)'],
                ['image' => 'images/faculties/official/eng-cert-fae.webp', 'title_en' => 'Federation of Arab Engineers (ACAET) Accreditation Certificate (2026)', 'title_ar' => 'شهادة اعتماد اتحاد المهندسين العرب (2026)'],
            ];
            $eng->update(['homepage_layout' => $layout]);
        }

        // 2. COMPUTER SCIENCE: Dean Prof. Dr. Ali Hamed El Bastawissy + 2 NAQAAE Certificates + Real Labs & Support
        if ($cs = $bySlug->get('cs')) {
            $csLab = $registerMedia($cs, 'images/faculties/official/cs-lab-real.webp', 'MSA Computer Science Computing Lab', 'معمل كلية علوم الحاسب بجامعة MSA', ['official', 'lab']);
            $csBoard = $registerMedia($cs, 'images/faculties/official/cs-board.webp', 'MSA Computer Science Academic Board & Workshops', 'مجلس الدراسات والأنشطة بكلية علوم الحاسب', ['official', 'campus']);
            $csSupport = $registerMedia($cs, 'images/faculties/official/cs-academic-support.webp', 'Computer Science Academic Support & Student Mentoring', 'الدعم الأكاديمي والإرشاد الطلابي بكلية علوم الحاسب', ['official', 'campus']);
            $csCareers = $registerMedia($cs, 'images/faculties/official/cs-careers.webp', 'Computer Science Careers & Entrepreneurship', 'المسار المهني وريادة الأعمال بكلية علوم الحاسب', ['official', 'careers']);
            $csUndergrad = $registerMedia($cs, 'images/faculties/official/cs-undergrad.webp', 'Faculty of Computer Science Undergraduate Studies', 'مرحلة البكالوريوس بكلية علوم الحاسب', ['official', 'program']);
            $registerMedia($cs, 'images/faculties/official/cs-dean-ali-bastawissy.webp', 'Prof. Dr. Ali Hamed El Bastawissy — Dean of Computer Science', 'أ.د. علي حامد البسطويسي — عميد كلية علوم الحاسب', ['official', 'dean']);
            $registerMedia($cs, 'images/faculties/official/cs-cert-naqaae.webp', 'MSA Computer Science Official NAQAAE Certificate', 'شهادة اعتماد الهيئة القومية لضمان الجودة NAQAAE لكلية علوم الحاسب', ['official', 'accreditation']);
            $registerMedia($cs, 'images/faculties/official/cs-cert-naqaae-2.webp', 'MSA Computer Science NAQAAE Accreditation Certificate (2)', 'شهادة اعتماد NAQAAE الثانية لكلية علوم الحاسب', ['official', 'accreditation']);

            if ($csLab) {
                AcademicProgram::query()->where('faculty_id', $cs->id)->whereIn('slug_en', ['computer-science', 'bsc-computer-science'])->update(['featured_image_id' => $csLab->id]);
            }
            if ($csBoard) {
                AcademicProgram::query()->where('faculty_id', $cs->id)->whereIn('slug_en', ['software-engineering', 'bsc-software-engineering'])->update(['featured_image_id' => $csBoard->id]);
            }
            $assignNewsPool($cs, [$csLab, $csSupport, $csCareers, $csBoard, $csUndergrad]);

            $layout = $cs->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/official/cs-undergrad.webp', 'images/faculties/official/cs-lab-real.webp', 'images/faculties/official/cs-academic-support.webp', 'images/faculties/official/cs-careers.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/official/cs-lab-real.webp';
            $layout['story_image'] = 'images/faculties/official/msa-greenwich-graduates.webp';
            $layout['news_images'] = ['images/faculties/official/cs-academic-support.webp', 'images/faculties/official/cs-careers.webp', 'images/faculties/official/cs-board.webp'];
            $layout['gallery_images'] = ['images/faculties/cs.webp', 'images/faculties/official/cs-lab-real.webp', 'images/faculties/official/cs-board.webp', 'images/faculties/official/cs-academic-support.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/cs-dean-ali-bastawissy.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Dr. Ali Hamed El Bastawissy',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. علي حامد البسطويسي',
                'role_en' => 'Dean, Faculty of Computer Science — MSA University',
                'role_ar' => 'عميد كلية علوم الحاسب — جامعة MSA',
            ]);
            $layout['certificates'] = [
                ['image' => 'images/faculties/official/cs-cert-naqaae.webp', 'title_en' => 'NAQAAE Institutional Accreditation Certificate', 'title_ar' => 'شهادة الاعتماد المؤسسي من NAQAAE'],
                ['image' => 'images/faculties/official/cs-cert-naqaae-2.webp', 'title_en' => 'NAQAAE Reaccreditation & Quality Certificate', 'title_ar' => 'شهادة تجديد الاعتماد من NAQAAE'],
            ];
            $cs->update(['homepage_layout' => $layout]);
        }

        // 3. DENTISTRY: Dean Prof. Dr. Mona Salah Fayed + Strategic Pillars & Vision Visuals
        if ($dent = $bySlug->get('dentistry')) {
            $registerMedia($dent, 'images/faculties/official/dent-dean-mona-fayed.webp', 'Prof. Dr. Mona Salah Fayed — Dean of Dentistry', 'أ.د. منى صلاح فايد — عميدة كلية طب الأسنان', ['official', 'dean']);
            $dentPillars = $registerMedia($dent, 'images/faculties/official/dent-strategic-pillars.webp', 'Faculty of Dentistry Strategic Pillars', 'الركائز الاستراتيجية لكلية طب الأسنان', ['official', 'strategy']);
            $dentVision = $registerMedia($dent, 'images/faculties/official/dent-vision-mission.webp', 'Faculty of Dentistry Vision & Mission', 'رؤية ورسالة كلية طب الأسنان', ['official', 'vision']);
            $assignNewsPool($dent, [$dentPillars, $dentVision]);

            $layout = $dent->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/dentistry.webp', 'images/faculties/official/dent-vision-mission.webp', 'images/faculties/official/dent-strategic-pillars.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/dentistry.webp';
            $layout['story_image'] = 'images/faculties/official/dent-strategic-pillars.webp';
            $layout['news_images'] = ['images/faculties/dentistry.webp', 'images/faculties/official/dent-strategic-pillars.webp', 'images/faculties/official/dent-vision-mission.webp'];
            $layout['gallery_images'] = ['images/faculties/dentistry.webp', 'images/faculties/official/dent-strategic-pillars.webp', 'images/faculties/official/dent-vision-mission.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/dent-dean-mona-fayed.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Dr. Mona Salah Fayed',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. منى صلاح فايد',
                'role_en' => 'Dean, Faculty of Dentistry — MSA University',
                'role_ar' => 'عميدة كلية طب الأسنان — جامعة MSA',
            ]);
            $dent->update(['homepage_layout' => $layout]);
        }

        // 4. PHYSICAL THERAPY: Dean Prof. Dr. Olfat Diab
        if ($pt = $bySlug->get('physical-therapy')) {
            $registerMedia($pt, 'images/faculties/official/pt-dean.webp', 'Prof. Dr. Olfat Diab — Dean of Physical Therapy', 'أ.د. ألفت دياب — عميدة كلية العلاج الطبيعي', ['official', 'dean']);

            $layout = $pt->homepage_layout ?? [];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/pt-dean.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Dr. Olfat Diab',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. ألفت دياب',
                'role_en' => 'Dean, Faculty of Physical Therapy — MSA University',
                'role_ar' => 'عميدة كلية العلاج الطبيعي — جامعة MSA',
            ]);
            $pt->update(['homepage_layout' => $layout]);
        }

        // 5. PHARMACY: Dean Prof. Dr. Hanan El Laithy + Greenwich Partnership & Summer Training Photos
        if ($ph = $bySlug->get('pharmacy')) {
            $registerMedia($ph, 'images/faculties/official/pharm-dean-hanan-laithy.webp', 'Prof. Dr. Hanan El Laithy — Dean of Pharmacy', 'أ.د. حنان الليثي — عميدة كلية الصيدلة', ['official', 'dean']);
            $phPartner = $registerMedia($ph, 'images/faculties/official/pharm-british-partner.webp', 'MSA Pharmacy & University of Greenwich UK Partnership', 'شراكة كلية الصيدلة مع جامعة جرينتش البريطانية', ['official', 'partnership']);
            $phG1 = $registerMedia($ph, 'images/faculties/official/pharm-greenwich-1.webp', 'MSA Faculty of Pharmacy Greenwich Validation', 'الاعتماد البريطاني بكلية الصيدلة بجامعة MSA', ['official', 'partnership']);
            $phG2 = $registerMedia($ph, 'images/faculties/official/pharm-greenwich-2.webp', 'MSA Pharmacy Laboratories & Academic Exchange', 'معامل كلية الصيدلة والتبادل الأكاديمي', ['official', 'lab']);
            $phG3 = $registerMedia($ph, 'images/faculties/official/pharm-greenwich-3.webp', 'MSA Pharmacy Campus & Graduation Excellence', 'حرم كلية الصيدلة والتميز الأكاديمي', ['official', 'campus']);
            $phTrain = $registerMedia($ph, 'images/faculties/official/pharmacy-training.webp', 'MSA Pharmacy Clinical Summer Training', 'التدريب الصيفي الإكلينيكي بكلية الصيدلة', ['official', 'training']);
            $phC1 = $registerMedia($ph, 'images/faculties/official/pharmacy-campus-1.webp', 'MSA Faculty of Pharmacy Campus Activities', 'أنشطة وفعاليات كلية الصيدلة بجامعة MSA', ['official', 'campus']);
            $registerMedia($ph, 'images/faculties/official/pharmacy-campus-2.webp', 'MSA Pharmacy Academic Workshops', 'ورش العمل الأكاديمية بكلية الصيدلة', ['official', 'campus']);

            if ($phPartner) {
                AcademicProgram::query()->where('faculty_id', $ph->id)->where('degree_type', 'bachelor')->update(['featured_image_id' => $phPartner->id]);
            }
            $assignNewsPool($ph, [$phTrain, $phG1, $phG2, $phC1, $phG3]);

            $layout = $ph->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/official/pharm-british-partner.webp', 'images/faculties/official/pharmacy-training.webp', 'images/faculties/official/pharm-greenwich-2.webp', 'images/faculties/official/pharm-greenwich-3.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/official/pharmacy-training.webp';
            $layout['story_image'] = 'images/faculties/official/msa-greenwich-graduates.webp';
            $layout['news_images'] = ['images/faculties/official/pharm-greenwich-1.webp', 'images/faculties/official/pharmacy-campus-1.webp', 'images/faculties/official/pharm-greenwich-2.webp'];
            $layout['gallery_images'] = ['images/faculties/pharmacy.webp', 'images/faculties/official/pharmacy-training.webp', 'images/faculties/official/pharm-british-partner.webp', 'images/faculties/official/pharm-greenwich-2.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/pharm-dean-hanan-laithy.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Dr. Hanan El Laithy',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. حنان الليثي',
                'role_en' => 'Dean, Faculty of Pharmacy — MSA University',
                'role_ar' => 'عميدة كلية الصيدلة — جامعة MSA',
            ]);
            $ph->update(['homepage_layout' => $layout]);
        }

        // 6. BIOTECHNOLOGY: Dean Prof. Ayman Diab + NAQAAE Certificate + Cohort + FAO Model
        if ($bio = $bySlug->get('biotechnology')) {
            $bioCohort = $registerMedia($bio, 'images/faculties/official/biotech-cohort.webp', 'MSA Biotechnology Graduated Cohort', 'خريجو كلية التكنولوجيا الحيوية بجامعة MSA', ['official', 'campus']);
            $bioFao = $registerMedia($bio, 'images/faculties/official/biotech-fao-model.webp', 'MSA Biotechnology Food & Agriculture Model', 'نموذج منظمة الأغذية والزراعة بكلية التكنولوجيا الحيوية', ['official', 'activity']);
            $bioReasons = $registerMedia($bio, 'images/faculties/official/biotech-reasons.webp', 'Biotechnology Research & Academic Highlights', 'التميز البحثي بكلية التكنولوجيا الحيوية', ['official', 'campus']);
            $registerMedia($bio, 'images/faculties/official/biotech-cert-naqaae.webp', 'Biotechnology National Accreditation Certificate', 'شهادة الاعتماد القومي لكلية التكنولوجيا الحيوية', ['official', 'accreditation']);
            $registerMedia($bio, 'images/faculties/official/biotech-dean-ayman-diab.webp', 'Prof. Ayman Diab — Dean of Biotechnology', 'أ.د. أيمن دياب — عميد كلية التكنولوجيا الحيوية', ['official', 'dean']);

            if ($bioCohort) {
                AcademicProgram::query()->where('faculty_id', $bio->id)->where('degree_type', 'bachelor')->update(['featured_image_id' => $bioCohort->id]);
            }
            $assignNewsPool($bio, [$bioFao, $bioCohort, $bioReasons]);

            $layout = $bio->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/biotechnology.webp', 'images/faculties/official/biotech-fao-model.webp', 'images/faculties/official/biotech-reasons.webp', 'images/faculties/official/biotech-cohort.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/biotechnology.webp';
            $layout['story_image'] = 'images/faculties/official/biotech-cohort.webp';
            $layout['news_images'] = ['images/faculties/official/biotech-fao-model.webp', 'images/faculties/official/biotech-cohort.webp', 'images/faculties/official/biotech-reasons.webp'];
            $layout['gallery_images'] = ['images/faculties/biotechnology.webp', 'images/faculties/official/biotech-cohort.webp', 'images/faculties/official/biotech-fao-model.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/biotech-dean-ayman-diab.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Ayman Diab',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. أيمن دياب',
                'role_en' => 'Dean, Faculty of Biotechnology — MSA University',
                'role_ar' => 'عميد كلية التكنولوجيا الحيوية — جامعة MSA',
            ]);
            $layout['certificates'] = [
                ['image' => 'images/faculties/official/biotech-cert-naqaae.webp', 'title_en' => 'NAQAAE National Accreditation Certificate — Biotechnology', 'title_ar' => 'شهادة الاعتماد القومي NAQAAE لكلية التكنولوجيا الحيوية'],
            ];
            $bio->update(['homepage_layout' => $layout]);
        }

        // 7. NUTRITION & FOOD TECHNOLOGY: Dean Prof. Dr. Ahmed Nada + 6 Real High-Res Lab & Campus Photos
        if ($nft = $bySlug->get('nutrition')) {
            $registerMedia($nft, 'images/faculties/official/nutrition-dean-ahmed-nada.webp', 'Prof. Dr. Ahmed Nada — Dean of Nutrition & Food Technology', 'أ.د. أحمد ندا — عميد كلية التغذية وتكنولوجيا الأغذية', ['official', 'dean']);
            $n1 = $registerMedia($nft, 'images/faculties/official/nutrition-lab-1.webp', 'MSA Nutrition & Food Technology Laboratory', 'معمل كلية التغذية وتكنولوجيا الغذاء بجامعة MSA', ['official', 'lab']);
            $n2 = $registerMedia($nft, 'images/faculties/official/nutrition-lab-2.webp', 'MSA Food Analysis & Applied Lab Session', 'تطبيقات عملية داخل معامل التغذية بجامعة MSA', ['official', 'lab']);
            $n3 = $registerMedia($nft, 'images/faculties/official/nutrition-lab-3.webp', 'MSA Food Technology Research Bench', 'تجهيزات معامل تكنولوجيا الغذاء بجامعة MSA', ['official', 'lab']);
            $n4 = $registerMedia($nft, 'images/faculties/official/nutrition-lab-4.webp', 'MSA Sensory & Food Chemistry Laboratory', 'معمل كيمياء الغذاء والتحليل الحسي بجامعة MSA', ['official', 'lab']);
            $n5 = $registerMedia($nft, 'images/faculties/official/nutrition-lab-5.webp', 'MSA Clinical Nutrition Practical Training', 'التدريب العملي للتغذية العلاجية بجامعة MSA', ['official', 'lab']);
            $nCampus = $registerMedia($nft, 'images/faculties/official/nutrition-campus.webp', 'MSA Faculty of Nutrition & Food Technology Campus', 'حرم وأنشطة كلية التغذية وتكنولوجيا الأغذية', ['official', 'campus']);

            if ($n2) {
                AcademicProgram::query()->where('faculty_id', $nft->id)->where('slug_en', 'nutrition')->update(['featured_image_id' => $n2->id]);
            }
            if ($n3) {
                AcademicProgram::query()->where('faculty_id', $nft->id)->where('slug_en', 'food-technology')->update(['featured_image_id' => $n3->id]);
            }
            $assignNewsPool($nft, [$nCampus, $n4, $n5, $n2, $n3]);

            $layout = $nft->homepage_layout ?? [];
            $layout['hero_image'] = 'images/faculties/official/nutrition-lab-1.webp';
            $layout['journey_images'] = ['images/faculties/official/nutrition-lab-1.webp', 'images/faculties/official/nutrition-lab-2.webp', 'images/faculties/official/nutrition-lab-4.webp', 'images/faculties/official/nutrition-campus.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/official/nutrition-lab-3.webp';
            $layout['story_image'] = 'images/faculties/official/nutrition-campus.webp';
            $layout['news_images'] = ['images/faculties/official/nutrition-campus.webp', 'images/faculties/official/nutrition-lab-4.webp', 'images/faculties/official/nutrition-lab-5.webp'];
            $layout['gallery_images'] = ['images/faculties/official/nutrition-lab-1.webp', 'images/faculties/official/nutrition-lab-2.webp', 'images/faculties/official/nutrition-lab-3.webp', 'images/faculties/official/nutrition-lab-4.webp', 'images/faculties/official/nutrition-lab-5.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/nutrition-dean-ahmed-nada.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Dr. Ahmed Nada',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. أحمد ندا',
                'role_en' => 'Dean, Faculty of Nutrition & Food Technology — MSA University',
                'role_ar' => 'عميد كلية التغذية وتكنولوجيا الأغذية — جامعة MSA',
            ]);
            $nft->update(['homepage_layout' => $layout]);
        }

        // 8. ARTS & DESIGN: Dean Prof. Dr. Tarek Saleh Said + All 4 Real Program Covers + Exhibitions & Projects
        if ($art = $bySlug->get('arts-design')) {
            $registerMedia($art, 'images/faculties/official/arts-dean-tarek-said.webp', 'Prof. Dr. Tarek Saleh Said — Dean of Arts & Design', 'أ.د. طارق صالح سعيد — عميد كلية الفنون والتصميم', ['official', 'dean']);
            $pCine = $registerMedia($art, 'images/faculties/official/arts-prog-cinema.webp', 'Cinema and Theatre Design Program', 'برنامج تصميم السينما والمسرح', ['official', 'program']);
            $pInt = $registerMedia($art, 'images/faculties/official/arts-prog-interior.webp', 'Interior Design Program', 'برنامج التصميم الداخلي', ['official', 'program']);
            $pGra = $registerMedia($art, 'images/faculties/official/arts-prog-graphics.webp', 'Graphics and Media Arts Program', 'برنامج الجرافيك وفنون الميديا', ['official', 'program']);
            $pFash = $registerMedia($art, 'images/faculties/official/arts-prog-fashion.webp', 'Fashion Design Program', 'برنامج تصميم الأزياء', ['official', 'program']);
            $p1 = $registerMedia($art, 'images/faculties/official/arts-project-1.webp', '6th of October Green Sustainable City Student Project', 'مشروع طلابي: مدينة 6 أكتوبر الخضراء المستدامة', ['official', 'project']);
            $p2 = $registerMedia($art, 'images/faculties/official/arts-project-2.webp', 'MSA Arts & Design Packaging & Brand Project', 'مشروع تصميم وتغليف لطلاب الفنون والتصميم', ['official', 'project']);
            $p3 = $registerMedia($art, 'images/faculties/official/arts-project-3.webp', 'MSA Sustainable Plant Packaging Design Project', 'مشروع التصميم المستدام للتغليف', ['official', 'project']);
            $pSalon = $registerMedia($art, 'images/faculties/official/arts-salon-20.webp', 'MSA Arts & Design Salon 20 Annual Exhibition', 'معرض صالون 20 السنوي لكلية الفنون والتصميم', ['official', 'exhibition']);
            $pFayoum = $registerMedia($art, 'images/faculties/official/arts-fayoum-project.webp', 'Fayoum Governorate Visual Identity Student Project', 'مشروع الهوية البصرية لمحافظة الفيوم', ['official', 'project']);
            $pStar = $registerMedia($art, 'images/faculties/official/arts-starpack.webp', 'Arab Starpack Competition Winners', 'مسابقة Arab Starpack للتصميم والتغليف', ['official', 'competition']);
            $registerMedia($art, 'images/faculties/official/arts-black-honey.webp', 'Arts & Design Packaging Project Showcase', 'معرض مشروعات التغليف والتصميم', ['official', 'project']);

            $artProgramMap = [
                'cinema-theatre-design' => $pCine,
                'interior-design' => $pInt,
                'graphics-media-arts' => $pGra,
                'fashion-design' => $pFash,
            ];
            foreach ($artProgramMap as $slug => $m) {
                if ($m) {
                    AcademicProgram::query()->where('faculty_id', $art->id)->where('slug_en', $slug)->update(['featured_image_id' => $m->id]);
                }
            }
            $assignNewsPool($art, [$pSalon, $pFayoum, $pStar, $p1, $p2]);

            $layout = $art->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/official/arts-prog-graphics.webp', 'images/faculties/official/arts-prog-interior.webp', 'images/faculties/official/arts-prog-fashion.webp', 'images/faculties/official/arts-prog-cinema.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/official/arts-project-1.webp';
            $layout['story_image'] = 'images/faculties/official/arts-salon-20.webp';
            $layout['news_images'] = ['images/faculties/official/arts-salon-20.webp', 'images/faculties/official/arts-fayoum-project.webp', 'images/faculties/official/arts-starpack.webp'];
            $layout['gallery_images'] = ['images/faculties/arts-design.webp', 'images/faculties/official/arts-project-1.webp', 'images/faculties/official/arts-fayoum-project.webp', 'images/faculties/official/arts-salon-20.webp', 'images/faculties/official/arts-project-3.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/arts-dean-tarek-said.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Dr. Tarek Saleh Said',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. طارق صالح سعيد',
                'role_en' => 'Dean, Faculty of Arts & Design — MSA University',
                'role_ar' => 'عميد كلية الفنون والتصميم — جامعة MSA',
            ]);
            $art->update(['homepage_layout' => $layout]);
        }

        // 9. MASS COMMUNICATION: Dean Prof. Amany ElSayed Fahmy + Accreditation + ACT 2024 + Broadcast + Field Visits
        if ($mc = $bySlug->get('mass-communication')) {
            $registerMedia($mc, 'images/faculties/official/mc-dean-amany-fahmy.webp', 'Prof. Amany ElSayed Fahmy — Dean of Mass Communication', 'أ.د. أماني السيد فهمي — عميدة كلية الإعلام', ['official', 'dean']);
            $registerMedia($mc, 'images/faculties/official/mc-cert-accreditation.webp', 'Faculty of Mass Communication NAQAAE Accreditation', 'اعتماد الهيئة القومية لضمان الجودة بكلية الإعلام', ['official', 'accreditation']);
            $mcTrain = $registerMedia($mc, 'images/faculties/official/mc-training.webp', 'MSA Mass Communication Practical Training Studio', 'التدريب العملي لطلاب كلية الإعلام بجامعة MSA', ['official', 'studio']);
            $mcSpeak = $registerMedia($mc, 'images/faculties/official/mc-speaker.webp', 'MSA Mass Communication Industry Guest Speaker Session', 'ندوات ضيوف صناعة الإعلام بكلية الإعلام', ['official', 'event']);
            $mcAct = $registerMedia($mc, 'images/faculties/official/mc-act-2024.webp', 'Annual Conference for Transformation in Media (ACT 2024)', 'المؤتمر السنوي للتحول في الإعلام ACT 2024', ['official', 'conference']);
            $mcBroad = $registerMedia($mc, 'images/faculties/official/mc-broadcasting.webp', 'Broadcasting Student Achievement Showcase', 'إنجازات طلاب قسم منصات البث بكلية الإعلام', ['official', 'program']);
            $mcVisit = $registerMedia($mc, 'images/faculties/official/mc-field-visit.webp', 'Mass Communication Industrial Field Visit', 'زيارات ميدانية لطلاب كلية الإعلام', ['official', 'activity']);
            $mcJour = $registerMedia($mc, 'images/faculties/official/mc-journalism-guest.webp', 'Multimedia Journalism Guest Seminar', 'ندوة الصحافة متعددة الوسائط بكلية الإعلام', ['official', 'program']);
            $mcTv = $registerMedia($mc, 'images/faculties/official/mc-tv-course.webp', 'Television Production & Studio Workshop', 'ورشة الإنتاج التلفزيوني والاستوديو', ['official', 'studio']);

            if ($mcJour) {
                AcademicProgram::query()->where('faculty_id', $mc->id)->where('slug_en', 'multimedia-journalism')->update(['featured_image_id' => $mcJour->id]);
            }
            if ($mcBroad) {
                AcademicProgram::query()->where('faculty_id', $mc->id)->where('slug_en', 'broadcast-platforms')->update(['featured_image_id' => $mcBroad->id]);
            }
            if ($mcSpeak) {
                AcademicProgram::query()->where('faculty_id', $mc->id)->where('slug_en', 'strategic-communication')->update(['featured_image_id' => $mcSpeak->id]);
            }
            $assignNewsPool($mc, [$mcAct, $mcVisit, $mcBroad, $mcJour, $mcTrain]);

            $layout = $mc->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/official/mc-training.webp', 'images/faculties/official/mc-tv-course.webp', 'images/faculties/official/mc-field-visit.webp', 'images/faculties/official/mc-act-2024.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/official/mc-tv-course.webp';
            $layout['story_image'] = 'images/faculties/official/mc-act-2024.webp';
            $layout['news_images'] = ['images/faculties/official/mc-act-2024.webp', 'images/faculties/official/mc-field-visit.webp', 'images/faculties/official/mc-journalism-guest.webp'];
            $layout['gallery_images'] = ['images/faculties/mass-communication.webp', 'images/faculties/official/mc-training.webp', 'images/faculties/official/mc-tv-course.webp', 'images/faculties/official/mc-act-2024.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/mc-dean-amany-fahmy.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Amany ElSayed Fahmy',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. أماني السيد فهمي',
                'role_en' => 'Dean, Faculty of Mass Communication — MSA University',
                'role_ar' => 'عميدة كلية الإعلام — جامعة MSA',
            ]);
            $layout['certificates'] = [
                ['image' => 'images/faculties/official/mc-cert-accreditation.webp', 'title_en' => 'NAQAAE Institutional Accreditation — Faculty of Mass Communication', 'title_ar' => 'شهادة الاعتماد المؤسسي من NAQAAE لكلية الإعلام'],
            ];
            $mc->update(['homepage_layout' => $layout]);
        }

        // 10. MANAGEMENT SCIENCES: Official ACCA Certificates (Accounting + Finance 2025) + Campus & Graduate Employers
        if ($mgt = $bySlug->get('management')) {
            $mgtCampus = $registerMedia($mgt, 'images/faculties/official/management-campus.webp', 'MSA Faculty of Management Sciences Services & Campus', 'خدمات وأنشطة كلية العلوم الإدارية بجامعة MSA', ['official', 'campus']);
            $mgtAcca = $registerMedia($mgt, 'images/faculties/official/mgt-acca-banner.webp', 'ACCA Professional Accounting & Finance Accreditation', 'اعتماد ACCA لبرامج المحاسبة والتمويل بكلية علوم الإدارة', ['official', 'accreditation']);
            $mgtGrad = $registerMedia($mgt, 'images/faculties/official/mgt-graduates-employers.webp', 'Where MSA Management Sciences Graduates Work', 'جهات توظيف خريجي كلية علوم الإدارة بجامعة MSA', ['official', 'graduates']);
            $registerMedia($mgt, 'images/faculties/official/mgt-cert-acca-accounting.webp', 'ACCA BA (Hons) Accounting Exemptions Certificate (2024–2028)', 'شهادة إعفاءات ACCA لبرنامج المحاسبة (2024–2028)', ['official', 'accreditation']);
            $registerMedia($mgt, 'images/faculties/official/mgt-cert-acca-finance.webp', 'ACCA BA (Hons) Finance & Investment Management Exemptions Certificate (2025–2028)', 'شهادة إعفاءات ACCA لبرنامج التمويل وإدارة الاستثمار (2025–2028)', ['official', 'accreditation']);

            if ($mgtAcca) {
                AcademicProgram::query()->where('faculty_id', $mgt->id)->whereIn('slug_en', ['accounting', 'finance-investment-management'])->update(['featured_image_id' => $mgtAcca->id]);
            }
            if ($mgtCampus) {
                AcademicProgram::query()->where('faculty_id', $mgt->id)->whereIn('slug_en', ['economics', 'management-information-systems', 'marketing-international-business', 'human-resource-management'])->update(['featured_image_id' => $mgtCampus->id]);
            }
            $assignNewsPool($mgt, [$mgtAcca, $mgtCampus, $mgtGrad]);

            $layout = $mgt->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/management.webp', 'images/faculties/official/management-campus.webp', 'images/faculties/official/mgt-acca-banner.webp', 'images/faculties/official/msa-greenwich-graduates.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/official/management-campus.webp';
            $layout['story_image'] = 'images/faculties/official/mgt-graduates-employers.webp';
            $layout['news_images'] = ['images/faculties/official/mgt-acca-banner.webp', 'images/faculties/official/management-campus.webp', 'images/faculties/official/mgt-graduates-employers.webp'];
            $layout['gallery_images'] = ['images/faculties/management.webp', 'images/faculties/official/management-campus.webp', 'images/faculties/official/mgt-acca-banner.webp', 'images/faculties/official/mgt-graduates-employers.webp'];
            $layout['certificates'] = [
                ['image' => 'images/faculties/official/mgt-cert-acca-accounting.webp', 'title_en' => 'ACCA BA (Hons) Accounting Exemptions (2024–2028)', 'title_ar' => 'شهادة إعفاءات ACCA لبرنامج المحاسبة (2024–2028)'],
                ['image' => 'images/faculties/official/mgt-cert-acca-finance.webp', 'title_en' => 'ACCA BA (Hons) Finance & Investment Management Exemptions (2025–2028)', 'title_ar' => 'شهادة إعفاءات ACCA لبرنامج التمويل والاستثمار (2025–2028)'],
            ];
            $mgt->update(['homepage_layout' => $layout]);
        }

        // 11. LANGUAGES: Dean Prof. Soha Raafat + Conferences + Graduate Employers + Campus
        if ($lang = $bySlug->get('languages')) {
            $registerMedia($lang, 'images/faculties/official/lang-dean-soha-raafat.webp', 'Prof. Soha Raafat — Dean of Languages', 'أ.د. سهى رأفت — عميدة كلية اللغات', ['official', 'dean']);
            $langCamp = $registerMedia($lang, 'images/faculties/official/languages-campus.webp', 'MSA Faculty of Languages Academic Vision & Campus', 'أنشطة ورؤية كلية اللغات بجامعة MSA', ['official', 'campus']);
            $langConf = $registerMedia($lang, 'images/faculties/official/lang-conferences.webp', 'Faculty of Languages International Conferences', 'المؤتمرات العلمية الدولية لكلية اللغات', ['official', 'conference']);
            $langGrad = $registerMedia($lang, 'images/faculties/official/lang-graduates-employers.webp', 'Where MSA Faculty of Languages Graduates Work', 'جهات توظيف خريجي كلية اللغات بجامعة MSA', ['official', 'graduates']);

            if ($langConf) {
                AcademicProgram::query()->where('faculty_id', $lang->id)->where('degree_type', 'bachelor')->update(['featured_image_id' => $langConf->id]);
            }
            $assignNewsPool($lang, [$langConf, $langCamp, $langGrad]);

            $layout = $lang->homepage_layout ?? [];
            $layout['journey_images'] = ['images/faculties/languages.webp', 'images/faculties/official/languages-campus.webp', 'images/faculties/official/lang-conferences.webp', 'images/faculties/official/lang-graduates-employers.webp'];
            $layout['lab_showcase_image'] = 'images/faculties/official/languages-campus.webp';
            $layout['story_image'] = 'images/faculties/official/lang-graduates-employers.webp';
            $layout['news_images'] = ['images/faculties/official/lang-conferences.webp', 'images/faculties/official/languages-campus.webp', 'images/faculties/official/lang-graduates-employers.webp'];
            $layout['gallery_images'] = ['images/faculties/languages.webp', 'images/faculties/official/languages-campus.webp', 'images/faculties/official/lang-conferences.webp', 'images/faculties/official/lang-graduates-employers.webp'];
            $layout['leadership'] = array_merge($layout['leadership'] ?? [], [
                'image' => 'images/faculties/official/lang-dean-soha-raafat.webp',
                'name_en' => $layout['leadership']['name_en'] ?? 'Prof. Soha Raafat',
                'name_ar' => $layout['leadership']['name_ar'] ?? 'أ.د. سهى رأفت',
                'role_en' => 'Dean, Faculty of Languages — MSA University',
                'role_ar' => 'عميدة كلية اللغات — جامعة MSA',
            ]);
            $lang->update(['homepage_layout' => $layout]);
        }
    }
}
