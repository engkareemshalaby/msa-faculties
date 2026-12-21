<?php

namespace Database\Seeders;

use App\Models\AcademicProgram;
use App\Models\Accreditation;
use App\Models\AnalyticsSetting;
use App\Models\Department;
use App\Models\Domain;
use App\Models\Event;
use App\Models\Facility;
use App\Models\Faculty;
use App\Models\Faq;
use App\Models\News;
use App\Models\SeoSetting;
use App\Models\User;
use Illuminate\Database\Seeder;

class MsaFacultiesIdentitySeeder extends Seeder
{
    public function run(): void
    {
        $authorId = User::query()->where('is_super_admin', true)->value('id');

        $catalog = [
            [
                'code' => 'DENT',
                'slug' => 'dentistry',
                'color' => '#095683',
                'logo' => 'images/branding/faculties/dentistry.png',
                'name_en' => 'Faculty of Dentistry',
                'name_ar' => 'كلية طب الأسنان',
                'short_name_en' => 'Dentistry',
                'short_name_ar' => 'طب الأسنان',
                'desc_en' => 'Advanced clinical dental surgery education supported by digital dentistry clinics, simulation labs, and international medical quality standards.',
                'desc_ar' => 'تعليم إكلينيكي متقدم في طب وجراحة الفم والأسنان مدعوم بعيادات رقمية ومعامل محاكاة وفق المعايير الطبية الدولية.',
                'partner_en' => 'Accredited Dental Surgery Program — MSA University',
                'partner_ar' => 'برنامج طب وجراحة الفم والأسنان المعتمد — جامعة MSA',
                'duration' => 5,
                'template' => 'stem_innovation',
                'svg_theme' => 'biomedical',
                'programs' => [
                    ['code' => 'BDS', 'en' => 'Bachelor of Dental Surgery (BDS)', 'ar' => 'بكالوريوس طب وجراحة الفم والأسنان'],
                    ['code' => 'MSC-D', 'en' => 'M.Sc. in Dental Sciences', 'ar' => 'ماجستير علوم طب الأسنان'],
                ],
                'lab' => ['en' => 'Digital CAD/CAM Dental Simulation Clinic', 'ar' => 'عيادة المحاكاة الرقمية لطب الأسنان CAD/CAM', 'loc_en' => 'Dental Hospital Complex, Floor 2', 'loc_ar' => 'مجمع عيادات الأسنان، الدور الثاني'],
            ],
            [
                'code' => 'PT',
                'slug' => 'physical-therapy',
                'color' => '#718637',
                'logo' => 'images/branding/faculties/physical-therapy.png',
                'name_en' => 'Faculty of Physical Therapy',
                'name_ar' => 'كلية العلاج الطبيعي',
                'short_name_en' => 'Physical Therapy',
                'short_name_ar' => 'العلاج الطبيعي',
                'desc_en' => 'Evidence-based rehabilitation, biomechanics, kinesiology, and intensive hospital clinical training preparing skilled physical therapists.',
                'desc_ar' => 'تأهيل علاجي قائم على الأدلة وعلم الحركة والميكانيكا الحيوية مع تدريب إكلينيكي مكثف بالمستشفيات.',
                'partner_en' => 'Clinical Rehabilitation & Health Sciences — MSA University',
                'partner_ar' => 'التأهيل الإكلينيكي والعلوم الصحية — جامعة MSA',
                'duration' => 5,
                'template' => 'stem_innovation',
                'svg_theme' => 'biomedical',
                'programs' => [
                    ['code' => 'BPT', 'en' => 'Bachelor of Physical Therapy', 'ar' => 'بكالوريوس العلاج الطبيعي'],
                    ['code' => 'REHAB', 'en' => 'Orthopedic & Neuro Rehabilitation Track', 'ar' => 'مسار تأهيل العظام والأعصاب'],
                ],
                'lab' => ['en' => 'Biomechanics & Hydrotherapy Rehabilitation Center', 'ar' => 'مركز الميكانيكا الحيوية والعلاج المائي', 'loc_en' => 'Health Sciences Building, Floor 1', 'loc_ar' => 'مبنى العلوم الصحية، الدور الأول'],
            ],
            [
                'code' => 'PHARM',
                'slug' => 'pharmacy',
                'color' => '#0F8F46',
                'logo' => 'images/branding/faculties/pharmacy.png',
                'name_en' => 'Faculty of Pharmacy',
                'name_ar' => 'كلية الصيدلة',
                'short_name_en' => 'Pharmacy',
                'short_name_ar' => 'الصيدلة',
                'desc_en' => 'Clinical pharmacy (PharmD) and pharmaceutical sciences integrated with drug discovery, pharmacology, and biomedical research laboratories.',
                'desc_ar' => 'برامج الصيدلة الإكلينيكية PharmD والعلوم الصيدلانية المتكاملة مع معامل اكتشاف الدواء والبحث الطبي.',
                'partner_en' => 'Validated by the University of Greenwich, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة',
                'duration' => 5,
                'template' => 'stem_innovation',
                'svg_theme' => 'biomedical',
                'programs' => [
                    ['code' => 'PHARMD', 'en' => 'Bachelor of Pharmacy (PharmD)', 'ar' => 'بكالوريوس الصيدلة (PharmD)'],
                    ['code' => 'CLIN', 'en' => 'PharmD — Clinical Pharmacy', 'ar' => 'بكالوريوس الصيدلة الإكلينيكية'],
                ],
                'lab' => ['en' => 'Pharmaceutical Formulation & Drug Analysis Lab', 'ar' => 'معمل الصياغة الدوائية وتحليل الأدوية', 'loc_en' => 'Pharmacy Building, Floor 2', 'loc_ar' => 'مبنى الصيدلة، الدور الثاني'],
            ],
            [
                'code' => 'BIOT',
                'slug' => 'biotechnology',
                'color' => '#45499F',
                'logo' => 'images/branding/faculties/biotechnology.png',
                'name_en' => 'Faculty of Biotechnology',
                'name_ar' => 'كلية التكنولوجيا الحيوية',
                'short_name_en' => 'Biotechnology',
                'short_name_ar' => 'التكنولوجيا الحيوية',
                'desc_en' => 'Pioneering genetic engineering, molecular biology, bioinformatics, medical, agricultural, and industrial biotechnology research.',
                'desc_ar' => 'الريادة في الهندسة الوراثية والبيولوجيا الجزيئية والمعلوماتية الحيوية والتطبيقات الطبية والصناعية.',
                'partner_en' => 'Validated by the University of Greenwich, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة',
                'duration' => 4,
                'template' => 'stem_innovation',
                'svg_theme' => 'biomedical',
                'programs' => [
                    ['code' => 'GEN', 'en' => 'B.Sc. in Molecular & Medical Biotechnology', 'ar' => 'بكالوريوس التكنولوجيا الحيوية الجزيئية والطبية'],
                    ['code' => 'BINF', 'en' => 'Bioinformatics & Genomics Track', 'ar' => 'مسار المعلوماتية الحيوية والجينوم'],
                ],
                'lab' => ['en' => 'Genomics, PCR & Cell Culture Research Lab', 'ar' => 'معمل الجينوم وتقنيات PCR وزراعة الأنسجة', 'loc_en' => 'Biotechnology Center, Floor 3', 'loc_ar' => 'مركز التكنولوجيا الحيوية، الدور الثالث'],
            ],
            [
                'code' => 'NFT',
                'slug' => 'nutrition',
                'color' => '#BC9D85',
                'logo' => 'images/branding/faculties/nutrition.png',
                'name_en' => 'Faculty of Nutrition and Food Technology',
                'name_ar' => 'كلية التغذية وتكنولوجيا الغذاء',
                'short_name_en' => 'Nutrition & Food Tech',
                'short_name_ar' => 'التغذية وتكنولوجيا الغذاء',
                'desc_en' => 'Bridging clinical nutrition, nutrigenomics, food safety engineering, and sustainable food technology innovation.',
                'desc_ar' => 'تجمع بين التغذية العلاجية وعلم الجينوم الغذائي وسلامة الغذاء وتكنولوجيا التصنيع الغذائي المستدام.',
                'partner_en' => 'Nutrition Science & Food Innovation — MSA University',
                'partner_ar' => 'علوم التغذية وابتكار الغذاء — جامعة MSA',
                'duration' => 4,
                'template' => 'stem_innovation',
                'svg_theme' => 'biomedical',
                'programs' => [
                    ['code' => 'CNUT', 'en' => 'B.Sc. in Clinical Nutrition & Dietetics', 'ar' => 'بكالوريوس التغذية العلاجية والحميات'],
                    ['code' => 'FTECH', 'en' => 'B.Sc. in Food Safety & Technology', 'ar' => 'بكالوريوس سلامة وتكنولوجيا الغذاء'],
                ],
                'lab' => ['en' => 'Food Chemistry & Nutrigenomics Assessment Lab', 'ar' => 'معمل كيمياء الغذاء والتقييم الغذائي', 'loc_en' => 'Food Sciences Wing, Floor 1', 'loc_ar' => 'جناح علوم الغذاء، الدور الأول'],
            ],
            [
                'code' => 'ENG',
                'slug' => 'engineering',
                'color' => '#DCA127',
                'logo' => 'images/branding/faculties/engineering.png',
                'name_en' => 'Faculty of Engineering',
                'name_ar' => 'كلية الهندسة',
                'short_name_en' => 'Engineering',
                'short_name_ar' => 'الهندسة',
                'desc_en' => 'Shaping tomorrow’s infrastructure, intelligent machines, and sustainable cities through six 5-year B.Sc. programs dual-validated with the University of Greenwich, UK.',
                'desc_ar' => 'نصنع مهندسي المستقبل في البنية التحتية والأنظمة الذكية والعمارة المستدامة عبر ستة برامج بكالوريوس لمدة 5 سنوات بشهادة مزدوجة من جامعة جرينتش البريطانية.',
                'partner_en' => 'Validated by the University of Greenwich, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة',
                'duration' => 5,
                'template' => 'engineering_architectural',
                'svg_theme' => 'engineering',
                'programs' => [],
                'lab' => null,
            ],
            [
                'code' => 'CS',
                'slug' => 'cs',
                'color' => '#6FCCDD',
                'logo' => 'images/branding/faculties/cs.png',
                'name_en' => 'Faculty of Computer Science',
                'name_ar' => 'كلية علوم الحاسب',
                'short_name_en' => 'Computer Science',
                'short_name_ar' => 'علوم الحاسب',
                'desc_en' => 'Dual-degree British & Egyptian computing programs in Artificial Intelligence, Software Engineering, Data Science, and Cybersecurity.',
                'desc_ar' => 'برامج علوم حاسب بشهادة مصرية وبريطانية مزدوجة في الذكاء الاصطناعي وهندسة البرمجيات وعلوم البيانات والأمن السيبراني.',
                'partner_en' => 'Validated by the University of Greenwich, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة',
                'duration' => 4,
                'template' => 'stem_innovation',
                'svg_theme' => 'computing',
                'programs' => [
                    ['code' => 'AI', 'en' => 'B.Sc. (Hons) in Artificial Intelligence & Data Science', 'ar' => 'بكالوريوس الذكاء الاصطناعي وعلوم البيانات'],
                    ['code' => 'SE', 'en' => 'B.Sc. (Hons) in Software Engineering', 'ar' => 'بكالوريوس هندسة البرمجيات'],
                    ['code' => 'CYB', 'en' => 'B.Sc. (Hons) in Computer Science & Cybersecurity', 'ar' => 'بكالوريوس علوم الحاسب والأمن السيبراني'],
                ],
                'lab' => ['en' => 'AI High-Performance Computing & Cyber Range Lab', 'ar' => 'معمل الحوسبة فائقة الأداء والأمن السيبراني', 'loc_en' => 'CS Building, Floor 2', 'loc_ar' => 'مبنى علوم الحاسب، الدور الثاني'],
            ],
            [
                'code' => 'ART',
                'slug' => 'arts-design',
                'color' => '#AB4C9D',
                'logo' => 'images/branding/faculties/arts-design.png',
                'name_en' => 'Faculty of Arts and Design',
                'name_ar' => 'كلية الفنون والتصميم',
                'short_name_en' => 'Arts & Design',
                'short_name_ar' => 'الفنون والتصميم',
                'desc_en' => 'Creative studio education in Interior Design, Graphic Design, Fashion Design, and Cinema & Media Arts with UK dual validation.',
                'desc_ar' => 'تعليم إبداعي تطبيقي في التصميم الداخلي والجرافيك وتصميم الأزياء وفنون السينما والوسائط بشهادة مزدوجة بريطانية.',
                'partner_en' => 'Validated by the University of Bedfordshire, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة بيدفوردشير — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'svg_theme' => 'creative',
                'programs' => [
                    ['code' => 'INT', 'en' => 'B.A. (Hons) in Interior Design', 'ar' => 'بكالوريوس التصميم الداخلي'],
                    ['code' => 'GRD', 'en' => 'B.A. (Hons) in Graphic & Media Arts', 'ar' => 'بكالوريوس التصميم الجرافيكي والوسائط'],
                    ['code' => 'FSH', 'en' => 'B.A. (Hons) in Fashion Design', 'ar' => 'بكالوريوس تصميم الأزياء'],
                ],
                'lab' => ['en' => 'Creative Prototyping, Print & Digital Design Atelier', 'ar' => 'أتيليه التصميم الرقمي والطباعة والنماذج الإبداعية', 'loc_en' => 'Arts & Design Studio Wing', 'loc_ar' => 'جناح استوديوهات الفنون والتصميم'],
            ],
            [
                'code' => 'MGT',
                'slug' => 'management',
                'color' => '#08799B',
                'logo' => 'images/branding/faculties/management.png',
                'name_en' => 'Faculty of Management Sciences',
                'name_ar' => 'كلية العلوم الإدارية',
                'short_name_en' => 'Management Sciences',
                'short_name_ar' => 'العلوم الإدارية',
                'desc_en' => 'Developing ethical business leaders across Finance, Accounting, Marketing, Economics, HR, and Management Information Systems.',
                'desc_ar' => 'إعداد قادة الأعمال في التمويل والمحاسبة والتسويق والاقتصاد والموارد البشرية ونظم المعلومات الإدارية.',
                'partner_en' => 'Validated by the University of Greenwich, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'svg_theme' => 'executive',
                'programs' => [
                    ['code' => 'FIN', 'en' => 'B.A. (Hons) in Finance & Investment', 'ar' => 'بكالوريوس التمويل والاستثمار'],
                    ['code' => 'ACC', 'en' => 'B.A. (Hons) in Accounting', 'ar' => 'بكالوريوس المحاسبة'],
                    ['code' => 'MIS', 'en' => 'B.A. (Hons) in Management Information Systems', 'ar' => 'بكالوريوس نظم المعلومات الإدارية'],
                    ['code' => 'MKT', 'en' => 'B.A. (Hons) in Marketing & International Business', 'ar' => 'بكالوريوس التسويق والأعمال الدولية'],
                ],
                'lab' => ['en' => 'Financial Trading & Business Analytics Simulation Room', 'ar' => 'قاعة محاكاة البورصة وتحليلات الأعمال', 'loc_en' => 'Management Building, Floor 2', 'loc_ar' => 'مبنى العلوم الإدارية، الدور الثاني'],
            ],
            [
                'code' => 'MC',
                'slug' => 'mass-communication',
                'color' => '#F15A25',
                'logo' => 'images/branding/faculties/mass-communication.png',
                'name_en' => 'Faculty of Mass Communication',
                'name_ar' => 'كلية الإعلام',
                'short_name_en' => 'Mass Communication',
                'short_name_ar' => 'الإعلام',
                'desc_en' => 'Hands-on broadcast television, digital journalism, public relations, and advertising production backed by full on-campus TV and radio studios.',
                'desc_ar' => 'تدريب عملي متكامل في الإذاعة والتلفزيون والصحافة الرقمية والعلاقات العامة والإعلان داخل استوديوهات بث مجهزة.',
                'partner_en' => 'Validated by the University of Bedfordshire, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة بيدفوردشير — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'svg_theme' => 'creative',
                'programs' => [
                    ['code' => 'BRDC', 'en' => 'B.A. (Hons) in Broadcasting (TV & Radio)', 'ar' => 'بكالوريوس الإذاعة والتلفزيون'],
                    ['code' => 'PRAD', 'en' => 'B.A. (Hons) in Public Relations & Advertising', 'ar' => 'بكالوريوس العلاقات العامة والإعلان'],
                    ['code' => 'JOUR', 'en' => 'B.A. (Hons) in Digital Journalism', 'ar' => 'بكالوريوس الصحافة الرقمية'],
                ],
                'lab' => ['en' => 'HD Television Broadcast & Sound Mixing Studio', 'ar' => 'استوديو البث التلفزيوني HD وهندسة الصوت', 'loc_en' => 'Media Production Complex', 'loc_ar' => 'مجمع الإنتاج الإعلامي'],
            ],
            [
                'code' => 'LANG',
                'slug' => 'languages',
                'color' => '#AB1F24',
                'logo' => 'images/branding/faculties/languages.png',
                'name_en' => 'Faculty of Languages',
                'name_ar' => 'كلية اللغات',
                'short_name_en' => 'Languages',
                'short_name_ar' => 'اللغات',
                'desc_en' => 'Mastering simultaneous interpretation, applied linguistics, literary studies, and cross-cultural communication with UK dual validation.',
                'desc_ar' => 'إتقان الترجمة الفورية واللغويات التطبيقية والدراسات الأدبية والتواصل الثقافي الدولي بشهادة بريطانية مزدوجة.',
                'partner_en' => 'Validated by the University of Bedfordshire, UK',
                'partner_ar' => 'بشهادة مزدوجة معتمدة من جامعة بيدفوردشير — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'svg_theme' => 'executive',
                'programs' => [
                    ['code' => 'ENG-L', 'en' => 'B.A. (Hons) in English Language & Translation', 'ar' => 'بكالوريوس اللغة الإنجليزية والترجمة'],
                    ['code' => 'LING', 'en' => 'Applied Linguistics & Interpretation Track', 'ar' => 'مسار اللغويات التطبيقية والترجمة الفورية'],
                ],
                'lab' => ['en' => 'Simultaneous Conference Interpretation Lab', 'ar' => 'معمل الترجمة الفورية والمؤتمرات الدولية', 'loc_en' => 'Languages Building, Floor 1', 'loc_ar' => 'مبنى اللغات، الدور الأول'],
            ],
        ];

        foreach ($catalog as $item) {
            $faculty = Faculty::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'code' => $item['code'],
                    'name_en' => $item['name_en'],
                    'name_ar' => $item['name_ar'],
                    'short_name_en' => $item['short_name_en'],
                    'short_name_ar' => $item['short_name_ar'],
                    'description_en' => $item['desc_en'],
                    'description_ar' => $item['desc_ar'],
                    'logo_path' => $item['logo'],
                    'favicon_path' => $item['logo'],
                    'primary_color' => '#062B4B',
                    'secondary_color' => $item['color'],
                    'email' => $item['slug'].'@msa.edu.eg',
                    'phone' => '+20 2 3837 1517',
                    'address_en' => '26 July Mehwar Road, 6th of October City, Giza, Egypt',
                    'address_ar' => 'محور 26 يوليو، مدينة 6 أكتوبر، الجيزة، مصر',
                    'homepage_layout' => [
                        'template' => $item['template'],
                        'svg_theme' => $item['svg_theme'],
                        'uk_partner_en' => $item['partner_en'],
                        'uk_partner_ar' => $item['partner_ar'],
                        'stats' => [
                            ['value' => (string) max(count($item['programs']), 6), 'label_en' => 'Specialized Tracks', 'label_ar' => 'مسارات وتخصصات'],
                            ['value' => $item['duration'].' Yrs', 'label_en' => 'Degree Duration', 'label_ar' => 'سنوات الدراسة'],
                            ['value' => '2', 'label_en' => 'Dual Degrees (EG + UK)', 'label_ar' => 'شهادتان (مصرية + بريطانية)'],
                            ['value' => '1996', 'label_en' => 'MSA Heritage', 'label_ar' => 'عراقة منذ'],
                        ],
                    ],
                    'is_active' => true,
                ]
            );

            Domain::query()->updateOrCreate(
                ['domain' => $item['slug'].'.msa-faculties.test'],
                [
                    'faculty_id' => $faculty->id,
                    'is_primary' => true,
                    'is_active' => true,
                    'verified_at' => now(),
                ]
            );

            SeoSetting::query()->updateOrCreate(
                ['faculty_id' => $faculty->id],
                [
                    'default_meta_title_en' => $faculty->name_en.' | MSA University',
                    'default_meta_title_ar' => $faculty->name_ar.' | جامعة MSA',
                    'default_meta_description_en' => $faculty->description_en,
                    'default_meta_description_ar' => $faculty->description_ar,
                    'robots_txt' => "User-agent: *\nDisallow: /admin\nAllow: /\n",
                    'sitemap_enabled' => true,
                    'hreflang_enabled' => true,
                ]
            );

            foreach (array_keys(config('cms.analytics_providers', [])) as $provider) {
                AnalyticsSetting::query()->firstOrCreate(
                    ['faculty_id' => $faculty->id, 'provider' => $provider],
                    ['is_enabled' => false, 'consent_required' => true, 'public_config' => []]
                );
            }

            if ($item['slug'] === 'engineering') {
                continue;
            }

            // Seed authentic programs for the remaining 10 faculties
            foreach ($item['programs'] as $idx => $prog) {
                $slug = strtolower($item['slug'].'-'.$prog['code']);
                $dept = Department::query()->updateOrCreate(
                    ['faculty_id' => $faculty->id, 'slug_en' => $slug],
                    [
                        'code' => $prog['code'],
                        'name_en' => $prog['en'],
                        'name_ar' => $prog['ar'],
                        'slug_ar' => $slug.'-ar',
                        'status' => 'published',
                        'sort_order' => $idx + 1,
                    ]
                );

                AcademicProgram::query()->updateOrCreate(
                    ['faculty_id' => $faculty->id, 'slug_en' => 'prog-'.$slug],
                    [
                        'department_id' => $dept->id,
                        'code' => $prog['code'],
                        'degree_type' => str_starts_with($prog['code'], 'MSC') ? 'master' : 'bachelor',
                        'name_en' => $prog['en'],
                        'name_ar' => $prog['ar'],
                        'slug_ar' => 'prog-'.$slug.'-ar',
                        'summary_en' => $item['desc_en'],
                        'summary_ar' => $item['desc_ar'],
                        'duration_years' => $item['duration'],
                        'credit_hours' => $item['duration'] * 34,
                        'status' => 'published',
                        'sort_order' => $idx + 1,
                    ]
                );
            }

            if ($item['lab']) {
                Facility::query()->updateOrCreate(
                    ['faculty_id' => $faculty->id, 'slug_en' => $item['slug'].'-flagship-lab'],
                    [
                        'name_en' => $item['lab']['en'],
                        'name_ar' => $item['lab']['ar'],
                        'slug_ar' => $item['slug'].'-flagship-lab-ar',
                        'location_en' => $item['lab']['loc_en'],
                        'location_ar' => $item['lab']['loc_ar'],
                        'capacity' => 40,
                        'status' => 'published',
                        'sort_order' => 1,
                    ]
                );
            }

            Accreditation::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'certificate_number' => 'MSA-'.$item['code'].'-2026'],
                [
                    'title_en' => $item['partner_en'],
                    'title_ar' => $item['partner_ar'],
                    'body_en' => 'Supreme Council of Universities & UK Academic Partner',
                    'body_ar' => 'المجلس الأعلى للجامعات والشريك الأكاديمي البريطاني',
                    'summary_en' => $item['desc_en'],
                    'summary_ar' => $item['desc_ar'],
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );

            News::query()->firstOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $item['slug'].'-academic-excellence'],
                [
                    'title_en' => $faculty->name_en.' Showcases Student Innovations & Capstone Projects',
                    'title_ar' => $faculty->name_ar.' تستعرض ابتكارات الطلاب ومشاريع التخرج المتميزة',
                    'slug_ar' => $item['slug'].'-academic-excellence-ar',
                    'excerpt_en' => $item['desc_en'],
                    'excerpt_ar' => $item['desc_ar'],
                    'content_en' => '<p>'.$item['desc_en'].'</p>',
                    'content_ar' => '<p>'.$item['desc_ar'].'</p>',
                    'status' => 'published',
                    'is_featured' => true,
                    'author_id' => $authorId,
                    'published_at' => now()->subDays(4),
                ]
            );

            Event::query()->firstOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $item['slug'].'-open-day'],
                [
                    'title_en' => $faculty->short_name_en.' Open Day & Campus Discovery',
                    'title_ar' => 'اليوم المفتوح وجولة المعامل — '.$faculty->short_name_ar,
                    'slug_ar' => $item['slug'].'-open-day-ar',
                    'summary_en' => 'Explore laboratories, meet faculty professors, and discover dual-degree pathways.',
                    'summary_ar' => 'تعرّف على المعامل والأساتذة ومسارات الشهادة المزدوجة.',
                    'starts_at' => now()->addDays(15)->setTime(10, 0),
                    'location_en' => 'MSA University Campus — '.$faculty->short_name_en.' Building',
                    'location_ar' => 'حرم جامعة MSA — مبنى '.$faculty->short_name_ar,
                    'status' => 'published',
                    'author_id' => $authorId,
                    'published_at' => now(),
                ]
            );

            Faq::query()->firstOrCreate(
                ['faculty_id' => $faculty->id, 'question_en' => 'What degrees do graduates of '.$faculty->name_en.' earn?'],
                [
                    'category_en' => 'Admissions',
                    'category_ar' => 'القبول',
                    'question_ar' => 'ما الدرجة العلمية التي يحصل عليها خريجو '.$faculty->name_ar.'؟',
                    'answer_en' => '<p>'.$item['partner_en'].'</p>',
                    'answer_ar' => '<p>'.$item['partner_ar'].'</p>',
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );
        }
    }
}
