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

        $bySlug = Faculty::query()->get()->keyBy('slug');

        // 1. ENGINEERING: 6 Official Per-Major Photos + Prep Year + Federation of Arab Engineers 2026 Certificate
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
                    AcademicProgram::query()
                        ->where('faculty_id', $eng->id)
                        ->where('code', $code)
                        ->update(['featured_image_id' => $media->id]);
                }
            }

            $registerMedia($eng, 'images/faculties/official/eng-gse.webp', 'General Systems Engineering Preparatory Year', 'السنة الإعدادية الهندسية الموحدة', ['official', 'foundation']);
            $registerMedia($eng, 'images/faculties/official/eng-cert-naqaae.webp', 'MSA Faculty of Engineering NAQAAE Accreditation Certificate', 'شهادة اعتماد الهيئة القومية لضمان الجودة NAQAAE لكلية الهندسة', ['official', 'accreditation']);
            $registerMedia($eng, 'images/faculties/official/eng-cert-fae.webp', 'Federation of Arab Engineers Accreditation Certificate 2026', 'شهادة اعتماد اتحاد المهندسين العرب 2026', ['official', 'accreditation']);
            $outstandingMedia = $registerMedia($eng, 'images/faculties/official/eng-outstanding-hub.webp', 'Faculty of Engineering Outstanding Hub Research Initiative', 'مبادرة Outstanding Hub للبحث العلمي بكلية الهندسة', ['official', 'research']);
            $gradMedia = $registerMedia($eng, 'images/faculties/official/msa-greenwich-graduates.webp', 'MSA Graduates at University of Greenwich London', 'خريجو جامعة MSA في جامعة جرينتش بلندن', ['official', 'graduates']);

            // Register official Engineering leadership & department head portraits
            $registerMedia($eng, 'images/faculties/official/eng-dean-nahed-sobhi.webp', 'Prof. Dr. Nahed Sobhi — Dean of Faculty of Engineering', 'أ.د. ناهد صبحي — عميدة كلية الهندسة', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-maysa-omar.webp', 'Prof. Dr. Maysa Omar — Architectural Systems Engineering', 'أ.د. مايسة عمر — هندسة النظم المعمارية', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-emad-helal.webp', 'Assoc. Prof. Emad Helal — Civil Engineering Systems', 'أ.م.د. عماد هلال — هندسة النظم المدنية', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-ahmed-diaa.webp', 'Dr. Ahmed Mohamed Diaa Eldeen — Electrical Communication & Electronics', 'د. أحمد محمد ضياء الدين — هندسة الاتصالات والإلكترونيات', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-mohamed-elsaed.webp', 'Dr. Mohamed Elsaed Hassan — Industrial Systems Engineering', 'د. محمد السعيد حسن — هندسة النظم الصناعية', ['official', 'leadership']);
            $registerMedia($eng, 'images/faculties/official/eng-head-mostafa-zaki.webp', 'Prof. Mostafa Zaki — Mechatronics Systems Engineering', 'أ.د. مصطفى زكي — هندسة نظم الميكاترونكس', ['official', 'leadership']);

            // Assign topic-matched distinct official images to Engineering newsroom articles
            $engNewsBySlug = [
                'riba-part-1-unconditional-validation-architectural-engineering' => $engMediaByCode['ASE'] ?? null,
                'project-management-feasibility-studies-construction-projects' => $engMediaByCode['CES'] ?? null,
                'ibm-data-engineering-series-cse' => $engMediaByCode['CSE'] ?? null,
                'green-technology-cooperation-with-china' => $engMediaByCode['ISE'] ?? null,
                'second-engineering-conference-intelligent-sustainable-environment' => $engMediaByCode['ECE'] ?? null,
                'students-research-publications-peer-reviewed-journals' => $outstandingMedia,
                'faculty-of-engineering-graduation-projects-showcase' => $gradMedia,
            ];
            $engNewsFallback = array_values(array_filter([
                $engMediaByCode['MSE'] ?? null,
                $engMediaByCode['ECE'] ?? null,
                $engMediaByCode['CES'] ?? null,
                $gradMedia,
            ]));
            News::query()->where('faculty_id', $eng->id)->orderByDesc('published_at')->get()->each(function (News $item, int $idx) use ($engNewsBySlug, $engNewsFallback): void {
                $matched = $engNewsBySlug[$item->slug_en] ?? ($engNewsFallback[$idx % max(count($engNewsFallback), 1)] ?? null);
                if ($matched) {
                    $item->update(['featured_image_id' => $matched->id]);
                }
            });

            $layout = $eng->homepage_layout ?? [];
            $layout['journey_images'] = [
                'images/faculties/official/eng-gse.webp',
                'images/faculties/official/eng-ase.webp',
                'images/faculties/official/eng-cse.webp',
                'images/faculties/official/eng-ise.webp',
                'images/faculties/engineering-expo.webp',
            ];
            $layout['lab_showcase_image'] = 'images/faculties/engineering-studio.webp';
            $layout['story_image'] = 'images/faculties/official/msa-greenwich-graduates.webp';
            $layout['news_images'] = [
                'images/faculties/official/eng-ase.webp',
                'images/faculties/official/eng-ces.webp',
                'images/faculties/official/eng-cse.webp',
                'images/faculties/official/eng-outstanding-hub.webp',
            ];
            $layout['gallery_images'] = [
                'images/faculties/engineering-studio.webp',
                'images/faculties/official/eng-ise.webp',
                'images/faculties/official/eng-mse.webp',
                'images/faculties/engineering-expo.webp',
            ];
            $layout['certificates'] = [
                [
                    'image' => 'images/faculties/official/eng-cert-naqaae.webp',
                    'title_en' => 'NAQAAE Institutional Accreditation Certificate (Initial Award: April 2021)',
                    'title_ar' => 'شهادة الاعتماد المؤسسي من الهيئة القومية لضمان الجودة NAQAAE (منح أولي: أبريل 2021)',
                ],
                [
                    'image' => 'images/faculties/official/eng-cert-fae.webp',
                    'title_en' => 'Federation of Arab Engineers (ACAET) Accreditation Certificate (2026)',
                    'title_ar' => 'شهادة اعتماد اتحاد المهندسين العرب (2026)',
                ],
            ];
            $eng->update(['homepage_layout' => $layout]);
        }

        // 2. COMPUTER SCIENCE: Real MSA Lab, Board of Study, Official NAQAAE Certificate & Leadership
        if ($cs = $bySlug->get('cs')) {
            $csLab = $registerMedia($cs, 'images/faculties/official/cs-lab-real.webp', 'MSA Computer Science Computing Lab', 'معمل كلية علوم الحاسب بجامعة MSA', ['official', 'lab']);
            $csBoard = $registerMedia($cs, 'images/faculties/official/cs-board.webp', 'MSA Computer Science Academic Board & Workshops', 'مجلس الدراسات والأنشطة بكلية علوم الحاسب', ['official', 'campus']);
            $registerMedia($cs, 'images/faculties/official/cs-cert-naqaae.webp', 'MSA Computer Science Official NAQAAE Accreditation Certificate', 'شهادة اعتماد الهيئة القومية لضمان الجودة NAQAAE لكلية علوم الحاسب', ['official', 'accreditation']);
            $registerMedia($cs, 'images/faculties/official/cs-leadership.webp', 'Faculty of Computer Science Academic Leadership', 'القيادة الأكاديمية لكلية علوم الحاسب', ['official', 'leadership']);

            if ($csLab) {
                AcademicProgram::query()->where('faculty_id', $cs->id)->where('code', 'CSP')->update(['featured_image_id' => $csLab->id]);
            }
            if ($csBoard) {
                AcademicProgram::query()->where('faculty_id', $cs->id)->where('code', 'SEP')->update(['featured_image_id' => $csBoard->id]);
            }

            $layout = $cs->homepage_layout ?? [];
            $layout['gallery_images'] = [
                'images/faculties/cs.webp',
                'images/faculties/official/cs-lab-real.webp',
                'images/faculties/official/cs-board.webp',
            ];
            $layout['leadership'] = [
                'image' => 'images/faculties/official/cs-leadership.webp',
                'name_en' => 'Faculty of Computer Science Leadership',
                'name_ar' => 'القيادة الأكاديمية لكلية علوم الحاسب',
                'role_en' => 'Academic Excellence & Greenwich UK Validation',
                'role_ar' => 'التميز الأكاديمي والاعتماد البريطاني من جامعة جرينتش',
            ];
            $layout['certificates'] = [
                [
                    'image' => 'images/faculties/official/cs-cert-naqaae.webp',
                    'title_en' => 'Official NAQAAE Institutional Accreditation Certificate',
                    'title_ar' => 'شهادة الاعتماد المؤسسي الرسمية من NAQAAE',
                ],
            ];
            $cs->update(['homepage_layout' => $layout]);
        }

        // 3. DENTISTRY: Official Leadership Portrait
        if ($dent = $bySlug->get('dentistry')) {
            $registerMedia($dent, 'images/faculties/official/dentistry-leadership.webp', 'Faculty of Dentistry Leadership Portrait', 'القيادة الأكاديمية لكلية طب الأسنان', ['official', 'leadership']);

            $layout = $dent->homepage_layout ?? [];
            $layout['leadership'] = [
                'image' => 'images/faculties/official/dentistry-leadership.webp',
                'name_en' => 'Faculty of Dentistry Leadership',
                'name_ar' => 'إدارة وعمادة كلية طب الأسنان',
                'role_en' => 'NAQAAE Accredited · MSA Oral & Dental Hospital',
                'role_ar' => 'معتمدة من NAQAAE · مستشفى طب الفم والأسنان الجامعي',
            ];
            $dent->update(['homepage_layout' => $layout]);
        }

        // 4. PHYSICAL THERAPY: Official Dean Portrait (Prof. Olfat Diab)
        if ($pt = $bySlug->get('physical-therapy')) {
            $registerMedia($pt, 'images/faculties/official/pt-dean.webp', 'Prof. Olfat Diab — Faculty of Physical Therapy', 'أ.د. ألفت دياب — كلية العلاج الطبيعي', ['official', 'dean']);

            $layout = $pt->homepage_layout ?? [];
            $layout['leadership'] = [
                'image' => 'images/faculties/official/pt-dean.webp',
                'name_en' => 'Prof. Olfat Diab',
                'name_ar' => 'أ.د. ألفت دياب',
                'role_en' => 'Dean, Faculty of Physical Therapy — MSA University',
                'role_ar' => 'عميدة كلية العلاج الطبيعي — جامعة MSA',
            ];
            $pt->update(['homepage_layout' => $layout]);
        }

        // 5. BIOTECHNOLOGY: Real Student Cohort, Official NAQAAE Certificate & Dean Portrait
        if ($bio = $bySlug->get('biotechnology')) {
            $registerMedia($bio, 'images/faculties/official/biotech-cohort.webp', 'MSA Biotechnology Graduated Cohort', 'خريجو كلية التكنولوجيا الحيوية بجامعة MSA', ['official', 'campus']);
            $registerMedia($bio, 'images/faculties/official/biotech-cert-naqaae.webp', 'Biotechnology National Accreditation Certificate', 'شهادة الاعتماد القومي لكلية التكنولوجيا الحيوية', ['official', 'accreditation']);
            $registerMedia($bio, 'images/faculties/official/biotech-dean.webp', 'Prof. Gehan Safwat El-Hussieny — Dean of Biotechnology', 'أ.د. جيهان صفوت الحسيني — عميدة كلية التكنولوجيا الحيوية', ['official', 'dean']);

            $layout = $bio->homepage_layout ?? [];
            $layout['gallery_images'] = [
                'images/faculties/biotechnology.webp',
                'images/faculties/official/biotech-cohort.webp',
            ];
            $layout['leadership'] = [
                'image' => 'images/faculties/official/biotech-dean.webp',
                'name_en' => 'Prof. Gehan Safwat El-Hussieny',
                'name_ar' => 'أ.د. جيهان صفوت الحسيني',
                'role_en' => 'Dean, Faculty of Biotechnology — MSA University',
                'role_ar' => 'عميدة كلية التكنولوجيا الحيوية — جامعة MSA',
            ];
            $layout['certificates'] = [
                [
                    'image' => 'images/faculties/official/biotech-cert-naqaae.webp',
                    'title_en' => 'National Accreditation Certificate — Faculty of Biotechnology',
                    'title_ar' => 'شهادة الاعتماد القومي لكلية التكنولوجيا الحيوية',
                ],
            ];
            $bio->update(['homepage_layout' => $layout]);
        }

        // 6. NUTRITION & FOOD TECHNOLOGY: 3 Real High-Res MSA Laboratory Photographs!
        if ($nft = $bySlug->get('nutrition')) {
            $registerMedia($nft, 'images/faculties/official/nutrition-lab-1.webp', 'MSA Nutrition & Food Technology Laboratory', 'معمل كلية التغذية وتكنولوجيا الغذاء بجامعة MSA', ['official', 'lab']);
            $registerMedia($nft, 'images/faculties/official/nutrition-lab-2.webp', 'MSA Food Analysis & Applied Lab Session', 'تطبيقات عملية داخل معامل التغذية بجامعة MSA', ['official', 'lab']);
            $registerMedia($nft, 'images/faculties/official/nutrition-lab-3.webp', 'MSA Food Technology Research Bench', 'تجهيزات معامل تكنولوجيا الغذاء بجامعة MSA', ['official', 'lab']);

            $layout = $nft->homepage_layout ?? [];
            $layout['hero_image'] = 'images/faculties/official/nutrition-lab-1.webp';
            $layout['gallery_images'] = [
                'images/faculties/official/nutrition-lab-1.webp',
                'images/faculties/official/nutrition-lab-2.webp',
                'images/faculties/official/nutrition-lab-3.webp',
            ];
            $nft->update(['homepage_layout' => $layout]);
        }

        // 7. ARTS & DESIGN: Real MSA Student Projects & Exhibitions
        if ($art = $bySlug->get('arts-design')) {
            $p1 = $registerMedia($art, 'images/faculties/official/arts-project-1.webp', '6th of October Green Sustainable City Student Project', 'مشروع طلابي: مدينة 6 أكتوبر الخضراء المستدامة', ['official', 'project']);
            $p2 = $registerMedia($art, 'images/faculties/official/arts-project-2.webp', 'MSA Arts & Design Packaging & Brand Project', 'مشروع تصميم وتغليف لطلاب الفنون والتصميم', ['official', 'project']);
            $p3 = $registerMedia($art, 'images/faculties/official/arts-project-3.webp', 'MSA Sustainable Plant Packaging Design Project', 'مشروع التصميم المستدام للتغليف', ['official', 'project']);

            if ($p1) {
                AcademicProgram::query()->where('faculty_id', $art->id)->where('code', 'INT')->update(['featured_image_id' => $p1->id]);
            }
            if ($p2) {
                AcademicProgram::query()->where('faculty_id', $art->id)->where('code', 'GRA')->update(['featured_image_id' => $p2->id]);
            }
            if ($p3) {
                AcademicProgram::query()->where('faculty_id', $art->id)->where('code', 'FASH')->update(['featured_image_id' => $p3->id]);
            }

            $layout = $art->homepage_layout ?? [];
            $layout['gallery_images'] = [
                'images/faculties/arts-design.webp',
                'images/faculties/official/arts-project-1.webp',
                'images/faculties/official/arts-project-2.webp',
                'images/faculties/official/arts-project-3.webp',
            ];
            $art->update(['homepage_layout' => $layout]);
        }

        // 8. MASS COMMUNICATION: Real MSA Practical Training, Speakers & ACT Conference
        if ($mc = $bySlug->get('mass-communication')) {
            $registerMedia($mc, 'images/faculties/official/mc-training.webp', 'MSA Mass Communication Practical Training Studio', 'التدريب العملي لطلاب كلية الإعلام بجامعة MSA', ['official', 'studio']);
            $registerMedia($mc, 'images/faculties/official/mc-speaker.webp', 'MSA Mass Communication Industry Guest Speaker Session', 'ندوات ضيوف صناعة الإعلام بكلية الإعلام', ['official', 'event']);
            $registerMedia($mc, 'images/faculties/official/mc-conference.webp', 'Annual Conference for Transformation in Media (ACT)', 'المؤتمر السنوي للتحول في الإعلام ACT', ['official', 'conference']);

            $layout = $mc->homepage_layout ?? [];
            $layout['gallery_images'] = [
                'images/faculties/mass-communication.webp',
                'images/faculties/official/mc-training.webp',
                'images/faculties/official/mc-speaker.webp',
            ];
            $mc->update(['homepage_layout' => $layout]);
        }

        // 9. PHARMACY: Real Summer Training & Campus Life
        if ($ph = $bySlug->get('pharmacy')) {
            $registerMedia($ph, 'images/faculties/official/pharmacy-training.webp', 'MSA Pharmacy Clinical Summer Training', 'التدريب الصيفي الإكلينيكي بكلية الصيدلة', ['official', 'training']);
            $registerMedia($ph, 'images/faculties/official/pharmacy-campus-1.webp', 'MSA Faculty of Pharmacy Campus Activities', 'أنشطة وفعاليات كلية الصيدلة بجامعة MSA', ['official', 'campus']);
            $registerMedia($ph, 'images/faculties/official/pharmacy-campus-2.webp', 'MSA Pharmacy Academic Workshops', 'ورش العمل الأكاديمية بكلية الصيدلة', ['official', 'campus']);

            $layout = $ph->homepage_layout ?? [];
            $layout['gallery_images'] = [
                'images/faculties/pharmacy.webp',
                'images/faculties/official/pharmacy-training.webp',
                'images/faculties/official/pharmacy-campus-1.webp',
            ];
            $ph->update(['homepage_layout' => $layout]);
        }

        // 10. LANGUAGES & 11. MANAGEMENT
        if ($lang = $bySlug->get('languages')) {
            $registerMedia($lang, 'images/faculties/official/languages-campus.webp', 'MSA Faculty of Languages Academic Vision & Campus', 'أنشطة ورؤية كلية اللغات بجامعة MSA', ['official', 'campus']);
            $layout = $lang->homepage_layout ?? [];
            $layout['gallery_images'] = ['images/faculties/languages.webp', 'images/faculties/official/languages-campus.webp'];
            $lang->update(['homepage_layout' => $layout]);
        }

        if ($mgt = $bySlug->get('management')) {
            $registerMedia($mgt, 'images/faculties/official/management-campus.webp', 'MSA Faculty of Management Sciences Services & Campus', 'خدمات وأنشطة كلية العلوم الإدارية بجامعة MSA', ['official', 'campus']);
            $layout = $mgt->homepage_layout ?? [];
            $layout['gallery_images'] = ['images/faculties/management.webp', 'images/faculties/official/management-campus.webp'];
            $mgt->update(['homepage_layout' => $layout]);
        }
    }
}
