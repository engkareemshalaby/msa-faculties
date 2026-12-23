<?php

namespace Database\Seeders;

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
use Illuminate\Database\Seeder;

class DentistryShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        $faculty = Faculty::query()->where('slug', 'dentistry')->first();
        if (! $faculty) {
            return;
        }

        $authorId = User::query()->where('is_super_admin', true)->value('id');

        $faculty->update([
            'name_en' => 'Faculty of Dentistry',
            'name_ar' => 'كلية طب الأسنان',
            'short_name_en' => 'Dentistry',
            'short_name_ar' => 'طب الأسنان',
            'description_en' => 'NAQAAE institutionally and programmatically accredited Faculty of Dentistry operating a 420+ station Oral Hospital across 14 specialized clinics serving ~60,000 patients annually, acknowledged by ADEE.',
            'description_ar' => 'كلية طب الأسنان المعتمدة مؤسسيًا وبرنامجيًا من الهيئة القومية لضمان الجودة (NAQAAE)، وتضم مستشفى أسنان جامعيًا يضم أكثر من 420 وحدة علاجية عبر 14 عيادة تخصصية تخدم نحو 60,000 مريض سنويًا.',
            'logo_path' => 'images/branding/faculties/dentistry.png',
            'favicon_path' => 'images/branding/faculties/dentistry.png',
            'primary_color' => '#062B4B',
            'secondary_color' => '#095683',
            'homepage_layout' => [
                'template' => 'stem_innovation',
                'hero_layout' => 'editorial_split',
                'scene_3d' => 'dentistry_arch',
                'animation_intensity' => 'refined',
                'visual_pattern' => 'architectural_grid',
                'hero_image' => 'images/faculties/dentistry.webp',
                'gallery_images' => [
                    'images/faculties/dentistry.webp',
                    'images/faculties/pharmacy.webp',
                    'images/faculties/biotechnology.webp',
                ],
                'headline_en' => 'Precision Digital Dentistry & Clinical Hospital Care',
                'highlight_en' => 'Digital Dentistry',
                'headline_ar' => 'دقة طب الأسنان الرقمي والرعاية الإكلينيكية المتكاملة',
                'highlight_ar' => 'طب الأسنان الرقمي',
                'uk_partner_en' => 'NAQAAE Accredited (2nd Cycle) · ADEE Validated Training Center',
                'uk_partner_ar' => 'معتمدة من NAQAAE (تجديد ثانٍ) · مركز تدريب معتمد من ADEE الأوروبية',
                'stats' => [
                    ['value' => '420+', 'label_en' => 'Hospital Dental Stations', 'label_ar' => 'وحدة أسنان علاجية بالمستشفى'],
                    ['value' => '14', 'label_en' => 'Specialized Dental Clinics', 'label_ar' => 'عيادة تخصصية متكاملة'],
                    ['value' => '60K', 'label_en' => 'Annual Patients Treated', 'label_ar' => 'مريض يتلقون العلاج سنويًا'],
                    ['value' => '5+1', 'label_en' => 'Years (BDS + Internship)', 'label_ar' => 'سنوات (بكالوريوس + امتياز)'],
                ],
                'journey' => [
                    [
                        'yr' => '01',
                        'title_en' => 'Foundational Medical & Oral Sciences',
                        'title_ar' => 'العلوم الطبية الأساسية وعلوم الفم',
                        'desc_en' => 'Master human anatomy, oral histology, physiology, biochemistry, and dental biomaterials as the scientific bedrock of clinical dentistry.',
                        'desc_ar' => 'إتقان التشريح الطبي وأنسجة الفم والفسيولوجيا والكيمياء الحيوية والمواد الحيوية لطب الأسنان.',
                    ],
                    [
                        'yr' => '02',
                        'title_en' => 'Pre-Clinical Phantom Simulation Mastery',
                        'title_ar' => 'التدريب ما قبل الإكلينيكي بمعامل المحاكاة',
                        'desc_en' => 'Develop precision hand skills in operative dentistry, fixed and removable prosthodontics, and endodontics inside phantom-head simulation labs.',
                        'desc_ar' => 'تنمية المهارات اليدوية الدقيقة في العلاج التحفظي والتركيبات وعلاج الجذور داخل معامل المحاكاة.',
                    ],
                    [
                        'yr' => '03',
                        'title_en' => 'Transition to Supervised Hospital Clinics',
                        'title_ar' => 'الانتقال للتدريب الإكلينيكي داخل مستشفى الأسنان',
                        'desc_en' => 'Begin supervised clinical patient care across MSA’s electronic registration system, diagnostic radiology, periodontology, and restorative clinics.',
                        'desc_ar' => 'بدء الكشف والعلاج تحت الإشراف الأكاديمي باستخدام نظام السجلات الإلكتروني وأشعة البانوراما والـ CBCT.',
                    ],
                    [
                        'yr' => '04',
                        'title_en' => 'Multi-Specialty Clinical Care & Digital Diagnostics',
                        'title_ar' => 'العلاج التخصصي المتكامل والتصوير الرقمي',
                        'desc_en' => 'Rotate through Pediatric Dentistry, Orthodontics, Dental Emergency, Prosthodontics, and Oral Medicine across 14 specialized clinics.',
                        'desc_ar' => 'التدريب التخصصي في طب أسنان الأطفال والتقويم والطوارئ والتركيبات وطب الفم عبر 14 عيادة متخصصة.',
                    ],
                    [
                        'yr' => '05+1',
                        'title_en' => 'Oral Surgery, Implantology & Mandatory Internship',
                        'title_ar' => 'جراحة الفم والزراعة وسنة الامتياز الإكلينيكية',
                        'desc_en' => 'Complete advanced oral and maxillofacial surgery, implantology, operating-room exposure, and the mandatory clinical internship year.',
                        'desc_ar' => 'إتمام حالات جراحة الفم والوجه والفكين وزراعة الأسنان وغرف العمليات المجهزة ثم سنة الامتياز الإكلينيكية.',
                    ],
                ],
            ],
        ]);

        // Clean generic placeholders so authentic clinical departments/programs shine
        Department::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', ['core-studies', 'dentistry-bds', 'dentistry-clin-d', 'dentistry-msc-d'])->delete();
        AcademicProgram::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', ['bachelor-honours', 'prog-dentistry-bds', 'prog-dentistry-clin-d', 'prog-dentistry-msc-d'])->delete();

        $tracks = [
            [
                'code' => 'BDS',
                'slug' => 'bachelor-dental-surgery',
                'name_en' => 'Bachelor of Oral & Dental Medicine and Surgery (BDS)',
                'name_ar' => 'بكالوريوس طب وجراحة الفم والأسنان (BDS)',
                'summary_en' => 'NAQAAE programmatically accredited 5-year degree + 1-year clinical internship supported by MSA’s 420+ station teaching dental hospital.',
                'summary_ar' => 'برنامج البكالوريوس المعتمد برنامجيًا من NAQAAE لمدة 5 سنوات + سنة امتياز داخل مستشفى الأسنان الجامعي بـ 420+ وحدة علاجية.',
                'overview_en' => '<p>The Bachelor of Oral and Dental Medicine and Surgery (BDS) integrates biomedical fundamentals, pre-clinical simulation, and extensive clinical patient training across 14 specialized clinics and general-anesthesia operating suites.</p>',
                'overview_ar' => '<p>يدمج برنامج بكالوريوس طب وجراحة الفم والأسنان بين العلوم الطبية الأساسية ومعامل المحاكاة والتدريب الإكلينيكي المكثف داخل 14 عيادة متخصصة وغرف عمليات مجهزة.</p>',
                'careers_en' => "Licensed General & Restorative Dental Surgeon\nHospital Dental Resident & Specialist Track\nDigital CAD/CAM & Cosmetic Dentistry Clinician\nAcademic Researcher & Postgraduate Candidate",
                'careers_ar' => "طبيب وجراح فم وأسنان معتمد\nطبيب مقيم ومسار تخصص بالمستشفيات\nمتخصص طب الأسنان الرقمي والتجميلي\nباحث أكاديمي ومسار الدراسات العليا",
            ],
            [
                'code' => 'OMS',
                'slug' => 'oral-maxillofacial-surgery-implants',
                'name_en' => 'Oral & Maxillofacial Surgery & Dental Implants',
                'name_ar' => 'جراحة الفم والوجه والفكين وزراعة الأسنان',
                'summary_en' => 'Clinical surgical training, implantology protocols, CBCT-guided surgical planning, and equipped general anesthesia operating rooms.',
                'summary_ar' => 'التدريب الجراحي الإكلينيكي، بروتوكولات زراعة الأسنان، التخطيط الجراحي بـ CBCT، وغرف العمليات المجهزة للتخدير الكلي.',
                'overview_en' => '<p>Dedicated surgical clinics and operating theaters train students and postgraduates in dentoalveolar surgery, implantology, and emergency trauma care using 3D CBCT diagnostics.</p>',
                'overview_ar' => '<p>توفر عيادات الجراحة وغرف العمليات تدريبًا متقدمًا في جراحات الفم وزراعة الأسنان والتخطيط ثلاثي الأبعاد باستخدام أشعة CBCT.</p>',
                'careers_en' => "Oral & Maxillofacial Surgery Track\nImplantology & Digital Guided Surgery\nHospital Surgical Care Teams",
                'careers_ar' => "مسار جراحة الفم والوجه والفكين\nزراعة الأسنان الموجهة رقميًا\nفرق الجراحة بالمستشفيات المتخصصة",
            ],
            [
                'code' => 'ORT',
                'slug' => 'orthodontics-pediatric-dentistry',
                'name_en' => 'Orthodontics & Pediatric Dentistry',
                'name_ar' => 'تقويم الأسنان وطب أسنان الأطفال',
                'summary_en' => 'Dedicated pediatric and orthodontic hospital clinics focusing on craniofacial growth, preventive care, and digital aligner/fixed orthodontics.',
                'summary_ar' => 'عيادات تخصصية لطب أسنان الأطفال وتقويم الأسنان تركز على النمو الوجهي والوقاية والتقويم الرقمي.',
                'overview_en' => '<p>Specialized clinics deliver comprehensive orthodontic diagnostics and child-centered preventive and restorative care under direct specialist faculty supervision.</p>',
                'overview_ar' => '<p>تقدم العيادات المتخصصة تشخيصًا دقيقًا لتقويم الأسنان ورعاية وقائية وعلاجية شاملة للأطفال تحت إشراف أساتذة متخصصين.</p>',
                'careers_en' => "Orthodontics Postgraduate Specialist\nPediatric Dentistry Clinician\nPreventive Community Oral Health Lead",
                'careers_ar' => "أخصائي تقويم أسنان (دراسات عليا)\nطبيب أسنان أطفال متخصص\nقيادة برامج صحة الفم الوقائية",
            ],
            [
                'code' => 'PROS',
                'slug' => 'restorative-prosthodontics-radiology',
                'name_en' => 'Conservative Dentistry, Prosthodontics & CBCT Radiology',
                'name_ar' => 'العلاج التحفظي والتركيبات والأشعة التشخيصية CBCT',
                'summary_en' => 'Digital restorative workflows, endodontics, fixed and removable prosthodontics, panoramic imaging, and 3D Cone Beam CT diagnostics.',
                'summary_ar' => 'العلاج التحفظي وعلاج الجذور والتركيبات الثابتة والمتحركة ووحدة الأشعة البانورامية والتصوير المقطعي CBCT.',
                'overview_en' => '<p>Combines conservative restorative care and prosthodontic rehabilitation with MSA’s advanced digital radiology unit (Panoramic X-Ray and CBCT).</p>',
                'overview_ar' => '<p>يجمع بين العلاج التحفظي والتركيبات السنية ووحدة الأشعة التشخيصية المتطورة (البانوراما والـ CBCT).</p>',
                'careers_en' => "Restorative & Endodontic Specialist\nDigital Prosthodontics & CAD/CAM Clinician\nOral & Maxillofacial Radiology Specialist",
                'careers_ar' => "متخصص العلاج التحفظي وعلاج الجذور\nمتخصص التركيبات الرقمية CAD/CAM\nأخصائي أشعة الفم والوجه والفكين",
            ],
        ];

        $departmentsByCode = [];
        foreach ($tracks as $i => $t) {
            $dept = Department::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $t['slug']],
                [
                    'code' => $t['code'],
                    'name_en' => $t['name_en'],
                    'name_ar' => $t['name_ar'],
                    'slug_ar' => $t['slug'].'-ar',
                    'description_en' => $t['summary_en'],
                    'description_ar' => $t['summary_ar'],
                    'status' => 'published',
                    'sort_order' => $i + 1,
                ]
            );
            $departmentsByCode[$t['code']] = $dept;

            AcademicProgram::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'dent-'.$t['slug']],
                [
                    'department_id' => $dept->id,
                    'code' => $t['code'],
                    'degree_type' => $t['code'] === 'BDS' ? 'bachelor' : 'postgraduate',
                    'name_en' => $t['name_en'],
                    'name_ar' => $t['name_ar'],
                    'slug_ar' => 'dent-'.$t['slug'].'-ar',
                    'summary_en' => $t['summary_en'],
                    'summary_ar' => $t['summary_ar'],
                    'overview_en' => $t['overview_en'],
                    'overview_ar' => $t['overview_ar'],
                    'duration_years' => 5,
                    'credit_hours' => null,
                    'admission_requirements_en' => 'Egyptian Thanaweya Amma (Science Section) or equivalent international qualification meeting Egyptian Supreme Council of Universities & MSA admission regulations.',
                    'admission_requirements_ar' => 'الثانوية العامة (شعبة علمي علوم) أو ما يعادلها من الشهادات الدولية وفق شروط المجلس الأعلى للجامعات وقواعد القبول بجامعة MSA.',
                    'career_opportunities_en' => $t['careers_en'],
                    'career_opportunities_ar' => $t['careers_ar'],
                    'status' => 'published',
                    'sort_order' => $i + 1,
                ]
            );
        }

        // Authentic Dental Hospital & Specialized Facilities
        Facility::query()->where('faculty_id', $faculty->id)->where('slug_en', 'dentistry-flagship-lab')->delete();
        $facilities = [
            [
                'slug' => 'msa-oral-dental-hospital',
                'dept' => 'BDS',
                'name_en' => 'MSA University Oral & Dental Hospital (420+ Stations)',
                'name_ar' => 'مستشفى طب الفم والأسنان الجامعي (أكثر من 420 وحدة علاجية)',
                'equipment_en' => '420+ modern dental treatment units distributed across 14 specialized clinics, electronic patient registration & digital clinical record system, serving ~60,000 patients annually.',
                'equipment_ar' => 'أكثر من 420 وحدة علاجية موزعة على 14 عيادة تخصصية بنظام تسجيل وملفات إلكتروني يخدم نحو 60,000 مريض سنويًا.',
                'location_en' => 'MSA Dental Hospital Complex — 6th of October Campus',
                'location_ar' => 'مجمع مستشفى طب الأسنان — حرم جامعة MSA بمدينة 6 أكتوبر',
                'capacity' => 420,
            ],
            [
                'slug' => 'digital-radiology-cbct-unit',
                'dept' => 'PROS',
                'name_en' => 'Advanced Oral Radiology & 3D CBCT Diagnostic Unit',
                'name_ar' => 'وحدة الأشعة التشخيصية والتصوير المقطعي ثلاثي الأبعاد CBCT',
                'equipment_en' => 'Digital Panoramic X-Ray machines, Cone Beam Computed Tomography (CBCT) 3D imaging systems, and digital cephalometric diagnostics.',
                'equipment_ar' => 'أجهزة الأشعة البانورامية الرقمية، والتصوير المقطعي ثلاثي الأبعاد CBCT، والتشخيص الرقمي للوجه والفكين.',
                'location_en' => 'Dental Hospital — Diagnostic Imaging Wing',
                'location_ar' => 'مستشفى طب الأسنان — جناح الأشعة التشخيصية',
                'capacity' => 24,
            ],
            [
                'slug' => 'general-anesthesia-surgical-suites',
                'dept' => 'OMS',
                'name_en' => 'General Anesthesia Operating Rooms & Implantology Suites',
                'name_ar' => 'غرف العمليات الجراحية للتخدير الكلي وأجنحة زراعة الأسنان',
                'equipment_en' => 'Fully equipped hospital operating rooms for oral and maxillofacial procedures under general anesthesia, sterile implantology & emergency dental clinic.',
                'equipment_ar' => 'غرف عمليات مجهزة بالكامل لجراحات الفم والوجه والفكين تحت التخدير الكلي، وأجنحة زراعة الأسنان وعيادة الطوارئ.',
                'location_en' => 'Dental Hospital — Surgical Floor',
                'location_ar' => 'مستشفى طب الأسنان — الدور الجراحي',
                'capacity' => 20,
            ],
            [
                'slug' => 'preclinical-phantom-simulation-labs',
                'dept' => 'ORT',
                'name_en' => 'Pre-Clinical Phantom-Head & Digital CAD/CAM Simulation Labs',
                'name_ar' => 'معامل المحاكاة ما قبل الإكلينيكية والـ CAD/CAM الرقمي',
                'equipment_en' => 'Ergonomic phantom-head simulation benches, intraoral digital scanning units, and restorative/prosthodontic training workstations.',
                'equipment_ar' => 'وحدات محاكاة متطورة، أجهزة المسح الرقمي داخل الفم، ومحطات التدريب التحفظي والتركيبات.',
                'location_en' => 'Faculty of Dentistry — Pre-Clinical Wing',
                'location_ar' => 'كلية طب الأسنان — جناح المعامل ما قبل الإكلينيكية',
                'capacity' => 60,
            ],
        ];
        foreach ($facilities as $idx => $lab) {
            Facility::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $lab['slug']],
                [
                    'department_id' => $departmentsByCode[$lab['dept']]->id ?? null,
                    'name_en' => $lab['name_en'],
                    'name_ar' => $lab['name_ar'],
                    'slug_ar' => $lab['slug'].'-ar',
                    'equipment_en' => $lab['equipment_en'],
                    'equipment_ar' => $lab['equipment_ar'],
                    'location_en' => $lab['location_en'],
                    'location_ar' => $lab['location_ar'],
                    'capacity' => $lab['capacity'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Official Accreditations (Verified from msa.edu.eg)
        Accreditation::query()->where('faculty_id', $faculty->id)->where('certificate_number', 'MSA-DENT')->delete();
        $accreditations = [
            [
                'cert' => 'NAQAAE-2ND-CYCLE',
                'title_en' => 'Institutional & Programmatic Accreditation (2nd Cycle)',
                'title_ar' => 'الاعتماد المؤسسي والبرنامجي (التجديد الثاني)',
                'body_en' => 'National Authority for Quality Assurance and Accreditation of Education (NAQAAE)',
                'body_ar' => 'الهيئة القومية لضمان جودة التعليم والاعتماد (NAQAAE)',
                'summary_en' => 'Achieved both institutional and programmatic accreditation for the BDS degree, successfully renewed for a second cycle.',
                'summary_ar' => 'حصلت الكلية على الاعتماد المؤسسي والبرنامجي لبرنامج بكالوريوس طب وجراحة الفم والأسنان مع تجديد الاعتماد للمرة الثانية.',
            ],
            [
                'cert' => 'ADEE-EUROPE',
                'title_en' => 'ADEE Validated Dental Training Center',
                'title_ar' => 'مركز تدريب معتمد من الجمعية الأوروبية لتعليم طب الأسنان',
                'body_en' => 'Association for Dental Education in Europe (ADEE)',
                'body_ar' => 'الجمعية الأوروبية لتعليم طب الأسنان (ADEE)',
                'summary_en' => 'Acknowledged and endorsed by ADEE as a validated training center for postgraduate and continuing dental education.',
                'summary_ar' => 'اعتراف أوروبي بالكلية كمركز تدريب معتمد للتعليم المستمر والدراسات العليا في تخصصات طب الأسنان.',
            ],
            [
                'cert' => 'ESCU-BDS',
                'title_en' => 'Supreme Council of Universities Accredited BDS',
                'title_ar' => 'معادلة واعتماد المجلس الأعلى للجامعات المصرية',
                'body_en' => 'Egyptian Supreme Council of Universities & Dental Syndicate',
                'body_ar' => 'المجلس الأعلى للجامعات ونقابة أطباء الأسنان المصرية',
                'summary_en' => 'Full national equivalency for the Bachelor of Oral and Dental Medicine and Surgery degree and clinical internship.',
                'summary_ar' => 'معادلة كاملة لدرجة بكالوريوس طب وجراحة الفم والأسنان وقيد نقابي فوري بعد إتمام سنة الامتياز.',
            ],
        ];
        foreach ($accreditations as $idx => $acc) {
            Accreditation::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'certificate_number' => $acc['cert']],
                [
                    'title_en' => $acc['title_en'],
                    'title_ar' => $acc['title_ar'],
                    'body_en' => $acc['body_en'],
                    'body_ar' => $acc['body_ar'],
                    'summary_en' => $acc['summary_en'],
                    'summary_ar' => $acc['summary_ar'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Digital Magazine Newsroom (3 Rich Stories)
        $cat = NewsCategory::query()->firstOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'clinical-excellence'],
            ['name_en' => 'Clinical & Accreditation', 'name_ar' => 'التميز الإكلينيكي والاعتماد', 'slug_ar' => 'clinical-excellence-ar']
        );

        News::query()->where('faculty_id', $faculty->id)->where('slug_en', 'dentistry-academic-excellence')->delete();
        $articles = [
            [
                'slug' => 'dentistry-naqaae-second-cycle-renewal',
                'title_en' => 'MSA Faculty of Dentistry Renews Institutional & Programmatic NAQAAE Accreditation',
                'title_ar' => 'كلية طب الأسنان بجامعة MSA تجدّد الاعتماد المؤسسي والبرنامجي من NAQAAE للمرة الثانية',
                'excerpt_en' => 'The renewal confirms sustained clinical governance, hospital standards across 14 specialized clinics, and outcome-based dental education.',
                'excerpt_ar' => 'يؤكد التجديد الثاني استدامة معايير الجودة التعليمية والإكلينيكية عبر 14 عيادة تخصصية ومستشفى الأسنان الجامعي.',
                'body_en' => '<p>The Faculty of Dentistry at MSA University proudly renewed its institutional and programmatic NAQAAE accreditation for a second cycle, reflecting continuous excellence across its 420+ unit teaching hospital, CBCT radiology suite, and ADEE-endorsed clinical training programs.</p>',
                'body_ar' => '<p>نجحت كلية طب الأسنان بجامعة MSA في تجديد الاعتماد المؤسسي والبرنامجي من الهيئة القومية لضمان جودة التعليم والاعتماد للمرة الثانية، تأكيدًا على ريادة مستشفى الأسنان الجامعي وبرامج التدريب الإكلينيكي.</p>',
                'featured' => true,
                'days' => 3,
            ],
            [
                'slug' => 'dentistry-oral-hospital-community-care',
                'title_en' => 'MSA Oral Hospital Serves ~60,000 Patients Annually Across 14 Specialized Clinics',
                'title_ar' => 'مستشفى طب الأسنان الجامعي بـ MSA يقدم الرعاية لنحو 60 ألف مريض سنويًا عبر 14 عيادة',
                'excerpt_en' => 'Electronic clinical records, emergency care, pediatric dentistry, and implantology clinics combine community impact with hands-on clinical training.',
                'excerpt_ar' => 'تجمع العيادات الـ 14 بين خدمة المجتمع والتدريب الإكلينيكي الفعلي للطلاب باستخدام نظام السجلات الإلكترونية.',
                'body_en' => '<p>Through over 420 dental stations and dedicated operating theaters, MSA’s dental hospital provides high-standard clinical treatment to tens of thousands of patients each year under senior specialist supervision.</p>',
                'body_ar' => '<p>من خلال أكثر من 420 وحدة علاجية وغرف عمليات مجهزة، يقدم مستشفى الأسنان الجامعي خدمات علاجية مجتمعية متكاملة تحت إشراف نخبة من الأساتذة.</p>',
                'featured' => false,
                'days' => 9,
            ],
            [
                'slug' => 'dentistry-adee-postgraduate-digital-workshop',
                'title_en' => 'ADEE-Endorsed Digital CBCT & Implantology Clinical Workshop Held on Campus',
                'title_ar' => 'ورشة عمل إكلينيكية معتمدة من ADEE حول التصوير ثلاثي الأبعاد CBCT وزراعة الأسنان',
                'excerpt_en' => 'Postgraduate clinicians and senior interns practiced 3D surgical guide planning using MSA’s advanced Cone Beam CT imaging unit.',
                'excerpt_ar' => 'تدرّب أطباء الامتياز والدراسات العليا على التخطيط الجراحي ثلاثي الأبعاد باستخدام وحدة الـ CBCT المتطورة.',
                'body_en' => '<p>As an ADEE-validated training center, the Faculty of Dentistry continues to expand hands-on continuing education workshops integrating 3D CBCT diagnostics with modern restorative and implant protocols.</p>',
                'body_ar' => '<p>بصفتها مركز تدريب معتمدًا من الجمعية الأوروبية لتعليم طب الأسنان ADEE، تواصل الكلية تنظيم ورش عمل تطبيقية في التصوير ثلاثي الأبعاد وزراعة الأسنان.</p>',
                'featured' => false,
                'days' => 16,
            ],
        ];
        foreach ($articles as $a) {
            News::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $a['slug']],
                [
                    'category_id' => $cat->id,
                    'title_en' => $a['title_en'],
                    'title_ar' => $a['title_ar'],
                    'slug_ar' => $a['slug'].'-ar',
                    'excerpt_en' => $a['excerpt_en'],
                    'excerpt_ar' => $a['excerpt_ar'],
                    'content_en' => $a['body_en'],
                    'content_ar' => $a['body_ar'],
                    'status' => 'published',
                    'is_featured' => $a['featured'],
                    'author_id' => $authorId,
                    'published_at' => now()->subDays($a['days']),
                ]
            );
        }

        // Events
        Event::query()->updateOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'msa-international-dental-clinical-forum'],
            [
                'title_en' => 'MSA Digital Dentistry & Clinical Implantology Forum',
                'title_ar' => 'ملتقى طب الأسنان الرقمي وزراعة الأسنان الإكلينيكية بجامعة MSA',
                'slug_ar' => 'msa-international-dental-clinical-forum-ar',
                'summary_en' => 'Live clinical case presentations, CBCT digital workflows, and guided tours of MSA’s 14 specialized clinics.',
                'summary_ar' => 'عروض حالات إكلينيكية حية، وتطبيقات الـ CBCT الرقمية، وجولات داخل عيادات مستشفى الأسنان.',
                'starts_at' => now()->addDays(18)->setTime(9, 30),
                'ends_at' => now()->addDays(18)->setTime(16, 30),
                'location_en' => 'MSA Dental Hospital & Conference Center',
                'location_ar' => 'مستشفى طب الأسنان وقاعة المؤتمرات — جامعة MSA',
                'organizer_en' => 'Faculty of Dentistry — MSA University',
                'organizer_ar' => 'كلية طب الأسنان — جامعة MSA',
                'status' => 'published',
                'author_id' => $authorId,
                'published_at' => now(),
            ]
        );

        // Applied Dental Research
        Research::query()->updateOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'cbct-guided-implantology-clinical-outcomes'],
            [
                'department_id' => $departmentsByCode['OMS']->id ?? null,
                'title_en' => 'Precision Outcomes of 3D CBCT-Guided Dental Implant Placement in University Hospital Care',
                'title_ar' => 'دقة نتائج زراعة الأسنان الموجهة بالتصوير المقطعي ثلاثي الأبعاد CBCT في المستشفيات الجامعية',
                'slug_ar' => 'cbct-guided-implantology-clinical-outcomes-ar',
                'authors_en' => 'MSA Oral Surgery & Radiology Clinical Research Team',
                'authors_ar' => 'فريق أبحاث جراحة الفم والأشعة التشخيصية — كلية طب الأسنان',
                'journal_en' => 'Clinical Oral & Maxillofacial Research Journal',
                'journal_ar' => 'مجلة أبحاث جراحة الفم والوجه والفكين الإكلينيكية',
                'publication_year' => 2025,
                'status' => 'published',
            ]
        );

        // FAQs
        $faqs = [
            ['q_en' => 'What clinical hospital facilities are available to Dentistry students at MSA?', 'q_ar' => 'ما هي الإمكانات الإكلينيكية المتاحة لطلاب طب الأسنان في جامعة MSA؟', 'a_en' => '<p>MSA operates a dedicated Oral & Dental Hospital with over 420 dental stations across 14 specialized clinics (including Oral Surgery, Dental Implants, Orthodontics, Pediatrics, and Emergency), general anesthesia operating rooms, and a digital Panoramic & CBCT radiology unit serving ~60,000 patients annually.</p>', 'a_ar' => '<p>تضم الكلية مستشفى طب أسنان جامعيًا يحتوي على أكثر من 420 وحدة علاجية موزعة على 14 عيادة متخصصة، وغرف عمليات للتخدير الكلي، ووحدة أشعة بانوراما وCBCT ثلاثية الأبعاد تخدم نحو 60 ألف مريض سنويًا.</p>'],
            ['q_en' => 'Is the Faculty of Dentistry accredited nationally and recognized internationally?', 'q_ar' => 'هل كلية طب الأسنان معتمدة محليًا ومعترف بها دوليًا؟', 'a_en' => '<p>Yes. The faculty holds both institutional and programmatic accreditation from NAQAAE (renewed for a second cycle), full Egyptian Supreme Council of Universities recognition, and endorsement by the Association for Dental Education in Europe (ADEE) as a validated training center.</p>', 'a_ar' => '<p>نعم، الكلية حاصلة على الاعتماد المؤسسي والبرنامجي من الهيئة القومية لضمان الجودة NAQAAE (للمرة الثانية)، ومعتمدة من المجلس الأعلى للجامعات، ومعتمدة كمركز تدريب من الجمعية الأوروبية لتعليم طب الأسنان ADEE.</p>'],
        ];
        foreach ($faqs as $idx => $fq) {
            Faq::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'question_en' => $fq['q_en']],
                [
                    'category_en' => 'Clinical & Accreditation',
                    'category_ar' => 'التدريب والاعتماد',
                    'question_ar' => $fq['q_ar'],
                    'answer_en' => $fq['a_en'],
                    'answer_ar' => $fq['a_ar'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Primary Navigation Menu
        $menu = Menu::query()->firstOrCreate(
            ['faculty_id' => $faculty->id, 'location' => 'primary_desktop'],
            ['slug' => 'primary-desktop', 'name_en' => 'Dentistry Primary Navigation', 'name_ar' => 'القائمة الرئيسية لطب الأسنان', 'is_active' => true]
        );
        $menu->items()->delete();
        foreach ([
            ['About', 'عن الكلية', '/about'],
            ['Programs', 'البرامج', '/programs'],
            ['Hospital & Clinics', 'المستشفى والعيادات', '/facilities'],
            ['Newsroom', 'الأخبار', '/news'],
            ['Events', 'الفعاليات', '/events'],
        ] as $idx => [$en, $ar, $url]) {
            MenuItem::query()->create([
                'menu_id' => $menu->id,
                'faculty_id' => $faculty->id,
                'label_en' => $en,
                'label_ar' => $ar,
                'type' => 'custom',
                'url_en' => $url,
                'url_ar' => $url,
                'sort_order' => $idx + 1,
                'is_active' => true,
            ]);
        }
    }
}
