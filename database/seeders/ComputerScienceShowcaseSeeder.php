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

class ComputerScienceShowcaseSeeder extends Seeder
{
    public function run(): void
    {
        $faculty = Faculty::query()->where('slug', 'cs')->first();
        if (! $faculty) {
            return;
        }

        $authorId = User::query()->where('is_super_admin', true)->value('id');

        $faculty->update([
            'name_en' => 'Faculty of Computer Science',
            'name_ar' => 'كلية علوم الحاسب',
            'short_name_en' => 'Computer Science',
            'short_name_ar' => 'علوم الحاسب',
            'description_en' => 'An accredited 4-year B.Sc. (Hons) program (140 credit hours across 8 semesters) validated by the School of Computing and Mathematical Sciences at the University of Greenwich, UK.',
            'description_ar' => 'برنامج بكالوريوس علوم الحاسب المعتمد (140 ساعة معتمدة خلال 4 سنوات / 8 فصول دراسية) بشهادة بريطانية مزدوجة من كلية الحوسبة والعلوم الرياضية بجامعة جرينتش.',
            'logo_path' => 'images/branding/faculties/cs.png',
            'favicon_path' => 'images/branding/faculties/cs.png',
            'primary_color' => '#062B4B',
            'secondary_color' => '#6FCCDD',
            'homepage_layout' => [
                'template' => 'stem_innovation',
                'hero_layout' => 'editorial_split',
                'scene_3d' => 'cs_neural',
                'animation_intensity' => 'refined',
                'visual_pattern' => 'dot_matrix',
                'hero_image' => 'images/faculties/cs.webp',
                'gallery_images' => [
                    'images/faculties/cs.webp',
                    'images/faculties/engineering.webp',
                    'images/faculties/engineering-expo.webp',
                ],
                'headline_en' => 'Architecting AI Engineering & Intelligent Software',
                'highlight_en' => 'AI Engineering',
                'headline_ar' => 'بناء أنظمة الذكاء الاصطناعي وهندسة البرمجيات',
                'highlight_ar' => 'الذكاء الاصطناعي',
                'uk_partner_en' => 'NAQAAE Accredited · University of Greenwich, UK',
                'uk_partner_ar' => 'معتمدة من NAQAAE · جامعة جرينتش — المملكة المتحدة',
                'stats' => [
                    ['value' => '3', 'label_en' => 'B.Sc. (Hons) Pathways', 'label_ar' => 'مسارات بكالوريوس متخصصة'],
                    ['value' => '140', 'label_en' => 'Credit Hours (4 Years)', 'label_ar' => 'ساعة معتمدة (4 سنوات)'],
                    ['value' => '2', 'label_en' => 'Dual Degrees (EG + UK)', 'label_ar' => 'شهادتان (مصرية + بريطانية)'],
                    ['value' => '8', 'label_en' => 'Structured Semesters', 'label_ar' => 'فصول دراسية متكاملة'],
                ],
                'journey' => [
                    [
                        'yr' => '01',
                        'title_en' => 'Computing & Mathematical Foundations',
                        'title_ar' => 'أساسيات الحوسبة والرياضيات والبرمجة',
                        'desc_en' => 'Master structured and object-oriented programming, discrete mathematics, digital logic, and problem-solving fundamentals.',
                        'desc_ar' => 'إتقان البرمجة المهيكلة والكائنية والرياضيات المتقطعة والمنطق الرقمي وأساسيات حل المشكلات الخوارزمية.',
                    ],
                    [
                        'yr' => '02',
                        'title_en' => 'Algorithms, Systems & Software Core',
                        'title_ar' => 'الخوارزميات وهياكل البيانات ونظم التشغيل',
                        'desc_en' => 'Build deep command over data structures, database management, computer networks, operating systems, and software engineering.',
                        'desc_ar' => 'تعمق في هياكل البيانات وقواعد البيانات وشبكات الحاسب ونظم التشغيل ومنهجيات هندسة البرمجيات.',
                    ],
                    [
                        'yr' => '03',
                        'title_en' => 'Pathway Specialization (CSP, SEP, ICP)',
                        'title_ar' => 'التخصص الدقيق في أحد المسارات الثلاثة',
                        'desc_en' => 'Focus on Artificial Intelligence, Machine Learning, NLP, Computer Vision, Cloud Architecture, or Software Engineering in specialized labs.',
                        'desc_ar' => 'التخصص في الذكاء الاصطناعي وتعلم الآلة ومعالجة اللغات الطبيعية والرؤية الحاسوبية أو الحوسبة السحابية وهندسة البرمجيات.',
                    ],
                    [
                        'yr' => '04',
                        'title_en' => 'Honours Graduation Project & UK Dual Degree',
                        'title_ar' => 'مشروع التخرج والشهادة البريطانية من جرينتش',
                        'desc_en' => 'Deliver a research-grade capstone project validated by the University of Greenwich and graduate with dual Egyptian and British B.Sc. (Hons) degrees.',
                        'desc_ar' => 'تقديم مشروع تخرج متكامل وفق معايير جامعة جرينتش والتخرج بشهادتي بكالوريوس معتمدتين (مصرية وبريطانية).',
                    ],
                ],
            ],
        ]);

        // Clean generic placeholder rows so verified official CS pathways shine
        Department::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', ['core-studies', 'cs-cs-ai', 'cs-swe'])->delete();
        AcademicProgram::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', ['bachelor-honours', 'prog-cs-cs-ai', 'prog-cs-swe'])->delete();

        $pathways = [
            [
                'code' => 'CSP',
                'slug' => 'computer-science-pathway',
                'name_en' => 'Computer Science Pathway (CSP)',
                'name_ar' => 'مسار علوم الحاسب (CSP)',
                'summary_en' => 'Deep specialization in artificial intelligence, machine learning, deep learning, natural language processing, computer vision, and algorithmic theory.',
                'summary_ar' => 'تخصص متعمق في الذكاء الاصطناعي، تعلم الآلة، التعلم العميق، معالجة اللغات الطبيعية، الرؤية الحاسوبية، ونظرية الخوارزميات.',
                'overview_en' => '<p>The Computer Science Pathway (CSP) prepares graduates to architect intelligent algorithms, machine learning models, and computational systems validated by the University of Greenwich School of Computing and Mathematical Sciences.</p>',
                'overview_ar' => '<p>يؤهل مسار علوم الحاسب (CSP) الخريجين لتصميم الخوارزميات الذكية ونماذج تعلم الآلة والأنظمة الحاسوبية المتقدمة وفق معايير كلية الحوسبة والعلوم الرياضية بجامعة جرينتش.</p>',
                'careers_en' => "AI & Machine Learning Engineer\nData Scientist & Research Engineer\nComputer Vision / NLP Specialist\nAlgorithms & Systems Architect",
                'careers_ar' => "مهندس ذكاء اصطناعي وتعلم آلة\nعالم بيانات ومهندس أبحاث\nمتخصص رؤية حاسوبية ومعالجة لغات\nمعماري خوارزميات وأنظمة",
            ],
            [
                'code' => 'SEP',
                'slug' => 'software-engineering-pathway',
                'name_en' => 'Software Engineering Pathway (SEP)',
                'name_ar' => 'مسار هندسة البرمجيات (SEP)',
                'summary_en' => 'Full lifecycle software architecture, agile engineering, quality assurance, DevOps automation, and enterprise-scale systems design.',
                'summary_ar' => 'دورة حياة هندسة البرمجيات الكاملة، المعمارية البرمجية، التطوير الرشيق Agile، ضمان الجودة، وهندسة الأنظمة الكبرى.',
                'overview_en' => '<p>The Software Engineering Pathway (SEP) trains students to design, verify, deploy, and maintain reliable mission-critical software platforms aligned with international QAA and NARS benchmarks.</p>',
                'overview_ar' => '<p>يدرب مسار هندسة البرمجيات (SEP) الطلاب على تصميم واختبار ونشر وصيانة المنصات البرمجية عالية الاعتمادية وفق المعايير الأكاديمية الدولية والمحلية.</p>',
                'careers_en' => "Senior Full-Stack Software Engineer\nSoftware Architect & Technical Lead\nDevOps & Quality Assurance Engineer\nProduct Engineering Manager",
                'careers_ar' => "مهندس برمجيات متكامل\nمعماري برمجيات وقائد تقني\nمهندس DevOps وضمان جودة\nمدير هندسة منتجات رقمية",
            ],
            [
                'code' => 'ICP',
                'slug' => 'internet-computing-pathway',
                'name_en' => 'Internet Computing Pathway (ICP)',
                'name_ar' => 'مسار حوسبة الإنترنت (ICP)',
                'summary_en' => 'Distributed web applications, cloud computing, network protocols, cybersecurity principles, and scalable internet-scale services.',
                'summary_ar' => 'تطبيقات الويب الموزعة، الحوسبة السحابية، بروتوكولات الشبكات، مبادئ الأمن السيبراني، والخدمات السحابية عالية التوسع.',
                'overview_en' => '<p>The Internet Computing Pathway (ICP) equips students with modern web, cloud, distributed networking, and cyber-defense expertise required to build resilient connected platforms.</p>',
                'overview_ar' => '<p>يزود مسار حوسبة الإنترنت (ICP) الطلاب بمهارات الحوسبة السحابية والشبكات الموزعة والأمن السيبراني لبناء منصات رقمية آمنة وقابلة للتوسع.</p>',
                'careers_en' => "Cloud Solutions Architect\nCybersecurity & Network Engineer\nDistributed Systems Developer\nWeb Platform & API Engineer",
                'careers_ar' => "مهندس حلول سحابية\nمهندس شبكات وأمن سيبراني\nمطور أنظمة موزعة\nمهندس منصات ويب وواجهات برمجية",
            ],
        ];

        $departmentsByCode = [];
        foreach ($pathways as $i => $p) {
            $dept = Department::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $p['slug']],
                [
                    'code' => $p['code'],
                    'name_en' => $p['name_en'],
                    'name_ar' => $p['name_ar'],
                    'slug_ar' => $p['slug'].'-ar',
                    'description_en' => $p['summary_en'],
                    'description_ar' => $p['summary_ar'],
                    'status' => 'published',
                    'sort_order' => $i + 1,
                ]
            );
            $departmentsByCode[$p['code']] = $dept;

            AcademicProgram::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'bsc-'.$p['slug']],
                [
                    'department_id' => $dept->id,
                    'code' => $p['code'],
                    'degree_type' => 'bachelor',
                    'name_en' => 'B.Sc. (Hons) — '.$p['name_en'],
                    'name_ar' => 'بكالوريوس (مع مرتبة الشرف) — '.$p['name_ar'],
                    'slug_ar' => 'bsc-'.$p['slug'].'-ar',
                    'summary_en' => $p['summary_en'],
                    'summary_ar' => $p['summary_ar'],
                    'overview_en' => $p['overview_en'],
                    'overview_ar' => $p['overview_ar'],
                    'duration_years' => 4,
                    'credit_hours' => 140,
                    'admission_requirements_en' => 'Egyptian Thanaweya Amma (Math/Science), IGCSE, American Diploma, or equivalent certificate meeting Supreme Council of Universities & MSA English proficiency standards.',
                    'admission_requirements_ar' => 'الثانوية العامة (علمي رياضة/علوم) أو ما يعادلها من الشهادات الدولية وفق قواعد المجلس الأعلى للجامعات واختبار اللغة الإنجليزية بجامعة MSA.',
                    'career_opportunities_en' => $p['careers_en'],
                    'career_opportunities_ar' => $p['careers_ar'],
                    'status' => 'published',
                    'sort_order' => $i + 1,
                ]
            );
        }

        // Specialized CS Laboratories
        $labs = [
            [
                'slug' => 'ai-deep-learning-lab',
                'dept' => 'CSP',
                'name_en' => 'Artificial Intelligence & Deep Learning Lab',
                'name_ar' => 'معمل الذكاء الاصطناعي والتعلم العميق',
                'equipment_en' => 'GPU-accelerated compute workstations, deep learning training environments, robotics & reinforcement learning toolkits.',
                'equipment_ar' => 'محطات عمل مزودة بمعالجات رسومية GPU، بيئات تدريب نماذج التعلم العميق وأدوات الذكاء الاصطناعي.',
                'location_en' => 'Computing Building — Floor 2, Lab C204',
                'location_ar' => 'مبنى علوم الحاسب — الدور الثاني، معمل C204',
                'capacity' => 36,
            ],
            [
                'slug' => 'nlp-computer-vision-lab',
                'dept' => 'CSP',
                'name_en' => 'NLP & Computer Vision Research Studio',
                'name_ar' => 'استوديو أبحاث معالجة اللغات الطبيعية والرؤية الحاسوبية',
                'equipment_en' => 'High-resolution vision sensors, Arabic/English NLP datasets, multimodal inference workstations.',
                'equipment_ar' => 'حساسات رؤية حاسوبية عالية الدقة، محطات عمل لأبحاث معالجة اللغة العربية والبيانات متعددة الوسائط.',
                'location_en' => 'Computing Building — Floor 3, Lab C301',
                'location_ar' => 'مبنى علوم الحاسب — الدور الثالث، معمل C301',
                'capacity' => 30,
            ],
            [
                'slug' => 'software-engineering-cloud-lab',
                'dept' => 'SEP',
                'name_en' => 'Software Engineering & Agile Systems Lab',
                'name_ar' => 'معمل هندسة البرمجيات والأنظمة الرشيقة',
                'equipment_en' => 'Collaborative engineering pods, CI/CD DevOps pipelines, automated testing and software verification suites.',
                'equipment_ar' => 'بيئات عمل جماعية للبرمجة الرشيقة، خطوط CI/CD، ومنصات الاختبار الآلي والتحقق البرمجي.',
                'location_en' => 'Computing Building — Floor 1, Lab C108',
                'location_ar' => 'مبنى علوم الحاسب — الدور الأول، معمل C108',
                'capacity' => 42,
            ],
            [
                'slug' => 'internet-computing-networks-lab',
                'dept' => 'ICP',
                'name_en' => 'Internet Computing, Cloud & Networking Lab',
                'name_ar' => 'معمل حوسبة الإنترنت والشبكات والسحابة',
                'equipment_en' => 'Enterprise routing & switching racks, virtualized cloud sandboxes, network security & packet analysis tools.',
                'equipment_ar' => 'أجهزة شبكات وموجهات متقدمة، بيئات سحابية افتراضية، وأدوات تحليل وأمن الشبكات.',
                'location_en' => 'Computing Building — Floor 2, Lab C212',
                'location_ar' => 'مبنى علوم الحاسب — الدور الثاني، معمل C212',
                'capacity' => 34,
            ],
        ];

        Facility::query()->where('faculty_id', $faculty->id)->where('slug_en', 'cs-flagship-lab')->delete();
        foreach ($labs as $idx => $lab) {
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

        // Official Accreditations
        Accreditation::query()->where('faculty_id', $faculty->id)->where('certificate_number', 'MSA-CS')->delete();
        $accreditations = [
            [
                'cert' => 'UOG-SCMS-UK',
                'title_en' => 'Dual B.Sc. (Hons) Validation — University of Greenwich',
                'title_ar' => 'اعتماد الشهادة البريطانية المزدوجة — جامعة جرينتش',
                'body_en' => 'School of Computing and Mathematical Sciences, UK',
                'body_ar' => 'كلية الحوسبة والعلوم الرياضية — جامعة جرينتش البريطانية',
                'summary_en' => 'Graduates achieving a cumulative GPA of 2.0 or higher earn a UK B.Sc. Honours degree alongside their Egyptian degree and may attend graduation in London.',
                'summary_ar' => 'يحصل الخريجون بمعدل تراكمي 2.0 فأعلى على شهادة بكالوريوس بريطانية مع مرتبة الشرف مع إمكانية حضور حفل التخرج في لندن.',
            ],
            [
                'cert' => 'NAQAAE-CS',
                'title_en' => 'Institutional Quality Assurance Accreditation',
                'title_ar' => 'الاعتماد المؤسسي من الهيئة القومية لضمان الجودة',
                'body_en' => 'National Authority for Quality Assurance and Accreditation of Education (NAQAAE)',
                'body_ar' => 'الهيئة القومية لضمان جودة التعليم والاعتماد (NAQAAE)',
                'summary_en' => 'Formally accredited by NAQAAE in recognition of curriculum rigor, modern computing infrastructure, and academic governance.',
                'summary_ar' => 'اعتماد رسمي يوثّق جودة المناهج الدراسية والمعامل الحاسوبية والحوكمة الأكاديمية بالكلية.',
            ],
            [
                'cert' => 'ESCU-NARS',
                'title_en' => 'Supreme Council of Universities Recognition',
                'title_ar' => 'معادلة واعتماد المجلس الأعلى للجامعات المصرية',
                'body_en' => 'Egyptian Supreme Council of Universities (NARS & QAA Benchmarks)',
                'body_ar' => 'المجلس الأعلى للجامعات المصرية (معايير NARS وQAA)',
                'summary_en' => 'All 140-credit-hour pathways meet Egyptian NARS standards and UK QAA computing subject benchmarks.',
                'summary_ar' => 'تتوافق جميع مسارات الـ 140 ساعة معتمدة مع المعايير القومية NARS والمعايير البريطانية QAA.',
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

        // Digital Magazine Newsroom (3 Rich Stories so Cover + 2 Dispatches Render Full!)
        $cat = NewsCategory::query()->firstOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'ai-computing'],
            ['name_en' => 'AI & Computing', 'name_ar' => 'الذكاء الاصطناعي والحوسبة', 'slug_ar' => 'ai-computing-ar']
        );

        $articles = [
            [
                'slug' => 'cs-ai-graduation-projects-greenwich-showcase',
                'title_en' => 'MSA Computer Science Seniors Present AI, NLP & Healthcare Vision Capstones',
                'title_ar' => 'طلاب السنة النهائية بعلوم الحاسب يعرضون مشاريع التخرج في الذكاء الاصطناعي والرؤية الحاسوبية',
                'excerpt_en' => 'Graduating cohorts across CSP, SEP, and ICP demonstrated applied machine learning, Arabic NLP, and scalable cloud platforms before faculty and industry panels.',
                'excerpt_ar' => 'استعرض خريجو مسارات علوم الحاسب وهندسة البرمجيات وحوسبة الإنترنت نماذج متقدمة في تعلم الآلة ومعالجة اللغة العربية والأنظمة السحابية.',
                'body_en' => '<p>Senior students in the Faculty of Computer Science showcased their final-year B.Sc. (Hons) capstone projects, highlighting applied artificial intelligence, Arabic natural language processing, medical imaging computer vision, and distributed cloud architectures evaluated against University of Greenwich academic standards.</p>',
                'body_ar' => '<p>قدّم طلاب السنة النهائية بكلية علوم الحاسب مشروعات تخرجهم المعتمدة من جامعة جرينتش، متضمنة تطبيقات الذكاء الاصطناعي ومعالجة اللغة العربية وتحليل الصور الطبية والأنظمة السحابية الموزعة.</p>',
                'featured' => true,
                'days' => 2,
            ],
            [
                'slug' => 'cs-competitive-programming-hackathon-week',
                'title_en' => 'Annual MSA Computing Hackathon & Algorithmic Problem-Solving Challenge',
                'title_ar' => 'انطلاق الهاكاثون السنوي لعلوم الحاسب وتحدي البرمجة الخوارزمية بجامعة MSA',
                'excerpt_en' => 'Student teams collaborated over 48 hours to prototype real-world software, cybersecurity defenses, and AI assistants.',
                'excerpt_ar' => 'تنافست فرق طلابية على مدار 48 ساعة لبناء حلول برمجية عملية وأنظمة أمن سيبراني ومساعدات ذكية.',
                'body_en' => '<p>Students from all four academic years participated in MSA’s computing hackathon, pairing classroom mastery in algorithms and software engineering with rapid prototyping and live mentorship.</p>',
                'body_ar' => '<p>شارك طلاب السنوات الدراسية الأربع في هاكاثون علوم الحاسب لربط الخوارزميات وهندسة البرمجيات بالتنفيذ السريع والابتكار الجماعي.</p>',
                'featured' => false,
                'days' => 7,
            ],
            [
                'slug' => 'cs-greenwich-london-graduation-delegation',
                'title_en' => 'B.Sc. (Hons) Computer Science Graduates Celebrated Through Greenwich Validation',
                'title_ar' => 'تكريم خريجي علوم الحاسب الحاصلين على الشهادة المزدوجة من جامعة جرينتش البريطانية',
                'excerpt_en' => 'Honours graduates earning dual Egyptian and UK degrees reflect MSA’s long-standing partnership with the University of Greenwich.',
                'excerpt_ar' => 'يعكس تفوق خريجي الكلية بشهادتين مصرية وبريطانية قوة الشراكة الأكاديمية الممتدة مع جامعة جرينتش.',
                'body_en' => '<p>Graduates meeting the University of Greenwich validation criteria receive dual B.Sc. Honours recognition alongside eligibility to participate in the London graduation ceremony.</p>',
                'body_ar' => '<p>يحصل الخريجون المستوفون لمعايير جامعة جرينتش على اعتراف مزدوج بدرجة البكالوريوس مع إمكانية حضور حفل التخرج الرسمي بلندن.</p>',
                'featured' => false,
                'days' => 14,
            ],
        ];

        News::query()->where('faculty_id', $faculty->id)->where('slug_en', 'cs-academic-excellence')->delete();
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
            ['faculty_id' => $faculty->id, 'slug_en' => 'msa-ai-software-symposium'],
            [
                'title_en' => 'MSA AI Engineering & Software Architecture Symposium',
                'title_ar' => 'ملتقى الذكاء الاصطناعي ومعمارية البرمجيات بجامعة MSA',
                'slug_ar' => 'msa-ai-software-symposium-ar',
                'summary_en' => 'Technical talks, live deep-learning demos, and capstone showcases across CSP, SEP, and ICP.',
                'summary_ar' => 'جلسات تقنية وعروض حية لنماذج التعلم العميق ومشروعات التخرج.',
                'starts_at' => now()->addDays(12)->setTime(10, 0),
                'ends_at' => now()->addDays(12)->setTime(16, 0),
                'location_en' => 'SSB Auditorium & Computing Labs, MSA Campus',
                'location_ar' => 'قاعة المؤتمرات ومعامل علوم الحاسب، حرم جامعة MSA',
                'organizer_en' => 'Faculty of Computer Science — MSA University',
                'organizer_ar' => 'كلية علوم الحاسب — جامعة MSA',
                'status' => 'published',
                'author_id' => $authorId,
                'published_at' => now(),
            ]
        );

        // Research Publications
        Research::query()->updateOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'arabic-nlp-transformer-benchmarks'],
            [
                'department_id' => $departmentsByCode['CSP']->id ?? null,
                'title_en' => 'Applied Arabic Natural Language Processing & Transformer Architectures for Academic Analytics',
                'title_ar' => 'تطبيقات معالجة اللغة العربية الطبيعية وبنية المحولات في التحليلات الأكاديمية',
                'slug_ar' => 'arabic-nlp-transformer-benchmarks-ar',
                'authors_en' => 'MSA Computer Science AI & NLP Research Group',
                'authors_ar' => 'مجموعة أبحاث الذكاء الاصطناعي ومعالجة اللغات — كلية علوم الحاسب',
                'journal_en' => 'Applied Computing & AI Research Series',
                'journal_ar' => 'سلسلة أبحاث الحوسبة التطبيقية والذكاء الاصطناعي',
                'publication_year' => 2025,
                'status' => 'published',
            ]
        );

        Research::query()->updateOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'cloud-native-microservices-resilience'],
            [
                'department_id' => $departmentsByCode['SEP']->id ?? null,
                'title_en' => 'Automated Verification & Resilience Patterns in Cloud-Native Microservices',
                'title_ar' => 'أنماط التحقق الآلي والمرونة في الخدمات السحابية المصغرة',
                'slug_ar' => 'cloud-native-microservices-resilience-ar',
                'authors_en' => 'MSA Software Engineering & Internet Computing Faculty',
                'authors_ar' => 'قسم هندسة البرمجيات وحوسبة الإنترنت — جامعة MSA',
                'journal_en' => 'Software Systems & Distributed Computing Symposium',
                'journal_ar' => 'ندوة أنظمة البرمجيات والحوسبة الموزعة',
                'publication_year' => 2025,
                'status' => 'published',
            ]
        );

        // FAQs
        $faqs = [
            ['q_en' => 'How many credit hours and years are required to graduate from Computer Science?', 'q_ar' => 'كم عدد الساعات المعتمدة وسنوات الدراسة بكلية علوم الحاسب؟', 'a_en' => '<p>The Bachelor of Science (B.Sc. Hons) requires a minimum of 140 credit hours normally completed in 4 academic years (8 semesters).</p>', 'a_ar' => '<p>تتطلب درجة البكالوريوس إتمام 140 ساعة معتمدة كحد أدنى خلال 4 سنوات دراسية (8 فصول دراسية).</p>'],
            ['q_en' => 'What are the official undergraduate pathways in MSA Computer Science?', 'q_ar' => 'ما هي المسارات الأكاديمية الرسمية داخل كلية علوم الحاسب؟', 'a_en' => '<p>Students specialize across three pathways: Computer Science (CSP), Software Engineering (SEP), and Internet Computing (ICP).</p>', 'a_ar' => '<p>يتخصص الطلاب في أحد المسارات الثلاثة: علوم الحاسب (CSP)، هندسة البرمجيات (SEP)، أو حوسبة الإنترنت (ICP).</p>'],
            ['q_en' => 'How does the University of Greenwich UK dual degree work?', 'q_ar' => 'كيف تعمل الشهادة المزدوجة مع جامعة جرينتش البريطانية؟', 'a_en' => '<p>Programs are validated by the University of Greenwich School of Computing and Mathematical Sciences. Graduates achieving a cumulative GPA of 2.0 or higher receive a UK B.Sc. Honours qualification alongside their Egyptian degree.</p>', 'a_ar' => '<p>البرامج معتمدة من كلية الحوسبة والعلوم الرياضية بجامعة جرينتش، ويحصل الخريجون بمعدل تراكمي 2.0 فأعلى على شهادة بكالوريوس بريطانية مع مرتبة الشرف إلى جانب الشهادة المصرية.</p>'],
        ];
        foreach ($faqs as $idx => $fq) {
            Faq::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'question_en' => $fq['q_en']],
                [
                    'category_en' => 'Admissions & Academics',
                    'category_ar' => 'القبول والدراسة',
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
            ['slug' => 'primary-desktop', 'name_en' => 'CS Primary Navigation', 'name_ar' => 'القائمة الرئيسية لعلوم الحاسب', 'is_active' => true]
        );
        $menu->items()->delete();
        foreach ([
            ['About', 'عن الكلية', '/about'],
            ['Programs', 'البرامج', '/programs'],
            ['Laboratories', 'المعامل', '/facilities'],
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
