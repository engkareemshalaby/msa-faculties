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

class EngineeringShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        $faculty = Faculty::query()->where('slug', 'engineering')->first();
        if (! $faculty) {
            return;
        }

        $authorId = User::query()->where('is_super_admin', true)->value('id');

        $faculty->update([
            'name_en' => 'Faculty of Engineering',
            'name_ar' => 'كلية الهندسة',
            'short_name_en' => 'Engineering',
            'short_name_ar' => 'الهندسة',
            'description_en' => 'Shaping tomorrow’s infrastructure, intelligent machines, and sustainable cities through six 5-year B.Sc. programs dual-validated with the University of Greenwich, UK.',
            'description_ar' => 'نصنع مهندسي المستقبل في البنية التحتية والأنظمة الذكية والعمارة المستدامة عبر ستة برامج بكالوريوس لمدة 5 سنوات بشهادة مزدوجة معتمدة من جامعة جرينتش البريطانية.',
            'logo_path' => 'images/branding/faculties/engineering.png',
            'favicon_path' => 'images/branding/faculties/engineering.png',
            'primary_color' => '#062B4B',
            'secondary_color' => '#DCA127',
            'homepage_layout' => [
                'template' => 'engineering_architectural',
                'hero_layout' => 'editorial_split',
                'scene_3d' => 'engineering_robotics',
                'animation_intensity' => 'refined',
                'visual_pattern' => 'architectural_grid',
                'hero_image' => 'images/faculties/engineering.webp',
                'headline_en' => 'Engineering the Future Through Design & Systems Craft',
                'highlight_en' => 'Future',
                'headline_ar' => 'هندسة المستقبل بدقة التصميم والابتكار التطبيقي',
                'highlight_ar' => 'المستقبل',
                'svg_theme' => 'engineering',
                'uk_partner_en' => 'NAQAAE Accredited · University of Greenwich, UK',
                'uk_partner_ar' => 'معتمدة من NAQAAE · جامعة جرينتش — المملكة المتحدة',
                'stats' => [
                    ['value' => '6', 'label_en' => 'Specialized B.Sc. Majors', 'label_ar' => 'تخصصات هندسية معتمدة'],
                    ['value' => '5', 'label_en' => 'Year Curriculum (Prep + 4)', 'label_ar' => 'سنوات دراسية (إعدادي + 4)'],
                    ['value' => '2', 'label_en' => 'Dual Recognition (EG + UK)', 'label_ar' => 'اعتماد مزدوج (مصري + بريطاني)'],
                    ['value' => '2021', 'label_en' => 'NAQAAE Quality Accredited', 'label_ar' => 'اعتماد الهيئة القومية للجودة'],
                ],
                'journey' => [
                    ['yr' => '01', 'title_en' => 'Common Preparatory Engineering Year', 'title_ar' => 'السنة الإعدادية الهندسية الموحدة', 'desc_en' => 'Unified engineering foundation in mathematics, physics, mechanics, drafting, and computing before choosing a major.', 'desc_ar' => 'تأسيس هندسي مشترك في الرياضيات والفيزياء والميكانيكا والرسم الهندسي والبرمجة قبل اختيار التخصص.'],
                    ['yr' => '02', 'title_en' => 'Six Specialized Engineering Departments', 'title_ar' => 'التخصص في أحد الأقسام الستة', 'desc_en' => 'Enter Architectural, Civil, Computer Systems, Electrical Communication, Industrial, or Mechatronics Systems Engineering.', 'desc_ar' => 'الالتحاق بأحد الأقسام الستة: العمارة، المدني، نظم الحاسب، الاتصالات، النظم الصناعية، أو الميكاترونكس.'],
                    ['yr' => '03', 'title_en' => 'Specialized Laboratories & Design Studios', 'title_ar' => 'المعامل التخصصية واستوديوهات التصميم', 'desc_en' => 'Translate theory into prototypes across curriculum laboratories, simulation software, and design studios.', 'desc_ar' => 'تحويل النظريات إلى نماذج عملية داخل المعامل التخصصية واستوديوهات التصميم وبرامج المحاكاة.'],
                    ['yr' => '04', 'title_en' => 'Field Trips, Projects & Applied Research', 'title_ar' => 'الرحلات العلمية والمشروعات والبحث التطبيقي', 'desc_en' => 'Engage in multidisciplinary engineering projects, site visits, and faculty-guided applied research.', 'desc_ar' => 'المشاركة في المشروعات الهندسية والزيارات الميدانية للمواقع والأبحاث التطبيقية.'],
                    ['yr' => '05', 'title_en' => 'Capstone Graduation Project & Dual Recognition', 'title_ar' => 'مشروع التخرج والاعتماد المصري والبريطاني', 'desc_en' => 'Defend a comprehensive engineering capstone aligned with ESCU, NAQAAE, and University of Greenwich standards.', 'desc_ar' => 'مناقشة مشروع التخرج وفق معايير المجلس الأعلى للجامعات والهيئة القومية للجودة وجامعة جرينتش.'],
                ],
            ],
        ]);

        // Clean generic placeholder department/program on engineering so the 6 real ones shine
        Department::query()->where('faculty_id', $faculty->id)->where('slug_en', 'core-studies')->delete();
        AcademicProgram::query()->where('faculty_id', $faculty->id)->where('slug_en', 'bachelor-honours')->delete();

        $majors = [
            [
                'code' => 'ASE',
                'slug' => 'architectural-systems-engineering',
                'dept_en' => 'Architectural Systems Engineering',
                'dept_ar' => 'هندسة النظم المعمارية',
                'head_en' => 'Prof. Dr. Sherif El-Fiki',
                'head_ar' => 'أ.د. شريف الفقي',
                'summary_en' => 'Sustainable urban design, BIM workflows, smart buildings, and environmental architecture integrating studio craft with engineering rigor.',
                'summary_ar' => 'التصميم العمراني المستدام ونمذجة معلومات المباني BIM والعمارة البيئية الذكية بدمج الإبداع المعماري بالدقة الهندسية.',
                'credits' => 170,
            ],
            [
                'code' => 'CES',
                'slug' => 'civil-engineering-systems',
                'dept_en' => 'Civil Engineering Systems',
                'dept_ar' => 'هندسة النظم المدنية',
                'head_en' => 'Prof. Dr. Tarek El-Gamal',
                'head_ar' => 'أ.د. طارق الجمل',
                'summary_en' => 'Structural analysis, geotechnical engineering, transportation infrastructure, and sustainable construction project management.',
                'summary_ar' => 'التحليل الإنشائي والهندسة الجيوتقنية ومشروعات النقل والبنية التحتية وإدارة مشروعات التشييد المستدام.',
                'credits' => 170,
            ],
            [
                'code' => 'CSE',
                'slug' => 'computer-systems-engineering',
                'dept_en' => 'Computer Systems Engineering',
                'dept_ar' => 'هندسة نظم الحاسب',
                'head_en' => 'Prof. Dr. Khaled Wassif',
                'head_ar' => 'أ.د. خالد واصف',
                'summary_en' => 'Embedded hardware architectures, intelligent cyber-physical systems, edge AI, cloud networking, and dependable systems engineering.',
                'summary_ar' => 'معمارية الحاسبات والأنظمة المدمجة والذكاء الاصطناعي الطرفي وشبكات الحوسبة وهندسة الأنظمة الموثوقة.',
                'credits' => 170,
            ],
            [
                'code' => 'ECE',
                'slug' => 'electrical-communication-electronics-engineering',
                'dept_en' => 'Electrical Communication & Electronics Systems',
                'dept_ar' => 'هندسة نظم الاتصالات والإلكترونيات',
                'head_en' => 'Prof. Dr. Hesham El-Badawy',
                'head_ar' => 'أ.د. هشام البدوي',
                'summary_en' => 'Next-generation 5G/6G wireless networks, RF photonics, VLSI microelectronics, and digital signal processing.',
                'summary_ar' => 'شبكات الاتصالات اللاسلكية المتقدمة وتصميم الدوائر المتكاملة VLSI والإلكترونيات الدقيقة ومعالجة الإشارات الرقمية.',
                'credits' => 170,
            ],
            [
                'code' => 'ISE',
                'slug' => 'industrial-systems-engineering',
                'dept_en' => 'Industrial Systems Engineering',
                'dept_ar' => 'هندسة النظم الصناعية',
                'head_en' => 'Prof. Dr. Nahed Sobhi',
                'head_ar' => 'أ.د. ناهد صبحي',
                'summary_en' => 'Smart manufacturing, Industry 4.0 optimization, supply chain analytics, quality systems, and operations research.',
                'summary_ar' => 'التصنيع الذكي والثورة الصناعية الرابعة وتحليلات سلاسل الإمداد ونظم الجودة وبحوث العمليات.',
                'credits' => 170,
            ],
            [
                'code' => 'MSE',
                'slug' => 'mechatronics-systems-engineering',
                'dept_en' => 'Mechatronics Systems Engineering',
                'dept_ar' => 'هندسة نظم الميكاترونكس',
                'head_en' => 'Prof. Dr. Sameh Shaaban',
                'head_ar' => 'أ.د. سامح شعبان',
                'summary_en' => 'Autonomous robotics, precision control engineering, industrial automation, smart sensors, and electromechanical system integration.',
                'summary_ar' => 'الروبوتات الذاتية وهندسة التحكم الدقيق والأتمتة الصناعية والمستشعرات الذكية وتكامل الأنظمة الكهروميكانيكية.',
                'credits' => 170,
            ],
        ];

        $departmentsByCode = [];
        foreach ($majors as $idx => $m) {
            $dept = Department::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $m['slug']],
                [
                    'code' => $m['code'],
                    'name_en' => $m['dept_en'],
                    'name_ar' => $m['dept_ar'],
                    'slug_ar' => $m['slug'].'-ar',
                    'description_en' => '<p>'.$m['summary_en'].'</p>',
                    'description_ar' => '<p>'.$m['summary_ar'].'</p>',
                    'head_name_en' => $m['head_en'],
                    'head_name_ar' => $m['head_ar'],
                    'email' => strtolower($m['code']).'.eng@msa.edu.eg',
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
            $departmentsByCode[$m['code']] = $dept;

            AcademicProgram::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'bsc-'.$m['slug']],
                [
                    'department_id' => $dept->id,
                    'code' => $m['code'],
                    'degree_type' => 'bachelor',
                    'name_en' => 'B.Sc. in '.$m['dept_en'],
                    'name_ar' => 'بكالوريوس في '.$m['dept_ar'],
                    'slug_ar' => 'bsc-'.$m['slug'].'-ar',
                    'summary_en' => $m['summary_en'],
                    'summary_ar' => $m['summary_ar'],
                    'overview_en' => '<p>A rigorous five-year engineering curriculum featuring a unified foundational freshman year, hands-on design studios, industry capstones, and UK dual-degree validation by the University of Greenwich.</p>',
                    'overview_ar' => '<p>برنامج هندسي متكامل لمدة خمس سنوات يبدأ بسنة إعدادية تأسيسية مشتركة، مع معامل تطبيقية ومشاريع تخرج تحت إشراف ممتحنين دوليين واعتماد مزدوج من جامعة جرينتش البريطانية.</p>',
                    'duration_years' => 5,
                    'credit_hours' => $m['credits'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Authentic Engineering Labs & Studios
        $labs = [
            [
                'slug' => 'robotics-mechatronics-lab',
                'dept' => 'MSE',
                'name_en' => 'Autonomous Robotics & Mechatronics Laboratory',
                'name_ar' => 'معمل الروبوتات الذاتية والميكاترونكس',
                'location_en' => 'Engineering Building B, Floor 1',
                'location_ar' => 'مبنى الهندسة B، الدور الأول',
                'capacity' => 36,
                'equipment_en' => '6-DOF Robotic Arms, PLC Industrial Racks, Real-Time Control Benches, 3D Prototyping Printers',
                'equipment_ar' => 'أذرع روبوتية سداسية المحاور، وحدات تحكم صناعي PLC، منصات تحكم لحظي، طابعات ثلاثية الأبعاد',
            ],
            [
                'slug' => 'architectural-bim-studio',
                'dept' => 'ASE',
                'name_en' => 'Architectural Design & BIM Digital Studio',
                'name_ar' => 'استوديو التصميم المعماري والنمذجة الرقمية BIM',
                'location_en' => 'Engineering Building A, Floor 3',
                'location_ar' => 'مبنى الهندسة A، الدور الثالث',
                'capacity' => 60,
                'equipment_en' => 'BIM Workstations, Laser Cutters, Heliodon Environmental Simulators, Physical Model Workshop',
                'equipment_ar' => 'محطات عمل BIM، ماكينات قطع ليزر، محاكيات الإضاءة والبيئة، ورشة نماذج معمارية',
            ],
            [
                'slug' => 'structural-materials-lab',
                'dept' => 'CES',
                'name_en' => 'Structural & Concrete Materials Testing Lab',
                'name_ar' => 'معمل اختبار المواد والمنشآت الخرسانية',
                'location_en' => 'Engineering Annex, Ground Floor',
                'location_ar' => 'ملحق الهندسة، الدور الأرضي',
                'capacity' => 30,
                'equipment_en' => '2000kN Universal Testing Machine, Triaxial Soil Apparatus, Non-Destructive Structural Scanners',
                'equipment_ar' => 'ماكينة اختبار ضغط 2000 كيلو نيوتن، أجهزة ميكانيكا التربة، ماسحات إنشائية غير متلفة',
            ],
            [
                'slug' => 'embedded-vlsi-lab',
                'dept' => 'ECE',
                'name_en' => 'VLSI, FPGA & 5G Communications Lab',
                'name_ar' => 'معمل الدوائر المتكاملة VLSI واتصالات الجيل الخامس',
                'location_en' => 'Engineering Building B, Floor 2',
                'location_ar' => 'مبنى الهندسة B، الدور الثاني',
                'capacity' => 32,
                'equipment_en' => 'Software-Defined Radios, High-Frequency Spectrum Analyzers, FPGA Development Kits, Oscilloscopes',
                'equipment_ar' => 'أجهزة راديو برمجية SDR، محللات طيف عالي التردد، لوحات تطوير FPGA، راسمات إشارة رقمية',
            ],
        ];

        foreach ($labs as $idx => $lab) {
            Facility::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $lab['slug']],
                [
                    'department_id' => $departmentsByCode[$lab['dept']]->id ?? null,
                    'name_en' => $lab['name_en'],
                    'name_ar' => $lab['name_ar'],
                    'slug_ar' => $lab['slug'].'-ar',
                    'description_en' => '<p>'.$lab['equipment_en'].'</p>',
                    'description_ar' => '<p>'.$lab['equipment_ar'].'</p>',
                    'location_en' => $lab['location_en'],
                    'location_ar' => $lab['location_ar'],
                    'capacity' => $lab['capacity'],
                    'equipment_en' => $lab['equipment_en'],
                    'equipment_ar' => $lab['equipment_ar'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Accreditations
        $accreditations = [
            [
                'cert' => 'UOG-UK-ENG-2026',
                'title_en' => 'British Dual-Degree Validation',
                'title_ar' => 'الاعتماد البريطاني للشهادة المزدوجة',
                'body_en' => 'University of Greenwich — United Kingdom',
                'body_ar' => 'جامعة جرينتش — المملكة المتحدة',
                'summary_en' => 'All six engineering majors are validated by the University of Greenwich, awarding graduates an accredited UK Bachelor degree alongside the Egyptian B.Sc.',
                'summary_ar' => 'جميع التخصصات الهندسية الستة معتمدة من جامعة جرينتش، ليحصل الخريج على شهادة بكالوريوس بريطانية إلى جانب الشهادة المصرية.',
            ],
            [
                'cert' => 'SCU-EES-ENG-2026',
                'title_en' => 'Supreme Council & Egyptian Engineers Syndicate',
                'title_ar' => 'المجلس الأعلى للجامعات ونقابة المهندسين المصرية',
                'body_en' => 'Supreme Council of Egyptian Universities & EES',
                'body_ar' => 'المجلس الأعلى للجامعات ونقابة المهندسين المصرية',
                'summary_en' => 'Full national equivalency and direct membership eligibility in the Egyptian Engineers Syndicate upon graduation.',
                'summary_ar' => 'معادلة كاملة من المجلس الأعلى للجامعات وأهلية القيد المباشر في نقابة المهندسين المصرية فور التخرج.',
            ],
            [
                'cert' => 'NAQAAE-ENG-2026',
                'title_en' => 'Institutional Quality Assurance Accreditation',
                'title_ar' => 'اعتماد الهيئة القومية لضمان جودة التعليم والاعتماد',
                'body_en' => 'NAQAAE — National Authority for Quality Assurance',
                'body_ar' => 'الهيئة القومية لضمان جودة التعليم والاعتماد (NAQAAE)',
                'summary_en' => 'Recognized for continuous quality enhancement, outcome-based engineering education, and modern laboratory standards.',
                'summary_ar' => 'اعتماد وطني يعكس الالتزام بمعايير التعليم الهندسي القائم على المخرجات وجودة المعامل البحثية.',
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
                    'granted_at' => now()->subYears(2)->toDateString(),
                    'expires_at' => now()->addYears(3)->toDateString(),
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Rich Engineering News
        $cat = NewsCategory::query()->firstOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'engineering-highlights'],
            ['name_en' => 'Engineering Highlights', 'name_ar' => 'أخبار الكلية', 'slug_ar' => 'engineering-highlights-ar']
        );

        $newsList = [
            [
                'slug' => 'msa-engineering-greenwich-capstone-2026',
                'title_en' => 'MSA Engineering Seniors Present Smart Infrastructure Capstones to University of Greenwich External Examiners',
                'title_ar' => 'طلاب كلية الهندسة بجامعة MSA يعرضون مشاريع التخرج الذكية أمام الممتحنين الخارجيين من جامعة جرينتش',
                'excerpt_en' => 'Over 90 multidisciplinary graduation prototypes spanning autonomous drones, zero-carbon towers, and smart microgrids received international commendation.',
                'excerpt_ar' => 'أكثر من 90 مشروع تخرج متعدد التخصصات في الروبوتات والعمارة المستدامة والشبكات الذكية تحصد إشادة الممتحنين الدوليين.',
                'featured' => true,
                'days_ago' => 3,
            ],
            [
                'slug' => 'mechatronics-team-wins-regional-robotics',
                'title_en' => 'Mechatronics Systems Engineering Team Secures First Place in Regional Autonomous Robotics Challenge',
                'title_ar' => 'فريق هندسة الميكاترونكس يحصد المركز الأول في المسابقة الإقليمية للروبوتات الذاتية',
                'excerpt_en' => 'Students designed an AI-guided inspection rover built entirely inside the MSA Mechatronics Laboratory.',
                'excerpt_ar' => 'صمّم الطلاب مركبة فحص ذكية موجهة بالذكاء الاصطناعي بالكامل داخل معمل الميكاترونكس بالكلية.',
                'featured' => false,
                'days_ago' => 9,
            ],
            [
                'slug' => 'architectural-studio-sustainable-cairo',
                'title_en' => 'Architectural Systems Studio Unveils Climate-Resilient Urban Masterplans for New October',
                'title_ar' => 'استوديو النظم المعمارية يكشف عن مخططات عمرانية مستدامة ومقاومة للتغير المناخي لمدينة أكتوبر الجديدة',
                'excerpt_en' => 'Fourth-year ASE students showcased passive cooling facades and solar-integrated community districts.',
                'excerpt_ar' => 'قدّم طلاب السنة الرابعة نماذج متكاملة للواجهات البيئية والأحياء المستدامة المعتمدة على الطاقة الشمسية.',
                'featured' => false,
                'days_ago' => 15,
            ],
        ];

        foreach ($newsList as $n) {
            News::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $n['slug']],
                [
                    'category_id' => $cat->id,
                    'title_en' => $n['title_en'],
                    'title_ar' => $n['title_ar'],
                    'slug_ar' => $n['slug'].'-ar',
                    'excerpt_en' => $n['excerpt_en'],
                    'excerpt_ar' => $n['excerpt_ar'],
                    'content_en' => '<p>'.$n['excerpt_en'].'</p><p>The Faculty of Engineering continues to bridge rigorous theoretical foundations with real-world industrial engineering challenges across all six B.Sc. majors.</p>',
                    'content_ar' => '<p>'.$n['excerpt_ar'].'</p><p>تواصل كلية الهندسة بجامعة MSA ربط الأسس العلمية المتينة بالتطبيقات الصناعية والهندسية الحديثة في جميع تخصصاتها الستة.</p>',
                    'status' => 'published',
                    'is_featured' => $n['featured'],
                    'author_id' => $authorId,
                    'approved_by' => $authorId,
                    'published_at' => now()->subDays($n['days_ago']),
                ]
            );
        }

        // Upcoming Engineering Events
        $eventsList = [
            [
                'slug' => 'engineering-capstone-exhibition-2026',
                'title_en' => 'Annual Engineering Graduation Projects & Industry Expo',
                'title_ar' => 'المعرض السنوي لمشاريع التخرج الهندسية والتوظيف الصناعي',
                'summary_en' => 'Explore live prototypes from all six engineering departments alongside corporate engineering recruiters.',
                'summary_ar' => 'استعرض النماذج التطبيقية لمشاريع التخرج من الأقسام الستة بحضور كبرى الشركات الهندسية.',
                'location_en' => 'Engineering Innovation Plaza — MSA Campus',
                'location_ar' => 'ساحة الابتكار الهندسي — حرم جامعة MSA',
                'days_ahead' => 14,
            ],
            [
                'slug' => 'bim-sustainable-cities-symposium',
                'title_en' => 'International Symposium on BIM & Resilient Urban Infrastructure',
                'title_ar' => 'الندوة الدولية حول نمذجة معلومات المباني والبنية التحتية المستدامة',
                'summary_en' => 'Joint academic workshop with visiting professors from the University of Greenwich.',
                'summary_ar' => 'ورشة عمل أكاديمية مشتركة بمشاركة أساتذة زائرين من جامعة جرينتش البريطانية.',
                'location_en' => 'Main Auditorium, Building A',
                'location_ar' => 'القاعة الرئيسية، مبنى A',
                'days_ahead' => 26,
            ],
        ];

        foreach ($eventsList as $ev) {
            Event::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $ev['slug']],
                [
                    'title_en' => $ev['title_en'],
                    'title_ar' => $ev['title_ar'],
                    'slug_ar' => $ev['slug'].'-ar',
                    'summary_en' => $ev['summary_en'],
                    'summary_ar' => $ev['summary_ar'],
                    'description_en' => '<p>'.$ev['summary_en'].'</p>',
                    'description_ar' => '<p>'.$ev['summary_ar'].'</p>',
                    'starts_at' => now()->addDays($ev['days_ahead'])->setTime(10, 0),
                    'ends_at' => now()->addDays($ev['days_ahead'])->setTime(16, 0),
                    'location_en' => $ev['location_en'],
                    'location_ar' => $ev['location_ar'],
                    'organizer_en' => 'Faculty of Engineering Dean’s Office',
                    'organizer_ar' => 'مكتب عميد كلية الهندسة',
                    'status' => 'published',
                    'is_featured' => true,
                    'author_id' => $authorId,
                    'published_at' => now(),
                ]
            );
        }

        // Peer-Reviewed Research
        $papers = [
            [
                'slug' => 'ai-predictive-maintenance-microgrids',
                'dept' => 'MSE',
                'title_en' => 'Edge-AI Predictive Fault Diagnostics for Hybrid Renewable Microgrids',
                'title_ar' => 'التشخيص التنبؤي للأعطال بالذكاء الاصطناعي في الشبكات الكهربائية المتجددة الهجينة',
                'authors_en' => 'Dr. M. El-Shafie, Eng. Y. Mansour',
                'authors_ar' => 'د. محمد الشافعي، م. يوسف منصور',
                'journal_en' => 'IEEE Access — Smart Energy Systems',
                'journal_ar' => 'مجلة IEEE Access — نظم الطاقة الذكية',
                'doi' => '10.1109/MSA.ENG.2026.0142',
            ],
            [
                'slug' => 'low-carbon-geopolymer-concrete',
                'dept' => 'CES',
                'title_en' => 'Structural Durability of Low-Carbon Geopolymer Concrete Under Arid Climates',
                'title_ar' => 'متانة الخرسانة الجيوبوليمرية منخفضة الكربون في المناخ الجاف',
                'authors_en' => 'Prof. T. El-Gamal, Dr. R. Nassar',
                'authors_ar' => 'أ.د. طارق الجمل، د. رانيا نصار',
                'journal_en' => 'Construction & Building Materials Journal',
                'journal_ar' => 'مجلة مواد التشييد والبناء الدولية',
                'doi' => '10.1016/MSA.CES.2026.0891',
            ],
        ];

        foreach ($papers as $p) {
            Research::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $p['slug']],
                [
                    'department_id' => $departmentsByCode[$p['dept']]->id ?? null,
                    'title_en' => $p['title_en'],
                    'title_ar' => $p['title_ar'],
                    'slug_ar' => $p['slug'].'-ar',
                    'abstract_en' => $p['title_en'].' — published by MSA Faculty of Engineering researchers.',
                    'abstract_ar' => $p['title_ar'].' — منشور علمي محكم لباحثي كلية الهندسة بجامعة MSA.',
                    'authors_en' => $p['authors_en'],
                    'authors_ar' => $p['authors_ar'],
                    'journal_en' => $p['journal_en'],
                    'journal_ar' => $p['journal_ar'],
                    'doi' => $p['doi'],
                    'publication_year' => 2026,
                    'status' => 'published',
                    'is_featured' => true,
                    'author_id' => $authorId,
                ]
            );
        }

        // Authentic Engineering FAQs
        $faqs = [
            [
                'q_en' => 'How does the common first year work at the Faculty of Engineering?',
                'q_ar' => 'كيف تعمل السنة الإعدادية المشتركة في كلية الهندسة؟',
                'a_en' => '<p>All first-year engineering students complete a unified foundational curriculum in Engineering Mathematics, Physics, Mechanics, Graphics, and Computing before declaring one of the six B.Sc. majors in Year 2.</p>',
                'a_ar' => '<p>يدرس جميع طلاب السنة الأولى مقررات هندسية تأسيسية موحدة تشمل الرياضيات الهندسية والفيزياء والميكانيكا والرسم الهندسي والبرمجة قبل اختيار أحد التخصصات الستة في السنة الثانية.</p>',
            ],
            [
                'q_en' => 'Do graduates receive both an Egyptian and a British engineering degree?',
                'q_ar' => 'هل يحصل الخريج على شهادة مصرية وبريطانية معًا؟',
                'a_en' => '<p>Yes. Graduates earn a B.Sc. accredited by the Supreme Council of Egyptian Universities (eligible for the Egyptian Engineers Syndicate) plus a validated British degree from the University of Greenwich, UK.</p>',
                'a_ar' => '<p>نعم، يحصل الخريج على درجة البكالوريوس المعتمدة من المجلس الأعلى للجامعات المصرية (ومقيدة بنقابة المهندسين) بالإضافة إلى شهادة بكالوريوس بريطانية معتمدة من جامعة جرينتش.</p>',
            ],
            [
                'q_en' => 'What industrial training and labs are integrated into the five-year track?',
                'q_ar' => 'ما التدريب العملي والمعامل المتاحة خلال سنوات الدراسة الخمس؟',
                'a_en' => '<p>Students complete hands-on lab coursework every semester in BIM studios, Robotics, VLSI/5G, and Materials Testing laboratories, alongside mandatory summer industry internships.</p>',
                'a_ar' => '<p>يخوض الطلاب تطبيقات معملية في كل فصل دراسي داخل استوديوهات BIM ومعامل الروبوتات والـ VLSI واختبار المواد، بالإضافة إلى تدريب صناعي صيفي إلزامي.</p>',
            ],
        ];

        foreach ($faqs as $idx => $f) {
            Faq::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'question_en' => $f['q_en']],
                [
                    'category_en' => 'Admissions & Academics',
                    'category_ar' => 'القبول والدراسة',
                    'question_ar' => $f['q_ar'],
                    'answer_en' => $f['a_en'],
                    'answer_ar' => $f['a_ar'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // Rich Hybrid Desktop Navigation Menu
        $menu = Menu::query()->updateOrCreate(
            ['faculty_id' => $faculty->id, 'slug' => 'main-navigation'],
            [
                'name_en' => 'Engineering Hybrid Navigation',
                'name_ar' => 'القائمة الرئيسية لكلية الهندسة',
                'location' => 'primary_desktop',
                'is_active' => true,
            ]
        );
        $menu->items()->delete();

        $topLinks = [
            ['en' => 'Programs', 'ar' => 'البرامج الأكاديمية', 'url' => '#programs'],
            ['en' => 'Laboratories', 'ar' => 'المعامل والاستوديوهات', 'url' => '#facilities'],
            ['en' => 'Accreditation', 'ar' => 'الاعتماد البريطاني', 'url' => '#accreditation'],
            ['en' => 'Research', 'ar' => 'البحث العلمي', 'url' => '#research'],
            ['en' => 'News & Events', 'ar' => 'الأخبار والفعاليات', 'url' => '#news'],
        ];

        foreach ($topLinks as $idx => $link) {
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
}
