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

        $programMetadata = [
            'ASE' => [
                'study_topics' => [
                    'Architectural design',
                    'Architectural history and theory',
                    'Computer graphics',
                    'Building construction',
                    'Urban and landscape design',
                    'Interior design',
                    'Environmental control',
                    'Construction management',
                    'Surveying',
                    'Structural analysis',
                    'Concrete and steel structures',
                ],
                'accreditation_note_en' => 'Awarded unconditional RIBA Part 1 validation by the Royal Institute of British Architects (announced 16 December 2026 — specific to the B.Sc. Architectural Systems Engineering program).',
                'accreditation_note_ar' => 'حاصل على اعتماد المرحلة الأولى غير المشروط (RIBA Part 1) من المعهد الملكي للمعماريين البريطانيين (أُعلن في 16 ديسمبر 2026 — خاص ببرنامج بكالوريوس هندسة النظم المعمارية).',
                'documents' => [
                    ['label_en' => 'ASE Program Mission', 'label_ar' => 'رسالة برنامج هندسة النظم المعمارية', 'filename' => 'ASE-Program-mission.pdf', 'url' => 'https://docs.google.com/file/d/1hwR2ujk2Twlbqemb35IJdtK-vSsICOkE/preview'],
                    ['label_en' => 'ASE Five-Year Plan (2023)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2023)', 'filename' => 'msa-university-engineering-ase-five-year-plan-2023.pdf', 'url' => 'https://docs.google.com/file/d/1xN92TS1IpOuDIdyy7XiZYePp_TYAqT37/preview?pli=1'],
                    ['label_en' => 'ASE Five-Year Plan (2018)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2018)', 'filename' => 'msa-university-engineering-ase-five-year-plan-2018.pdf', 'url' => 'https://drive.google.com/file/d/1TJP7IlGB-P9Ri6qIwobrbzQAEeo3n8aa/preview'],
                    ['label_en' => 'ASE Student Handbook (2026–2027)', 'label_ar' => 'دليل الطالب المحدث (2026–2027)', 'filename' => 'ASE-student-handbook 2026-2027 New Curriculum modified with Advisor.pdf', 'url' => 'https://drive.google.com/file/d/1GEJ2wh9ppV4-7SbJtGNh1V70T-RAGOyA/preview'],
                ],
            ],
            'CES' => [
                'study_topics' => [
                    'Construction materials',
                    'Surveying',
                    'Structural analysis',
                    'Soil mechanics and foundations',
                    'Concrete and steel design',
                    'Bridge and prestressed concrete design',
                    'Water and wastewater',
                    'Highways',
                    'BIM',
                    'Project management',
                    'Quality control',
                    'Bids and contracts',
                ],
                'documents' => [
                    ['label_en' => 'CES Program Mission', 'label_ar' => 'رسالة برنامج هندسة النظم المدنية', 'filename' => 'CES-Program-mission.pdf', 'url' => 'https://docs.google.com/file/d/1_sWDCrRA_asoWSTTgefKi78RqewPlOEu/preview?pli=1'],
                    ['label_en' => 'CES Five-Year Plan', 'label_ar' => 'الخطة الدراسية لخمس سنوات', 'filename' => 'msa-university-engineering-ces-five-year-plan.pdf', 'url' => 'https://docs.google.com/file/d/1SwsPMPsJiajG0wDcznpNevFOLOCGmyN1/preview?pli=1'],
                    ['label_en' => 'CES Student Handbook (2026–2027)', 'label_ar' => 'دليل الطالب المحدث (2026–2027)', 'filename' => 'CES-student-handbook 2026-2027 New Curriculum modified with Advisor.pdf', 'url' => 'https://drive.google.com/file/d/1yIBxf74cR3wdFaf5xJfngPdvkGu5B80y/preview'],
                ],
            ],
            'CSE' => [
                'study_topics' => [
                    'Hardware and software design',
                    'Digital control',
                    'AI',
                    'Machine learning',
                    'IoT',
                    'Cloud computing',
                    'Data science',
                    'Cybersecurity',
                    'Computer architecture',
                    'Microprocessors',
                    'Networking',
                    'VLSI',
                ],
                'differentiators_en' => 'Project-based and community-engaged learning balancing software and hardware systems, specialized elective tracks, industry collaboration toward student startups, and integrated technical and professional skills.',
                'differentiators_ar' => 'تعلم قائم على المشروعات وخدمة المجتمع، توازن بين البرمجيات والمكونات المادية، مسارات اختيارية، فرص لتحويل المشروعات إلى شركات ناشئة بالتعاون مع الصناعة، ومهارات تقنية وشخصية.',
                'activities_en' => 'Supports graduation projects, innovation, local and international competitions and scholarships, industrial training and site visits, seminars, workshops, research publishing, and modern technology pathways including cybersecurity, smart cities, generative AI, blockchain, and AR/VR.',
                'activities_ar' => 'دعم مشروعات التخرج والابتكار والمسابقات المحلية والدولية والمنح، التدريب الصناعي والزيارات، الندوات وورش العمل والنشر البحثي، ومسارات تقنية تشمل الأمن السيبراني والمدن الذكية والذكاء الاصطناعي التوليدي والبلوك تشين والواقع المعزز والافتراضي.',
                'elective_tracks' => [
                    [
                        'name_en' => 'Multimedia and Computer Graphics',
                        'name_ar' => 'الوسائط المتعددة والرسوميات الحاسوبية',
                        'courses' => [
                            'CSE 4531 Computer Vision',
                            'CSE 4631 Critical Thinking and Design Methodology',
                            'CSE 5531 Human Computer Interaction',
                            'HUM 5631 Entrepreneurship and Small Business Management',
                        ],
                    ],
                    [
                        'name_en' => 'Distributed and Mobile Computing',
                        'name_ar' => 'الحوسبة الموزعة والأنظمة المحمولة',
                        'courses' => [
                            'CSE 4532 Internet of Things',
                            'CSE 4632 Cloud Computing',
                            'CSE 5532 Mobile and Wireless Networks',
                            'CSE 5632 Computer and Network Forensics',
                        ],
                    ],
                    [
                        'name_en' => 'Data Science',
                        'name_ar' => 'علوم البيانات',
                        'courses' => [
                            'CSE 4533 Data Mining',
                            'CSE 4633 Data Science Methodology',
                            'CSE 5533 Big-Data Analytics',
                            'CSE 5633 Bioinformatics',
                        ],
                    ],
                    [
                        'name_en' => 'Artificial Intelligence',
                        'name_ar' => 'الذكاء الاصطناعي',
                        'courses' => [
                            'CSE 4534 Introduction to Robotic Systems',
                            'CSE 4634 Artificial Neural Networks',
                            'CSE 5534 Advanced Artificial Intelligence',
                            'CSE 5634 Deep Learning',
                        ],
                    ],
                ],
                'documents' => [
                    ['label_en' => 'CSE Program Mission', 'label_ar' => 'رسالة برنامج هندسة نظم الحاسب', 'filename' => 'CSE-Program-mission.pdf', 'url' => 'https://docs.google.com/file/d/1WGX2IEUQ6kdwwN26mu33eOeZJ0ahzzpS/preview?pli=1'],
                    ['label_en' => 'CSE Five-Year Plan (2023)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2023)', 'filename' => 'msa-university-engineering-cse-five-year-plan-2023.pdf', 'url' => 'https://docs.google.com/file/d/1zikU040S5ZyXkwT8-Yha4MSqp7vuv3zH/preview?pli=1'],
                    ['label_en' => 'CSE Five-Year Plan (2018)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2018)', 'filename' => 'msa-university-engineering-cse-five-year-plan-2018.pdf', 'url' => 'https://docs.google.com/file/d/1gCfwNYUmgzL7ihhvM4WKKUlnkphIEvRO/preview?pli=1'],
                    ['label_en' => 'CSE Student Handbook (2026–2027)', 'label_ar' => 'دليل الطالب المحدث (2026–2027)', 'filename' => 'CSE-student-handbook 2026-2027 New Curriculum modified with Advisor.pdf', 'url' => 'https://drive.google.com/file/d/1jr7AyZF0n3s8Cf1ihTpVLnakj9YCC_4u/preview'],
                    ['label_en' => 'CSE Program Educational Objectives', 'label_ar' => 'الأهداف التعليمية لبرنامج نظم الحاسب', 'filename' => 'CSE-Program-Educational-Objectives.pdf', 'url' => 'https://drive.google.com/file/d/17CnbmJKyGXDZKwQ1Eq4g4NeUyWrU07de/preview'],
                ],
            ],
            'ECE' => [
                'study_topics' => [
                    'Circuit analysis',
                    'Digital logic',
                    'Electronic devices',
                    'Electromagnetics',
                    'Signal processing',
                    'Communication systems',
                    'Automatic control',
                    'Microwave engineering',
                    'Antenna design',
                    'VLSI',
                    'Fiber optics and lasers',
                    'Embedded systems',
                ],
                'documents' => [
                    ['label_en' => 'ECE Program Mission', 'label_ar' => 'رسالة برنامج الاتصالات والإلكترونيات', 'filename' => 'ECE-Program-mission.pdf', 'url' => 'https://docs.google.com/file/d/1mLwGnpk6g7KeMwaSULzVhER8q15yDLVu/preview?pli=1'],
                    ['label_en' => 'ECE Five-Year Plan (2023)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2023)', 'filename' => 'msa-university-engineering-ece-five-year-plan-2023.pdf', 'url' => 'https://docs.google.com/file/d/1Fu-YQwmYClmwgYhy4Ig4YAZHKcelIEue/preview?pli=1'],
                    ['label_en' => 'ECE Five-Year Plan (2018)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2018)', 'filename' => 'msa-university-engineering-ece-five-year-plan-2018.pdf', 'url' => 'https://docs.google.com/file/d/1ZPPyZoq8sNJizbMjrJtGrSi8wI9w8uF6/preview?pli=1'],
                    ['label_en' => 'ECE Student Handbook (2026–2027)', 'label_ar' => 'دليل الطالب المحدث (2026–2027)', 'filename' => 'ECE-student-handbook 2026-2027 New Curriculum modified with Advisor.pdf', 'url' => 'https://drive.google.com/file/d/1xpYe2jstj6HXwkU25ccODH9DqfuwqwKT/preview'],
                    ['label_en' => 'ECE Program Educational Objectives', 'label_ar' => 'الأهداف التعليمية للبرنامج', 'filename' => 'ECE-Program-Educational-Objectives.pdf', 'url' => 'https://drive.google.com/file/d/1Ot4Zbdpa68WpI3oWxGAMc__FlIVq_k7l/preview'],
                    ['label_en' => 'ECE Program Student Outcomes', 'label_ar' => 'مخرجات التعلم لطلاب البرنامج', 'filename' => 'ECE-Programs-Students-Outcomes.pdf', 'url' => 'https://drive.google.com/file/d/1C55TY6wGxH3ldzI471BQ_iFLp3900IJo/preview'],
                ],
            ],
            'ISE' => [
                'study_topics' => [
                    'Manufacturing',
                    'Product design',
                    'CAD/CAM and CNC',
                    'Operations research',
                    'Quality management',
                    'Production planning',
                    'Facilities planning',
                    'Maintenance',
                    'Lean Six Sigma',
                    'Simulation',
                    'Project management',
                    'Robotics',
                ],
                'documents' => [
                    ['label_en' => 'ISE Program Mission', 'label_ar' => 'رسالة برنامج هندسة النظم الصناعية', 'filename' => 'ISE-Program-mission.pdf', 'url' => 'https://docs.google.com/file/d/1dUD1aGQf1z-Fz-eMs0qQ1E5LnBA3lRWW/preview?pli=1'],
                    ['label_en' => 'ISE Five-Year Plan (2023)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2023)', 'filename' => 'msa-university-engineering-ise-five-year-plan-2023.pdf', 'url' => 'https://docs.google.com/file/d/14zjHQYCWhQQJUf-pvLtyZiTuK-0RbFQB/preview?pli=1'],
                    ['label_en' => 'ISE Five-Year Plan (2018)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2018)', 'filename' => 'msa-university-engineering-ise-five-year-plan-2018.pdf', 'url' => 'https://docs.google.com/file/d/1i4xNOGeXZCIFOCnnZGlDV2ZSK-XEIlv3/preview?pli=1'],
                    ['label_en' => 'ISE Student Handbook (2026–2027)', 'label_ar' => 'دليل الطالب المحدث (2026–2027)', 'filename' => 'ISE-student-handbook 2026-2027 New Curriculum modified With Advisor.pdf', 'url' => 'https://drive.google.com/file/d/1JekogcLTwwKn4_NDgin93CVzkQD-acJd/preview'],
                    ['label_en' => 'ISE Program Student Outcomes', 'label_ar' => 'مخرجات التعلم لطلاب البرنامج', 'filename' => 'ISE-Programs-Students-Outcomes.pdf', 'url' => 'https://drive.google.com/file/d/1Z0SzVZBfmYN33gVHund43oAZ-Oq0BBQd/preview'],
                ],
            ],
            'MSE' => [
                'study_topics' => [
                    'Mechanical design',
                    'Electronics',
                    'Microcontrollers',
                    'Sensors',
                    'Actuators',
                    'Signal processing',
                    'Control systems',
                    'Robotics',
                    'Industrial automation',
                    'CAD/CAM',
                    'Embedded systems',
                    'Renewable energy',
                ],
                'documents' => [
                    ['label_en' => 'MSE Program Mission', 'label_ar' => 'رسالة برنامج هندسة نظم الميكاترونكس', 'filename' => 'MSE-Program-mission.pdf', 'url' => 'https://docs.google.com/file/d/1Wee-hEVH3PE6TeQ9NzM-td-tAdi_C7Mq/preview'],
                    ['label_en' => 'MSE Five-Year Plan (2023)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2023)', 'filename' => 'msa-university-engineering-mse-five-year-plan-2023.pdf', 'url' => 'https://docs.google.com/file/d/1GXTeSEj1JXhwsyHFna9CmGbSTJrqDWYe/preview?pli=1'],
                    ['label_en' => 'MSE Five-Year Plan (2018)', 'label_ar' => 'الخطة الدراسية لخمس سنوات (2018)', 'filename' => 'msa-university-engineering-mse-five-year-plan-2018.pdf', 'url' => 'https://docs.google.com/file/d/1EebLV3MSL83BVlm4ZwskwpcM7dnR8ZbD/preview?pli=1'],
                    ['label_en' => 'MSE Student Handbook (2026–2027)', 'label_ar' => 'دليل الطالب المحدث (2026–2027)', 'filename' => 'MSE student handbook 2026- 2027 New Curriculum modified with Advisor.pdf', 'url' => 'https://drive.google.com/file/d/1rLoDfh3uRIXsQwKeuTOG42Hwxdl-gzrf/preview'],
                    ['label_en' => 'MSE Program Educational Objectives', 'label_ar' => 'الأهداف التعليمية للبرنامج', 'filename' => 'MSE-Program-Educational-Objectives.pdf', 'url' => 'https://drive.google.com/file/d/1tPATT3DJvTLT2QQ1t17lZlOa3I9pgnq-/preview'],
                    ['label_en' => 'MSE Program Student Outcomes', 'label_ar' => 'مخرجات التعلم لطلاب البرنامج', 'filename' => 'MSE-Programs-Students-Outcomes.pdf', 'url' => 'https://drive.google.com/file/d/18rJv0ZEr4fKl3HvBcWAtxFaMhmolVUYY/preview'],
                ],
            ],
        ];

        $faculty->update([
            'name_en' => 'Faculty of Engineering',
            'name_ar' => 'كلية الهندسة',
            'short_name_en' => 'Engineering',
            'short_name_ar' => 'الهندسة',
            'description_en' => 'The faculty develops creative engineering thinking, mathematical and scientific foundations, computing and teamwork skills, and awareness of technology’s social implications, using practical learning, projects and laboratories.',
            'description_ar' => 'تهدف الكلية إلى إعداد مهندسين قادرين على التفكير الإبداعي وحل المشكلات، بفهم متين للرياضيات والعلوم والهندسة والحوسبة والعمل الجماعي، مع ربط المعرفة النظرية بالتطبيقات والمشروعات والمعامل وأثر التكنولوجيا في المجتمع.',
            'logo_path' => 'images/branding/faculties/engineering.png',
            'favicon_path' => 'images/branding/faculties/engineering.png',
            'primary_color' => '#062B4B',
            'secondary_color' => '#DCA127',
            'email' => 'info@msa.edu.eg',
            'phone' => '16672 / 38371113 / 38371115',
            'address_en' => '26th of July Mehwar Intersection with Wahat Road, 6th of October City, Egypt (Postal Code 12451)',
            'address_ar' => 'تقاطع محور 26 يوليو مع طريق الواحات، مدينة السادس من أكتوبر، مصر (الرمز البريدي 12451)',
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
                'apply_url' => 'https://newcomers.msa.edu.eg/',
                'uk_partner_en' => 'University of Greenwich Validation · RIBA Part 1 (ASE) · NAQAAE',
                'uk_partner_ar' => 'اعتماد جامعة جرينتش · RIBA Part 1 (العمارة) · NAQAAE',
                'vision_en' => 'National accreditation, international validation and stronger subject-level global standing.',
                'vision_ar' => 'الاعتماد القومي والاعتراف الدولي والارتقاء بمكانة البرامج وفق معايير التصنيف العالمي.',
                'mission_en' => 'Modern engineering education with a British academic partner, entrepreneurship and labour-market readiness, professional and management skills, applied research, community engagement and environmental development.',
                'mission_ar' => 'تقديم تعليم هندسي حديث بالتعاون مع شريك بريطاني وتأهيل الخريجين لسوق العمل وريادة الأعمال، وتنمية مهاراتهم المهنية والإدارية ودعم البحث التطبيقي وخدمة المجتمع والبيئة.',
                'values' => [
                    ['en' => 'Justice & Non-Discrimination', 'ar' => 'العدالة وعدم التمييز'],
                    ['en' => 'Quality & Excellence', 'ar' => 'الجودة والتميز'],
                    ['en' => 'Integrity & Honesty', 'ar' => 'النزاهة والأمانة'],
                    ['en' => 'Intellectual Freedom', 'ar' => 'الحرية الفكرية'],
                    ['en' => 'Transparency', 'ar' => 'الشفافية'],
                    ['en' => 'Creativity', 'ar' => 'الإبداع'],
                    ['en' => 'Respect & Acceptance of Others', 'ar' => 'احترام الآخر وتقبله'],
                ],
                'strategic_goals' => [
                    ['en' => 'Fulfill local and international accreditation requirements', 'ar' => 'استيفاء متطلبات الاعتماد المحلي والدولي'],
                    ['en' => 'Advance educational services and academic delivery', 'ar' => 'تطوير الخدمات التعليمية'],
                    ['en' => 'Keep pace with global developments in scientific research', 'ar' => 'مواكبة التطورات العالمية في البحث العلمي'],
                    ['en' => 'Strengthen community engagement and environmental service', 'ar' => 'تعزيز المشاركة المجتمعية'],
                    ['en' => 'Enhance institutional agility and resilience', 'ar' => 'تعزيز المرونة المؤسسية'],
                    ['en' => 'Provide a rich and diverse university life', 'ar' => 'توفير حياة جامعية ثرية ومتنوعة'],
                ],
                'leadership' => [
                    'image' => 'images/faculties/official/eng-dean-nahed-sobhi.webp',
                    'name_en' => 'Prof. Dr. Nahed Sobhi',
                    'name_ar' => 'أ.د. ناهد صبحي',
                    'role_en' => 'Dean, Faculty of Engineering — MSA University',
                    'role_ar' => 'عميدة كلية الهندسة — جامعة أكتوبر للعلوم الحديثة والآداب (MSA)',
                    'welcome_en' => 'Welcoming new students to engineering programs that unite theoretical foundations, applied technical skills, modern technology, and independent learning—supported by lectures, laboratories, seminars, field visits, digital resources, and library collections preparing students for their graduation capstone.',
                    'welcome_ar' => 'ترحب العميدة بالطلاب الجدد، وتوضح أن البرامج تجمع الأساس النظري والمهارات التطبيقية والتكنولوجيا والتعلم المستقل، مع الاستفادة من المحاضرات والمعامل والندوات والرحلات والمصادر الرقمية والمكتبية استعدادًا لمشروع التخرج.',
                ],
                'department_portraits' => [
                    'ASE' => 'images/faculties/official/eng-head-maysa-omar.webp',
                    'CES' => 'images/faculties/official/eng-head-emad-helal.webp',
                    'ECE' => 'images/faculties/official/eng-head-ahmed-diaa.webp',
                    'ISE' => 'images/faculties/official/eng-head-mohamed-elsaed.webp',
                    'MSE' => 'images/faculties/official/eng-head-mostafa-zaki.webp',
                ],
                'stats' => [
                    ['value' => '6', 'label_en' => 'B.Sc. Engineering Programs', 'label_ar' => 'برامج بكالوريوس هندسية'],
                    ['value' => '7', 'label_en' => 'Academic Departments', 'label_ar' => 'أقسام علمية بالكلية'],
                    ['value' => '5', 'label_en' => 'Nominal Study Years (Prep + 4)', 'label_ar' => 'سنوات دراسية (إعدادي + 4)'],
                    ['value' => '3', 'label_en' => 'Postgraduate Arch. Pathways', 'label_ar' => 'مسارات دراسات عليا (عمارة)'],
                ],
                'journey' => [
                    ['yr' => '01', 'title_en' => 'Shared Basic Engineering Sciences Year', 'title_ar' => 'السنة التأسيسية للعلوم الهندسية الأساسية', 'desc_en' => 'Shared first year covering engineering mathematics, physics, modern physics, chemistry, mechanics, engineering graphics, workshops, and IT.', 'desc_ar' => 'سنة أولى مشتركة تغطي الرياضيات الهندسية والفيزياء والفيزياء الحديثة والكيمياء والميكانيكا والرسم الهندسي والورش وتقنية المعلومات.'],
                    ['yr' => '02', 'title_en' => 'Six Specialized Engineering Programs', 'title_ar' => 'التخصص في أحد البرامج الستة', 'desc_en' => 'Advance into Architectural (ASE), Civil (CES), Computer Systems (CSE), Electrical Communication & Electronics (ECE), Industrial (ISE), or Mechatronics Systems (MSE).', 'desc_ar' => 'الالتحاق بأحد البرامج الستة: النظم المعمارية، النظم المدنية، نظم الحاسب، الاتصالات والإلكترونيات، النظم الصناعية، أو نظم الميكاترونكس.'],
                    ['yr' => '03', 'title_en' => 'Laboratories, Studios & Applied Projects', 'title_ar' => 'المعامل واستوديوهات التصميم والمشروعات', 'desc_en' => 'Link classroom theory with practical laboratory experiments, seminars, technical software, and structured design coursework across Fall and Spring semesters.', 'desc_ar' => 'ربط المعرفة النظرية بالتجارب المعملية العملية والندوات والبرمجيات الهندسية ومقررات التصميم خلال فصلي الخريف والربيع.'],
                    ['yr' => '04', 'title_en' => 'Elective Tracks, Research & Industry Exposure', 'title_ar' => 'المسارات الاختيارية والبحث العلمي والاحتكاك الصناعي', 'desc_en' => 'Pursue specialized elective tracks, participate in the Outstanding Hub research initiative, attend guest industry sessions, and engage in field visits.', 'desc_ar' => 'دراسة المسارات الاختيارية المتخصصة والمشاركة في مبادرة Outstanding Hub للبحث العلمي وندوات الخبراء والرحلات العلمية.'],
                    ['yr' => '05', 'title_en' => 'Capstone Graduation Project & Dual Recognition', 'title_ar' => 'مشروع التخرج والاعتماد المصري والبريطاني', 'desc_en' => 'Complete an evaluated graduation project leading to an MSA B.Sc. approved by the Supreme Council of Universities alongside University of Greenwich validation.', 'desc_ar' => 'إنجاز ومناقشة مشروع التخرج لنيل شهادة البكالوريوس المعتمدة من المجلس الأعلى للجامعات المصرية مع اعتماد جامعة جرينتش البريطانية.'],
                ],
                'journey_images' => [
                    'images/faculties/official/eng-gse.webp',
                    'images/faculties/official/eng-ase.webp',
                    'images/faculties/official/eng-cse.webp',
                    'images/faculties/official/eng-ise.webp',
                    'images/faculties/engineering-expo.webp',
                ],
                'lab_showcase_image' => 'images/faculties/engineering-studio.webp',
                'story_image' => 'images/faculties/official/msa-greenwich-graduates.webp',
                'news_images' => [
                    'images/faculties/official/eng-ces.webp',
                    'images/faculties/official/eng-cse.webp',
                    'images/faculties/official/eng-ase.webp',
                    'images/faculties/engineering-expo.webp',
                ],
                'gallery_images' => [
                    'images/faculties/engineering-studio.webp',
                    'images/faculties/official/eng-ise.webp',
                    'images/faculties/official/eng-mse.webp',
                    'images/faculties/engineering-expo.webp',
                ],
                'certificates' => [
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
                ],
                'program_metadata' => $programMetadata,
                'admission_certificates' => [
                    [
                        'name_en' => 'Egyptian Thanaweya Amma',
                        'name_ar' => 'الثانوية العامة المصرية',
                        'summary_en' => 'Scientific Mathematics branch only.',
                        'summary_ar' => 'شعبة علمي رياضة فقط.',
                    ],
                    [
                        'name_en' => 'IGCSE / GCSE',
                        'name_ar' => 'الشهادة البريطانية IGCSE',
                        'summary_en' => '9 subjects within max 4 years (min O-Level C, min AS/AL D): English/Literature, Math, AS/AL Math, Chemistry, Physics + 4 additional subjects.',
                        'summary_ar' => '9 مواد بحد أقصى 4 سنوات (حد أدنى C للمستوى العادي وD لـ AS/AL): الإنجليزية، الرياضيات، رياضيات AS/AL، الكيمياء، الفيزياء + 4 مواد إضافية.',
                    ],
                    [
                        'name_en' => 'American Diploma',
                        'name_ar' => 'الدبلومة الأمريكية',
                        'summary_en' => '8 published subjects (min 4 Grade 12, max 2 Grade 10) including English, Math, Advanced Math/approved 2nd test, Chemistry & Physics; verify current SAT/EST/ACT scores with Admissions.',
                        'summary_ar' => '8 مواد دراسية (4 على الأقل في الصف 12 وحد أقصى مادتان في الصف 10) تشمل الإنجليزية والرياضيات والرياضيات المتقدمة والكيمياء والفيزياء؛ تُراجع شروط SAT/EST/ACT السارية مع مكتب القبول.',
                    ],
                    [
                        'name_en' => 'Canadian Diploma',
                        'name_ar' => 'الدبلومة الكندية',
                        'summary_en' => '8 published subjects (min 5 Grade 12, max 3 Grade 11, min 1 credit/subject) including English, Math, Advanced Math, Chemistry, and Physics.',
                        'summary_ar' => '8 مواد (5 على الأقل في الصف 12 وحد أقصى 3 في الصف 11) تشمل الإنجليزية والرياضيات والرياضيات المتقدمة والكيمياء والفيزياء.',
                    ],
                    [
                        'name_en' => 'International Baccalaureate (IB)',
                        'name_ar' => 'البكالوريا الدولية IB',
                        'summary_en' => '6 subjects (3 HL + 3 SL), minimum 24/45, TOK, Extended Essay, English/Literature, HL Math, HL Physics + 3 other subjects.',
                        'summary_ar' => '6 مواد (3 مستوى رفيع + 3 قياسي) بحد أدنى 24/45 مع TOK والمقال الممتد والإنجليزية ورياضيات HL وفيزياء HL + 3 مواد أخرى.',
                    ],
                    [
                        'name_en' => 'Abitur',
                        'name_ar' => 'الأبيتور الألماني Abitur',
                        'summary_en' => '7 subjects including English/Literature, Math, Chemistry, and Physics (at most one science from Grade 10).',
                        'summary_ar' => '7 مواد تشمل الإنجليزية والرياضيات والكيمياء والفيزياء (بحد أقصى مادة علمية واحدة من الصف العاشر).',
                    ],
                    [
                        'name_en' => 'French Baccalauréat',
                        'name_ar' => 'البكالوريا الفرنسية',
                        'summary_en' => '7 subjects, minimum score 10, scientific stream with Year 12 mathematics and Physics-Chemistry in Year 11 or 12.',
                        'summary_ar' => '7 مواد بحد أدنى 10، شعبة علمية مع رياضيات الصف الثاني عشر والفيزياء والكيمياء في الصف 11 أو 12.',
                    ],
                    [
                        'name_en' => 'Other Foreign & Arab Certificates',
                        'name_ar' => 'الشهادات العربية والأجنبية الأخرى',
                        'summary_en' => 'Evaluated individually by the MSA Admissions Office under Egyptian Ministry of Higher Education regulations.',
                        'summary_ar' => 'تُقيّم كل شهادة بشكل فردي عبر مكتب القبول وفق لوائح وزارة التعليم العالي المصرية.',
                    ],
                ],
                'research_resources' => [
                    'journal' => [
                        'name_en' => 'MSA Engineering Journal',
                        'name_ar' => 'مجلة كلية الهندسة بجامعة MSA',
                        'url' => 'https://msaeng.journals.ekb.eg/',
                        'desc_en' => 'Official scholarly engineering journal hosted on the Egyptian Knowledge Bank (EKB) platform.',
                        'desc_ar' => 'الدورية العلمية الرسمية لكلية الهندسة المستضافة على منصة بنك المعرفة المصري (EKB).',
                    ],
                    'staff_directory' => [
                        'url' => 'https://apex.msa.edu.eg/ords/msa_ws/r/staff-active-directory/staff-directory?p6_faculty=Engineering',
                        'label_en' => 'Official MSA Engineering Staff Directory',
                        'label_ar' => 'الدليل الرسمي لأعضاء هيئة التدريس بكلية الهندسة',
                    ],
                    'outstanding_hub' => [
                        'image' => 'images/faculties/official/eng-outstanding-hub.webp',
                        'title_en' => 'Engineering Outstanding Hub',
                        'title_ar' => 'مبادرة Outstanding Hub للبحث الطلابي',
                        'summary_en' => 'A faculty-supervised initiative encouraging engineering students to engage in scientific research, creativity, research planning and execution, and science communication.',
                        'summary_ar' => 'مبادرة لتشجيع طلاب التخصصات الهندسية على البحث العلمي والإبداع والمشاركة البحثية بإشراف أعضاء هيئة التدريس، مع محورين هما تخطيط وتنفيذ البحث وتبسيط العلوم.',
                        'leaders_en' => 'Prof. Maysa Omar (Committee Head) · Assoc. Prof. Ghada Abdelhady (Hub Head)',
                        'leaders_ar' => 'أ.د. مايسة عمر (رئيس اللجنة) · أ.م.د. غادة عبد الهادي (رئيس المبادرة)',
                        'booklet_url' => 'https://docs.google.com/file/d/11E5jws7KcEWMe5YKnMlxaHDwH36lrecV/preview?pli=1',
                    ],
                    'achievement_books' => [
                        ['year' => '2024/2025', 'label_en' => 'Faculty of Engineering Achievement Book (2024–2025)', 'label_ar' => 'كتاب إنجازات كلية الهندسة (2024–2025)', 'url' => 'https://drive.google.com/file/d/1o9OYDjzzCT2Ha5N0ttrtOOLQW4hEQjQF/preview'],
                        ['year' => '2023/2024', 'label_en' => 'Faculty of Engineering Achievement Book (2023–2024)', 'label_ar' => 'كتاب إنجازات كلية الهندسة (2023–2024)', 'url' => 'https://drive.google.com/file/d/1ET4bgf4aW4A4JPTshLJbnNRbt4OgMVFc/preview'],
                        ['year' => '2022/2023', 'label_en' => 'Faculty of Engineering Achievement Book (2022–2023)', 'label_ar' => 'كتاب إنجازات كلية الهندسة (2022–2023)', 'url' => 'https://docs.google.com/file/d/1Pgw8WiVceteTvPW8i1LdopfJ2wth74Z-/preview'],
                        ['year' => '2016/2017', 'label_en' => 'Engineering Graduation Projects Archive (2016–2017)', 'label_ar' => 'أرشيف مشروعات التخرج الهندسية (2016–2017)', 'url' => 'https://docs.google.com/file/d/0B_Qp18YQRbidVFRJcHVJOFdXOEk/preview?resourcekey=0-bEopgj9vpwWIIYLwZhPa2Q'],
                    ],
                ],
            ],
        ]);

        // Clean legacy placeholder / unverified demo records on Engineering
        Department::query()->where('faculty_id', $faculty->id)->where('slug_en', 'core-studies')->forceDelete();
        AcademicProgram::query()->where('faculty_id', $faculty->id)->where('slug_en', 'bachelor-honours')->forceDelete();
        Facility::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', [
            'robotics-mechatronics-lab',
            'architectural-bim-studio',
            'structural-materials-lab',
            'embedded-vlsi-lab',
        ])->forceDelete();
        Accreditation::query()->where('faculty_id', $faculty->id)->whereIn('certificate_number', [
            'UOG-UK-ENG-2026',
            'SCU-EES-ENG-2026',
            'NAQAAE-ENG-2026',
        ])->forceDelete();
        News::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', [
            'msa-engineering-greenwich-capstone-2026',
            'mechatronics-team-wins-regional-robotics',
            'architectural-studio-sustainable-cairo',
        ])->forceDelete();
        Event::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', [
            'engineering-capstone-exhibition-2026',
            'bim-sustainable-cities-symposium',
        ])->forceDelete();
        Research::query()->where('faculty_id', $faculty->id)->whereIn('slug_en', [
            'ai-predictive-maintenance-microgrids',
            'low-carbon-geopolymer-concrete',
        ])->forceDelete();
        Faq::query()->where('faculty_id', $faculty->id)->forceDelete();

        // 1. ALL 7 OFFICIAL ENGINEERING DEPARTMENTS (BASIC + 6 Specialized Majors)
        $departmentsData = [
            [
                'code' => 'BASIC',
                'slug' => 'basic-engineering-sciences',
                'dept_en' => 'Basic Engineering Sciences',
                'dept_ar' => 'العلوم الهندسية الأساسية',
                'head_en' => null,
                'head_ar' => null,
                'summary_en' => 'Delivers the shared foundational first year across engineering mathematics, physics, modern physics, chemistry, mechanics, engineering graphics, workshop practice, and IT.',
                'summary_ar' => 'يقدم السنة الأولى المشتركة للعلوم الهندسية الأساسية وتشمل الرياضيات الهندسية والفيزياء والفيزياء الحديثة والكيمياء والميكانيكا والرسم الهندسي والورش وتقنية المعلومات.',
            ],
            [
                'code' => 'ASE',
                'slug' => 'architectural-systems-engineering',
                'dept_en' => 'Architectural Systems Engineering',
                'dept_ar' => 'هندسة النظم المعمارية',
                'head_en' => 'Prof. Dr. Maysa Omar',
                'head_ar' => 'أ.د. مايسة عمر',
                'summary_en' => 'Multidisciplinary architectural study combining creative design, technical and environmental knowledge, sustainable development, and professional project practice.',
                'summary_ar' => 'برنامج يجمع التصميم المعماري والإبداع والمعرفة التقنية والبيئية والاستدامة والتطبيق المهني للمشروعات.',
            ],
            [
                'code' => 'CES',
                'slug' => 'civil-engineering-systems',
                'dept_en' => 'Civil Engineering Systems',
                'dept_ar' => 'هندسة النظم المدنية',
                'head_en' => 'Assoc. Prof. Emad Helal',
                'head_ar' => 'أ.م.د. عماد هلال',
                'summary_en' => 'Civil engineering study emphasizing infrastructure solutions, structural design, project resources, risk and safety, with elective specialisation in structures or construction management.',
                'summary_ar' => 'دراسة الهندسة المدنية مع التركيز على البنية التحتية والتصميم الإنشائي وإدارة موارد المشروعات والمخاطر والسلامة، وإتاحة التخصص في الإنشاءات أو إدارة التشييد.',
            ],
            [
                'code' => 'CSE',
                'slug' => 'computer-systems-engineering',
                'dept_en' => 'Computer Systems Engineering',
                'dept_ar' => 'هندسة نظم الحاسب',
                'head_en' => 'Dr. Samer Ibrahim Mohamed, FHEA, PMP, ITIL',
                'head_ar' => 'د. سامر إبراهيم محمد (FHEA, PMP, ITIL)',
                'summary_en' => 'Design, implementation and maintenance of computing hardware, software and controlled systems. The program combines computer engineering fundamentals and applications including AI, IoT and cloud computing.',
                'summary_ar' => 'دراسة تصميم وتنفيذ وصيانة أنظمة الحاسب المادية والبرمجية وأنظمة التحكم، مع تطبيقات الذكاء الاصطناعي وإنترنت الأشياء والحوسبة السحابية.',
            ],
            [
                'code' => 'ECE',
                'slug' => 'electrical-communication-electronics-engineering',
                'dept_en' => 'Electrical Communication & Electronics Systems Engineering',
                'dept_ar' => 'هندسة نظم الاتصالات والإلكترونيات',
                'head_en' => 'Dr. Ahmed Mohamed Diaa Eldeen',
                'head_ar' => 'د. أحمد محمد ضياء الدين',
                'summary_en' => 'Electrical communications and electronic systems, covering design and applications with options in communications and electronics.',
                'summary_ar' => 'دراسة نظم الاتصالات والإلكترونيات وتطبيقاتها وتصميمها، مع مسارات فرعية في الاتصالات والإلكترونيات.',
            ],
            [
                'code' => 'ISE',
                'slug' => 'industrial-systems-engineering',
                'dept_en' => 'Industrial Systems Engineering',
                'dept_ar' => 'هندسة النظم الصناعية',
                'head_en' => 'Dr. Mohamed Elsaed Hassan (Program Leader)',
                'head_ar' => 'د. محمد السعيد حسن (قائد البرنامج)',
                'summary_en' => 'Integrated industrial systems design and improvement, bringing together people, materials, equipment, technology and information across manufacturing and management tracks.',
                'summary_ar' => 'تصميم وتحسين النظم الصناعية المتكاملة التي تجمع الموارد البشرية والمعدات والخامات والتكنولوجيا والمعلومات، مع مساري التصنيع والإدارة الهندسية.',
            ],
            [
                'code' => 'MSE',
                'slug' => 'mechatronics-systems-engineering',
                'dept_en' => 'Mechatronics Systems Engineering',
                'dept_ar' => 'هندسة نظم الميكاترونكس',
                'head_en' => 'Prof. Mostafa Zaki',
                'head_ar' => 'أ.د. مصطفى زكي',
                'summary_en' => 'Mechanical, electrical, electronic and computing engineering combined through robotics, sensors, actuators, control, and design projects.',
                'summary_ar' => 'تكامل الهندسة الميكانيكية والكهربائية والإلكترونية والحوسبة في الروبوتات والمستشعرات والمحركات وأنظمة التحكم والتصميم التطبيقي.',
            ],
        ];

        $departmentsByCode = [];
        foreach ($departmentsData as $idx => $d) {
            $dept = Department::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $d['slug']],
                [
                    'code' => $d['code'],
                    'name_en' => $d['dept_en'],
                    'name_ar' => $d['dept_ar'],
                    'slug_ar' => $d['slug'].'-ar',
                    'description_en' => '<p>'.$d['summary_en'].'</p>',
                    'description_ar' => '<p>'.$d['summary_ar'].'</p>',
                    'head_name_en' => $d['head_en'],
                    'head_name_ar' => $d['head_ar'],
                    'email' => 'info@msa.edu.eg',
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
            $departmentsByCode[$d['code']] = $dept;
        }

        // 2. SIX OFFICIAL UNDERGRADUATE B.SC. PROGRAMS (EXACT REPORTED CREDITS)
        $undergradPrograms = [
            [
                'code' => 'ASE',
                'slug' => 'bsc-architectural-systems-engineering',
                'name_en' => 'B.Sc. in Architectural Systems Engineering',
                'name_ar' => 'بكالوريوس في هندسة النظم المعمارية',
                'credits' => 168,
                'summary_en' => 'Multidisciplinary architectural study combining creative design, technical and environmental knowledge, sustainable development, and professional project practice.',
                'summary_ar' => 'برنامج يجمع التصميم المعماري والإبداع والمعرفة التقنية والبيئية والاستدامة والتطبيق المهني للمشروعات.',
                'overview_en' => '<p>The Architectural Systems Engineering (ASE) program combines creative studio design with technical, structural, environmental, and construction management foundations across a shared engineering first year and four specialized years (168 reported credit hours).</p><p>The B.Sc. Architectural Engineering program achieved unconditional RIBA Part 1 validation from the Royal Institute of British Architects (announced 16 December 2026), alongside dual-degree recognition through the University of Greenwich validation arrangement.</p>',
                'overview_ar' => '<p>يجمع برنامج هندسة النظم المعمارية (ASE) بين الإبداع في التصميم المعماري والأسس الإنشائية والبيئية وإدارة التشييد عبر سنة أولى هندسية مشتركة وأربع سنوات تخصصية (168 ساعة معتمدة وفق المنشور بالموقع الرسمي).</p><p>حقق البرنامج اعتماد المرحلة الأولى غير المشروط (RIBA Part 1) من المعهد الملكي للمعماريين البريطانيين (أُعلن في 16 ديسمبر 2026)، إلى جانب ترتيبات الاعتماد المزدوج مع جامعة جرينتش البريطانية.</p>',
                'careers_en' => "Architectural designer\nCAD and construction documentation specialist\nSite engineer\nConstruction management\nUrban or interior design",
                'careers_ar' => "مصمم معماري\nأخصائي توثيق معماري ورسومات تنفيذية CAD\nمهندس موقع\nإدارة مشروعات التشييد\nالتصميم العمراني والداخلي",
            ],
            [
                'code' => 'CES',
                'slug' => 'bsc-civil-engineering-systems',
                'name_en' => 'B.Sc. in Civil Engineering Systems',
                'name_ar' => 'بكالوريوس في هندسة النظم المدنية',
                'credits' => 165,
                'summary_en' => 'Civil engineering study emphasizing infrastructure solutions, structural design, project resources, risk and safety, with elective specialisation in structures or construction management.',
                'summary_ar' => 'دراسة الهندسة المدنية مع التركيز على البنية التحتية والتصميم الإنشائي وإدارة موارد المشروعات والمخاطر والسلامة، وإتاحة التخصص في الإنشاءات أو إدارة التشييد.',
                'overview_en' => '<p>Civil Engineering Systems (CES) prepares engineers to design, analyze, and manage resilient structures and civil infrastructure across 165 reported credit hours, with elective specialization pathways in Structural Engineering or Construction Management.</p><p>Curriculum spans construction materials, surveying, structural analysis, soil mechanics and foundations, concrete and steel design, bridges and prestressed concrete, water and wastewater, highways, BIM, quality control, and bids and contracts.</p>',
                'overview_ar' => '<p>يؤهل برنامج هندسة النظم المدنية (CES) المهندسين لتصميم وتحليل وإدارة المنشآت والبنية التحتية خلال 165 ساعة معتمدة وفق المنشور رسميًا، مع إتاحة التخصص الاختياري في الهندسة الإنشائية أو إدارة التشييد.</p><p>تغطي الدراسة مواد التشييد والمساحة والتحليل الإنشائي وميكانيكا التربة والأساسات وتصميم الخرسانة والصلب والكباري والخرسانة سابقة الإجهاد والمياه والصرف والطرق وBIM وإدارة المشروعات والعقود والمناقصات.</p>',
                'careers_en' => "Structural engineering\nConstruction management\nInfrastructure and highways engineering\nProject planning, bids, and quality control",
                'careers_ar' => "الهندسة الإنشائية وتصميم المنشآت\nإدارة مشروعات التشييد\nهندسة البنية التحتية والطرق\nتخطيط المشروعات وضبط الجودة والعقود",
            ],
            [
                'code' => 'CSE',
                'slug' => 'bsc-computer-systems-engineering',
                'name_en' => 'B.Sc. in Computer Systems Engineering',
                'name_ar' => 'بكالوريوس في هندسة نظم الحاسب',
                'credits' => 168,
                'summary_en' => 'Design, implementation and maintenance of computing hardware, software and controlled systems, combining computer engineering fundamentals with AI, IoT and cloud computing.',
                'summary_ar' => 'دراسة تصميم وتنفيذ وصيانة أنظمة الحاسب المادية والبرمجية وأنظمة التحكم، مع تطبيقات الذكاء الاصطناعي وإنترنت الأشياء والحوسبة السحابية.',
                'overview_en' => '<p>Computer Systems Engineering (CSE) integrates hardware architecture, embedded systems, software engineering, and intelligent computing across 168 reported credit hours.</p><p>Students benefit from project-based learning, industry engagement, and four dedicated senior elective tracks: Multimedia & Computer Graphics, Distributed & Mobile Computing, Data Science, and Artificial Intelligence.</p>',
                'overview_ar' => '<p>يدمج برنامج هندسة نظم الحاسب (CSE) بين معمارية الحاسبات والأنظمة المدمجة وهندسة البرمجيات والحوسبة الذكية خلال 168 ساعة معتمدة وفق المنشور رسميًا.</p><p>يتميز البرنامج بالتعلم القائم على المشروعات والتعاون الصناعي وأربعة مسارات اختيارية متخصصة: الوسائط المتعددة والرسوميات، الحوسبة الموزعة والمحمولة، علوم البيانات، والذكاء الاصطناعي.</p>',
                'careers_en' => "Embedded systems and hardware-software co-design\nArtificial intelligence and data science engineering\nCloud, IoT, and distributed systems engineering\nCybersecurity and network engineering",
                'careers_ar' => "هندسة الأنظمة المدمجة والتصميم المتكامل للبرمجيات والعتاد\nهندسة الذكاء الاصطناعي وعلوم البيانات\nالحوسبة السحابية وإنترنت الأشياء والأنظمة الموزعة\nالأمن السيبراني وهندسة الشبكات",
            ],
            [
                'code' => 'ECE',
                'slug' => 'bsc-electrical-communication-electronics-engineering',
                'name_en' => 'B.Sc. in Electrical Communication & Electronics Systems Engineering',
                'name_ar' => 'بكالوريوس في هندسة نظم الاتصالات والإلكترونيات',
                'credits' => 168,
                'summary_en' => 'Electrical communications and electronic systems, covering design and applications with specialized options in communications and electronics.',
                'summary_ar' => 'دراسة نظم الاتصالات والإلكترونيات وتطبيقاتها وتصميمها، مع مسارات فرعية في الاتصالات والإلكترونيات.',
                'overview_en' => '<p>Electrical Communication and Electronics Systems Engineering (ECE) builds deep expertise across circuit analysis, digital logic, electronic devices, electromagnetics, signal processing, communication systems, microwave engineering, antenna design, VLSI, fiber optics, lasers, and embedded systems across 168 reported credit hours.</p>',
                'overview_ar' => '<p>يبني برنامج هندسة نظم الاتصالات والإلكترونيات (ECE) خبرة متكاملة في تحليل الدوائر والمنطق الرقمي والنبائط الإلكترونية والكهرومغناطيسية ومعالجة الإشارات ونظم الاتصالات والموجات الدقيقة والهوائيات وVLSI والألياف الضوئية والليزر والأنظمة المدمجة خلال 168 ساعة معتمدة.</p>',
                'careers_en' => "Communications systems engineering\nElectronics and VLSI circuit design\nRF, antenna, and optical fiber engineering\nEmbedded systems and automatic control",
                'careers_ar' => "هندسة نظم الاتصالات والشبكات\nهندسة الإلكترونيات وتصميم الدوائر المتكاملة VLSI\nهندسة الهوائيات والموجات الدقيقة والألياف الضوئية\nالأنظمة المدمجة والتحكم الآلي",
            ],
            [
                'code' => 'ISE',
                'slug' => 'bsc-industrial-systems-engineering',
                'name_en' => 'B.Sc. in Industrial Systems Engineering',
                'name_ar' => 'بكالوريوس في هندسة النظم الصناعية',
                'credits' => 168,
                'summary_en' => 'Integrated industrial systems design and improvement, bringing together people, materials, equipment, technology and information across manufacturing and management tracks.',
                'summary_ar' => 'تصميم وتحسين النظم الصناعية المتكاملة التي تجمع الموارد البشرية والمعدات والخامات والتكنولوجيا والمعلومات، مع مساري التصنيع والإدارة الهندسية.',
                'overview_en' => '<p>Industrial Systems Engineering (ISE) equips graduates to optimize integrated industrial, production, and service systems across 168 reported credit hours, featuring dedicated manufacturing and engineering management tracks.</p><p>Core topics include manufacturing, product design, CAD/CAM and CNC, operations research, quality management, production and facilities planning, maintenance, Lean Six Sigma, simulation, project management, and robotics.</p>',
                'overview_ar' => '<p>يؤهل برنامج هندسة النظم الصناعية (ISE) الخريجين لتطوير وتحسين النظم الصناعية والإنتاجية والخدمية خلال 168 ساعة معتمدة، مع مساري التصنيع والإدارة الهندسية.</p><p>تشمل موضوعات الدراسة التصنيع وتصميم المنتجات وCAD/CAM وCNC وبحوث العمليات وإدارة الجودة وتخطيط الإنتاج والمصانع والصيانة وLean Six Sigma والمحاكاة وإدارة المشروعات والروبوتات.</p>',
                'careers_en' => "Industrial systems engineer\nProduction and manufacturing engineer\nIndustrial and operations management\nQuality assurance and Lean Six Sigma specialist",
                'careers_ar' => "مهندس نظم صناعية\nمهندس إنتاج وتصنيع\nالإدارة الصناعية والعمليات\nإدارة الجودة وتطبيقات Lean Six Sigma",
            ],
            [
                'code' => 'MSE',
                'slug' => 'bsc-mechatronics-systems-engineering',
                'name_en' => 'B.Sc. in Mechatronics Systems Engineering',
                'name_ar' => 'بكالوريوس في هندسة نظم الميكاترونكس',
                'credits' => 168,
                'summary_en' => 'Mechanical, electrical, electronic and computing engineering combined through robotics, sensors, actuators, control, and design projects.',
                'summary_ar' => 'تكامل الهندسة الميكانيكية والكهربائية والإلكترونية والحوسبة في الروبوتات والمستشعرات والمحركات وأنظمة التحكم والتصميم التطبيقي.',
                'overview_en' => '<p>Mechatronics Systems Engineering (MSE) unifies mechanical design, electronics, microcontrollers, sensors, actuators, signal processing, control systems, robotics, industrial automation, CAD/CAM, embedded systems, and renewable energy across 168 reported credit hours.</p>',
                'overview_ar' => '<p>يجمع برنامج هندسة نظم الميكاترونكس (MSE) بين التصميم الميكانيكي والإلكترونيات والمتحكمات الدقيقة والمستشعرات والمحركات ومعالجة الإشارات وأنظمة التحكم والروبوتات والأتمتة الصناعية وCAD/CAM والأنظمة المدمجة والطاقة المتجددة خلال 168 ساعة معتمدة.</p>',
                'careers_en' => "Robotics engineering\nSmart manufacturing systems\nIndustrial automation and control\nAsset and maintenance management",
                'careers_ar' => "هندسة الروبوتات\nالتصنيع الذكي\nالأتمتة الصناعية وأنظمة التحكم\nإدارة الأصول والصيانة الهندسية",
            ],
        ];

        $sharedAdmissionEn = "Egyptian Thanaweya Amma (Scientific Mathematics branch only), IGCSE (9 subjects incl. AS/AL Math, Chemistry & Physics), American Diploma, Canadian Diploma, IB (HL Math & HL Physics, min 24/45), Abitur, French Baccalauréat, or equivalent certificate evaluated by Admissions under Egyptian Higher Education regulations.\nNote: Verify current cohort intake rules and study-plan duration with the MSA Admission Office.";
        $sharedAdmissionAr = "الثانوية العامة المصرية (شعبة علمي رياضة فقط)، أو الشهادات المعادلة (IGCSE / الدبلومة الأمريكية / الكندية / البكالوريا الدولية IB / الأبيتور / البكالوريا الفرنسية) وفق ضوابط مكتب القبول ولوائح وزارة التعليم العالي المصرية.\nملحوظة: يُرجى مراجعة شروط الدفعة الحالية وعدد الساعات المعتمدة المقررة مع مكتب القبول بالجامعة.";

        foreach ($undergradPrograms as $idx => $p) {
            AcademicProgram::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $p['slug']],
                [
                    'department_id' => $departmentsByCode[$p['code']]->id,
                    'code' => $p['code'],
                    'degree_type' => 'bachelor',
                    'name_en' => $p['name_en'],
                    'name_ar' => $p['name_ar'],
                    'slug_ar' => $p['slug'].'-ar',
                    'summary_en' => $p['summary_en'],
                    'summary_ar' => $p['summary_ar'],
                    'overview_en' => $p['overview_en'],
                    'overview_ar' => $p['overview_ar'],
                    'admission_requirements_en' => $sharedAdmissionEn,
                    'admission_requirements_ar' => $sharedAdmissionAr,
                    'career_opportunities_en' => $p['careers_en'],
                    'career_opportunities_ar' => $p['careers_ar'],
                    'duration_years' => 5,
                    'credit_hours' => $p['credits'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 3. POSTGRADUATE ARCHITECTURAL SUSTAINABLE DESIGN PATHWAYS (EXACT FROM JSON)
        $postgradPrograms = [
            [
                'code' => 'FDES',
                'degree_type' => 'diploma',
                'slug' => 'fdes-sustainable-architecture-design',
                'name_en' => 'Fundamental Diploma of Engineering Sciences in Sustainable Architecture Design',
                'name_ar' => 'الدبلوم الأساسي في علوم الهندسة في التصميم المعماري المستدام',
                'credits' => 12,
                'duration_years' => 1,
                'summary_en' => 'One-semester postgraduate diploma (12 credit hours) establishing graduate-level foundations in sustainable architectural design.',
                'summary_ar' => 'دبلوم دراسات عليا لمدة فصل دراسي واحد (12 ساعة معتمدة) لتأسيس مهارات التصميم المعماري المستدام على مستوى الدراسات العليا.',
                'admission_en' => 'Recognised bachelor degree in Architectural Engineering; admission test; minimum grade C+ (2.3) per course; CGPA 3.0 required for progression to ADES. (Verify current postgraduate regulations before applying.)',
                'admission_ar' => 'بكالوريوس معترف به في الهندسة المعمارية، واجتياز اختبار القبول، والحد الأدنى لكل مقرر C+ (2.3)، ومعدل تراكمي 3.0 للانتقال إلى الدبلوم المتقدم ADES. (تُراجع اللوائح السارية للدراسات العليا قبل التقديم).',
            ],
            [
                'code' => 'ADES',
                'degree_type' => 'diploma',
                'slug' => 'ades-sustainable-architecture-design',
                'name_en' => 'Advanced Diploma of Engineering Sciences in Sustainable Architecture Design',
                'name_ar' => 'الدبلوم المتقدم في علوم الهندسة في التصميم المعماري المستدام',
                'credits' => 24,
                'duration_years' => 1,
                'summary_en' => 'Two-semester advanced postgraduate diploma (24 credit hours: 12 compulsory + 12 optional) advancing environmental and sustainable architectural practice.',
                'summary_ar' => 'دبلوم متقدم لمدة فصلين دراسيين (24 ساعة معتمدة: 12 إجباري + 12 اختياري) لتعميق ممارسات التصميم المعماري البيئي والمستدام.',
                'admission_en' => '12 compulsory + 12 optional credits across 2 semesters; CGPA 3.0 for first-stage progression; award CGPA at least 2.7 and course grade C+; progression to MSc requires CGPA at least 3.0.',
                'admission_ar' => '12 ساعة إجباري و12 ساعة اختياري على فصلين دراسيين؛ معدل تراكمي 3.0 للترقي بالمرحلة الأولى، وحد أدنى للتخرج 2.7 وتقدير مقرر C+، ومعدل 3.0 على الأقل للانتقال لدرجة الماجستير.',
            ],
            [
                'code' => 'MSc',
                'degree_type' => 'master',
                'slug' => 'msc-sustainable-architecture-design',
                'name_en' => 'Master of Sciences in Sustainable Architecture Design',
                'name_ar' => 'ماجستير العلوم في التصميم المعماري المستدام',
                'credits' => 36,
                'duration_years' => 2,
                'summary_en' => 'Four-semester M.Sc. research degree (36 credit hours: 12 compulsory, 12 optional, 12 thesis) in Sustainable Architecture Design.',
                'summary_ar' => 'درجة ماجستير العلوم على مدى أربعة فصول دراسية (36 ساعة معتمدة: 12 إجباري، 12 اختياري، 12 رسالة علمية) في التصميم المعماري المستدام.',
                'admission_en' => 'Admission exam; 12 compulsory credits, 12 optional credits, and 12 thesis credits across 4 semesters; CGPA at least 3.0 before thesis registration; thesis minimum 2.7, subject to current faculty rules.',
                'admission_ar' => 'اجتياز اختبار القبول؛ 12 ساعة إجباري و12 ساعة اختياري و12 ساعة للرسالة على 4 فصول دراسية؛ معدل تراكمي 3.0 قبل تسجيل الرسالة وحد أدنى 2.7 للرسالة وفق لوائح الكلية.',
            ],
        ];

        foreach ($postgradPrograms as $idx => $pg) {
            AcademicProgram::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $pg['slug']],
                [
                    'department_id' => $departmentsByCode['ASE']->id,
                    'code' => $pg['code'],
                    'degree_type' => $pg['degree_type'],
                    'name_en' => $pg['name_en'],
                    'name_ar' => $pg['name_ar'],
                    'slug_ar' => $pg['slug'].'-ar',
                    'summary_en' => $pg['summary_en'],
                    'summary_ar' => $pg['summary_ar'],
                    'overview_en' => '<p>'.$pg['summary_en'].'</p><p>'.$pg['admission_en'].'</p>',
                    'overview_ar' => '<p>'.$pg['summary_ar'].'</p><p>'.$pg['admission_ar'].'</p>',
                    'admission_requirements_en' => $pg['admission_en'],
                    'admission_requirements_ar' => $pg['admission_ar'],
                    'duration_years' => $pg['duration_years'],
                    'credit_hours' => $pg['credits'],
                    'status' => 'published',
                    'sort_order' => 10 + $idx,
                ]
            );
        }

        // 4. NON-FABRICATED APPLIED LEARNING ENVIRONMENTS (NO INVENTED ROOM NUMBERS / CAPACITIES / EQUIPMENT)
        $environments = [
            [
                'slug' => 'engineering-specialized-laboratories',
                'dept' => 'BASIC',
                'name_en' => 'Specialized Engineering Laboratories',
                'name_ar' => 'المعامل الهندسية التخصصية',
                'desc_en' => 'Practical laboratory instruction integrated across all seven departments—linking physics, chemistry, materials, electronics, communications, control, and computing coursework with hands-on experimentation.',
                'desc_ar' => 'تطبيقات معملية متكاملة عبر الأقسام العلمية السبعة لربط مقررات الفيزياء والكيمياء والمواد والإلكترونيات والاتصالات والتحكم والحوسبة بالتجربة العملية.',
                'location_en' => 'Faculty of Engineering — MSA University Campus, 6th of October City',
                'location_ar' => 'كلية الهندسة — حرم جامعة MSA، مدينة السادس من أكتوبر',
            ],
            [
                'slug' => 'architectural-and-engineering-design-studios',
                'dept' => 'ASE',
                'name_en' => 'Architectural & Engineering Design Studios',
                'name_ar' => 'استوديوهات التصميم المعماري والهندسي',
                'desc_en' => 'Collaborative studio environments supporting architectural design, urban and landscape planning, technical drafting, CAD/BIM workflows, and capstone project reviews.',
                'desc_ar' => 'بيئات استوديو تفاعلية تدعم التصميم المعماري والتخطيط العمراني والرسم الهندسي وتطبيقات CAD وBIM ومناقشات مشروعات التخرج.',
                'location_en' => 'Faculty of Engineering — MSA University Campus, 6th of October City',
                'location_ar' => 'كلية الهندسة — حرم جامعة MSA، مدينة السادس من أكتوبر',
            ],
            [
                'slug' => 'engineering-workshops-and-project-spaces',
                'dept' => 'MSE',
                'name_en' => 'Engineering Workshops & Applied Project Spaces',
                'name_ar' => 'الورش الهندسية ومساحات المشروعات التطبيقية',
                'desc_en' => 'Foundational first-year engineering workshops and applied project spaces supporting prototype fabrication, mechatronics, industrial systems, and multidisciplinary graduation capstones.',
                'desc_ar' => 'ورش هندسية تأسيسية للسنة الأولى ومساحات للمشروعات التطبيقية لدعم تنفيذ النماذج الأولية ومشروعات الميكاترونكس والنظم الصناعية ومشروعات التخرج.',
                'location_en' => 'Faculty of Engineering — MSA University Campus, 6th of October City',
                'location_ar' => 'كلية الهندسة — حرم جامعة MSA، مدينة السادس من أكتوبر',
            ],
        ];

        foreach ($environments as $idx => $env) {
            Facility::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $env['slug']],
                [
                    'department_id' => $departmentsByCode[$env['dept']]->id ?? null,
                    'name_en' => $env['name_en'],
                    'name_ar' => $env['name_ar'],
                    'slug_ar' => $env['slug'].'-ar',
                    'description_en' => '<p>'.$env['desc_en'].'</p>',
                    'description_ar' => '<p>'.$env['desc_ar'].'</p>',
                    'location_en' => $env['location_en'],
                    'location_ar' => $env['location_ar'],
                    'capacity' => null,
                    'equipment_en' => null,
                    'equipment_ar' => null,
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 5. FOUR ACCURATELY SCOPED ACCREDITATIONS (ZERO OVERSTATEMENT)
        $accreditations = [
            [
                'cert' => 'RIBA-PART1-ASE',
                'title_en' => 'RIBA Part 1 Unconditional Validation (ASE Only)',
                'title_ar' => 'اعتماد RIBA Part 1 غير المشروط (الهندسة المعمارية فقط)',
                'body_en' => 'Royal Institute of British Architects (RIBA)',
                'body_ar' => 'المعهد الملكي للمعماريين البريطانيين (RIBA)',
                'summary_en' => 'Unconditional Part 1 validation announced 16 December 2026 specifically for the B.Sc. Architectural Engineering program. Scope applies exclusively to Architectural Systems Engineering (not Part 2/3 or other majors).',
                'summary_ar' => 'اعتماد المرحلة الأولى غير المشروط المُعلن في 16 ديسمبر 2026 لبرنامج بكالوريوس الهندسة المعمارية تحديدًا (لا يشمل المرحلتين 2 و3 أو التخصصات الهندسية الأخرى).',
                'granted_at' => '2026-12-16',
                'expires_at' => null,
            ],
            [
                'cert' => 'UOG-UK-ENG',
                'title_en' => 'British Academic Validation & Dual-Degree Arrangement',
                'title_ar' => 'الاعتماد الأكاديمي البريطاني وترتيبات الشهادة المزدوجة',
                'body_en' => 'University of Greenwich (UK) & Egyptian Supreme Council of Universities',
                'body_ar' => 'جامعة جرينتش البريطانية والمجلس الأعلى للجامعات المصرية',
                'summary_en' => 'Reported academic validation and dual-degree arrangement between MSA University and the University of Greenwich, alongside Egyptian Supreme Council of Universities approval.',
                'summary_ar' => 'ترتيبات الاعتماد الأكاديمي والشهادة المزدوجة المعلنة بين جامعة MSA وجامعة جرينتش البريطانية، إلى جانب اعتماد المجلس الأعلى للجامعات المصرية.',
                'granted_at' => null,
                'expires_at' => null,
            ],
            [
                'cert' => 'NAQAAE-ENG-2021',
                'title_en' => 'NAQAAE Institutional Accreditation',
                'title_ar' => 'الاعتماد المؤسسي من الهيئة القومية لضمان الجودة (NAQAAE)',
                'body_en' => 'National Authority for Quality Assurance & Accreditation of Education',
                'body_ar' => 'الهيئة القومية لضمان جودة التعليم والاعتماد (NAQAAE)',
                'summary_en' => 'Faculty institutional accreditation initially awarded on 28 April 2021 for a published original term of 5 years. Current renewal status should be confirmed with the Quality Assurance Unit.',
                'summary_ar' => 'اعتماد مؤسسي للكلية مُنح بتاريخ 28 أبريل 2021 لمدة أصلية معلنة 5 سنوات؛ يُرجى تأكيد حالة التجديد الحالية مع وحدة ضمان الجودة.',
                'granted_at' => '2021-04-28',
                'expires_at' => null,
            ],
            [
                'cert' => 'FAE-ACAET-ENG',
                'title_en' => 'Federation of Arab Engineers / ACAET Accreditation',
                'title_ar' => 'اعتماد اتحاد المهندسين العرب (ACAET)',
                'body_en' => 'Federation of Arab Engineers (ACAET)',
                'body_ar' => 'اتحاد المهندسين العرب — هيئة الاعتماد الهندسي',
                'summary_en' => 'Published four-year accreditation term listing Architecture (ASE), Electrical Communications & Electronics (ECE), Computer Engineering (CSE), Industrial & Systems (ISE), and Mechatronics (MSE). Confirm current program scope with Quality Assurance.',
                'summary_ar' => 'اعتماد لمدة 4 سنوات معلنة يذكر برامج العمارة والاتصالات والإلكترونيات وهندسة الحاسب والنظم الصناعية والميكاترونكس؛ يُرجى تأكيد النطاق المحدّث مع وحدة ضمان الجودة.',
                'granted_at' => null,
                'expires_at' => null,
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
                    'granted_at' => $acc['granted_at'],
                    'expires_at' => $acc['expires_at'],
                    'status' => 'published',
                    'sort_order' => $idx + 1,
                ]
            );
        }

        // 6. ALL 7 VERIFIED OFFICIAL ENGINEERING NEWS STORIES (EXACT DATES & SOURCE URLS)
        $cat = NewsCategory::query()->firstOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'engineering-highlights'],
            ['name_en' => 'Engineering News', 'name_ar' => 'أخبار كلية الهندسة', 'slug_ar' => 'engineering-highlights-ar']
        );

        $officialNews = [
            [
                'slug' => 'riba-part-1-unconditional-validation-architectural-engineering',
                'date' => '2026-12-16',
                'featured' => true,
                'title_en' => 'Unconditional RIBA Part 1 Validation for Architectural Engineering',
                'title_ar' => 'اعتماد RIBA Part 1 غير المشروط للهندسة المعمارية',
                'excerpt_en' => 'MSA University announced unconditional Part 1 validation from the Royal Institute of British Architects (RIBA) for the B.Sc. Architectural Engineering program.',
                'excerpt_ar' => 'أعلنت الجامعة اعتماد المرحلة الأولى غير المشروط من المعهد الملكي للمعماريين البريطانيين (RIBA) لبرنامج البكالوريوس المعماري.',
                'source_url' => 'https://msa.edu.eg/msauniversity/msa-universitys-department-of-architectural-engineering-achieves-a-major-milestone-awarded-unconditional-riba-part-1-validation/',
            ],
            [
                'slug' => 'project-management-feasibility-studies-construction-projects',
                'date' => '2026-12-22',
                'featured' => false,
                'title_en' => 'Project Management and Feasibility Studies in Construction Projects',
                'title_ar' => 'إدارة المشروعات ودراسات الجدوى في مشروعات التشييد',
                'excerpt_en' => 'The Civil Engineering Systems department hosted Prof. Dr. Karim El-Dash to discuss project planning, feasibility analysis, risk management, and professional construction practice.',
                'excerpt_ar' => 'استضاف قسم الهندسة المدنية الأستاذ الدكتور كريم الدش لمناقشة التخطيط والجدوى وإدارة المخاطر والتطبيق المهني.',
                'source_url' => 'https://msa.edu.eg/msauniversity/the-faculty-of-engineering-at-msa-explored-project-management-and-feasibility-studies-in-construction-projects/',
            ],
            [
                'slug' => 'green-technology-cooperation-with-china',
                'date' => '2026-12-22',
                'featured' => false,
                'title_en' => 'Green Technology Cooperation with China',
                'title_ar' => 'تعزيز التعاون الدولي في التكنولوجيا الخضراء مع الصين',
                'excerpt_en' => 'Prof. Dr. Ashraf Mansour, Vice Dean of the Faculty of Engineering for Environmental Affairs and Community Service, represented MSA University in an international training program on sustainability and green technology.',
                'excerpt_ar' => 'مثل الجامعة الأستاذ الدكتور أشرف منصور، وكيل كلية الهندسة لشؤون البيئة وخدمة المجتمع، في برنامج تدريبي عن الاستدامة والتكنولوجيا الخضراء.',
                'source_url' => 'https://msa.edu.eg/msauniversity/msa-university-strengthens-international-cooperation-in-green-technology-with-china/',
            ],
            [
                'slug' => 'ibm-data-engineering-series-cse',
                'date' => '2026-12-19',
                'featured' => false,
                'title_en' => 'IBM Data Engineering Series Connects CSE Students With Industry Expertise',
                'title_ar' => 'سلسلة IBM لهندسة البيانات لطلاب هندسة نظم الحاسب',
                'excerpt_en' => 'Applied sessions for Computer Systems Engineering students exploring modern data engineering workflows and industry practices, with around 35 students attending per session.',
                'excerpt_ar' => 'أنشطة لطلاب هندسة نظم الحاسب للتعرف على تقنيات البيانات الحديثة والخبرات الصناعية؛ بحضور نحو 35 طالبًا في كل جلسة.',
                'source_url' => 'https://msa.edu.eg/msauniversity/the-faculty-of-engineering-connects-students-with-industry-expertise-through-ibm-data-engineering-series/',
            ],
            [
                'slug' => 'second-engineering-conference-intelligent-sustainable-environment',
                'date' => '2026-11-29',
                'featured' => false,
                'title_en' => 'Second Engineering Conference: Intelligent and Sustainable Environment',
                'title_ar' => 'المؤتمر الهندسي الثاني: البيئة الذكية والمستدامة',
                'excerpt_en' => 'Held on 22–23 November 2026 with participation from academics, researchers, industry representatives, and international universities.',
                'excerpt_ar' => 'أقيم المؤتمر يومي 22 و23 نوفمبر 2026 بمشاركة أكاديميين وباحثين وممثلين للصناعة وجامعات دولية.',
                'source_url' => 'https://msa.edu.eg/msauniversity/msa-holds-its-second-engineering-conference-under-the-theme-intelligent-and-sustainable-environment-the-future-of-engineering-in-the-age-of/',
            ],
            [
                'slug' => 'students-research-publications-peer-reviewed-journals',
                'date' => '2026-10-04',
                'featured' => false,
                'title_en' => 'Faculty of Engineering Celebrates Students’ Peer-Reviewed Journal Publications',
                'title_ar' => 'تكريم الطلاب أصحاب الأبحاث المنشورة في الدوريات العلمية المحكمة',
                'excerpt_en' => 'The Faculty of Engineering honored student researchers whose scholarly work was published in international peer-reviewed journals.',
                'excerpt_ar' => 'احتفت الكلية بمساهمات طلاب الهندسة البحثية المنشورة في دوريات دولية محكمة.',
                'source_url' => 'https://msa.edu.eg/msauniversity/faculty-of-engineering-celebrates-students-research-publications-in-international-peer-reviewed-journals/',
            ],
            [
                'slug' => 'faculty-of-engineering-graduation-projects-showcase',
                'date' => '2023-06-27',
                'featured' => false,
                'title_en' => 'Faculty of Engineering Graduation Projects Evaluations',
                'title_ar' => 'مشروعات تخرج كلية الهندسة',
                'excerpt_en' => 'Evaluation panels reviewed diverse senior graduation projects across engineering departments, including projects supported by industrial and governmental entities.',
                'excerpt_ar' => 'ناقشت لجان التقييم مشروعات تخرج متنوعة؛ وتضمنت المشروعات أعمالًا مدعومة من جهات صناعية وحكومية.',
                'source_url' => 'https://msa.edu.eg/msauniversity/the-faculty-of-engineering-graduation-projects/',
            ],
        ];

        foreach ($officialNews as $n) {
            News::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $n['slug']],
                [
                    'category_id' => $cat->id,
                    'title_en' => $n['title_en'],
                    'title_ar' => $n['title_ar'],
                    'slug_ar' => $n['slug'].'-ar',
                    'excerpt_en' => $n['excerpt_en'],
                    'excerpt_ar' => $n['excerpt_ar'],
                    'content_en' => '<p>'.$n['excerpt_en'].'</p><p>Official MSA University announcement source: <a href="'.e($n['source_url']).'" target="_blank" rel="noopener noreferrer">View original article on msa.edu.eg</a>.</p>',
                    'content_ar' => '<p>'.$n['excerpt_ar'].'</p><p>مصدر الخبر الرسمي على موقع جامعة MSA: <a href="'.e($n['source_url']).'" target="_blank" rel="noopener noreferrer">عرض المقال الأصلي على msa.edu.eg</a>.</p>',
                    'status' => 'published',
                    'is_featured' => $n['featured'],
                    'author_id' => $authorId,
                    'approved_by' => $authorId,
                    'published_at' => $n['date'].' 10:00:00',
                ]
            );
        }

        // 7. VERIFIED OFFICIAL EVENT (2ND ENGINEERING CONFERENCE — NOV 22–23, 2026)
        Event::query()->updateOrCreate(
            ['faculty_id' => $faculty->id, 'slug_en' => 'second-engineering-conference-intelligent-sustainable-environment'],
            [
                'title_en' => 'Second Engineering Conference: Intelligent and Sustainable Environment',
                'title_ar' => 'المؤتمر الهندسي الثاني حول البيئة الذكية والمستدامة',
                'slug_ar' => 'second-engineering-conference-intelligent-sustainable-environment-ar',
                'summary_en' => 'Two-day international engineering conference examining intelligent and sustainable environments with academics, researchers, industry partners, and partner universities.',
                'summary_ar' => 'مؤتمر هندسي دولي على مدار يومين حول البيئة الذكية والمستدامة بمشاركة أكاديميين وباحثين وممثلين للصناعة وجامعات دولية.',
                'description_en' => '<p>Held on 22–23 November 2026 under the theme "Intelligent and Sustainable Environment: The Future of Engineering in the Age of AI", bringing together academics, researchers, industry representatives, and international universities.</p><p><a href="https://msa.edu.eg/msauniversity/msa-holds-its-second-engineering-conference-under-the-theme-intelligent-and-sustainable-environment-the-future-of-engineering-in-the-age-of/" target="_blank" rel="noopener noreferrer">Read official MSA University coverage</a>.</p>',
                'description_ar' => '<p>أقيم المؤتمر يومي 22 و23 نوفمبر 2026 بعنوان «البيئة الذكية والمستدامة» بمشاركة أكاديميين وباحثين وممثلين للصناعة وجامعات دولية.</p><p><a href="https://msa.edu.eg/msauniversity/msa-holds-its-second-engineering-conference-under-the-theme-intelligent-and-sustainable-environment-the-future-of-engineering-in-the-age-of/" target="_blank" rel="noopener noreferrer">عرض التغطية الرسمية على موقع جامعة MSA</a>.</p>',
                'starts_at' => '2026-11-22 09:00:00',
                'ends_at' => '2026-11-23 17:00:00',
                'location_en' => 'MSA University Campus, 6th of October City',
                'location_ar' => 'حرم جامعة MSA، مدينة السادس من أكتوبر',
                'organizer_en' => 'Faculty of Engineering — MSA University',
                'organizer_ar' => 'كلية الهندسة — جامعة MSA',
                'registration_url' => 'https://msa.edu.eg/msauniversity/msa-holds-its-second-engineering-conference-under-the-theme-intelligent-and-sustainable-environment-the-future-of-engineering-in-the-age-of/',
                'status' => 'published',
                'is_featured' => true,
                'author_id' => $authorId,
                'published_at' => '2026-11-29 10:00:00',
            ]
        );

        // 8. VERIFIED INSTITUTIONAL RESEARCH INITIATIVES (NO FABRICATED DOIs)
        $researchRecords = [
            [
                'slug' => 'msa-engineering-journal-ekb',
                'dept' => 'BASIC',
                'title_en' => 'MSA Engineering Journal — Egyptian Knowledge Bank (EKB)',
                'title_ar' => 'مجلة كلية الهندسة بجامعة MSA على بنك المعرفة المصري',
                'authors_en' => 'Faculty of Engineering Editorial Board — MSA University',
                'authors_ar' => 'هيئة تحرير كلية الهندسة — جامعة MSA',
                'journal_en' => 'MSA Engineering Journal (msaeng.journals.ekb.eg)',
                'journal_ar' => 'مجلة كلية الهندسة بجامعة MSA (msaeng.journals.ekb.eg)',
                'abstract_en' => 'Official peer-reviewed engineering publication portal linked directly from the Faculty of Engineering for publishing multidisciplinary academic and applied engineering research.',
                'abstract_ar' => 'البوابة الرسمية للدورية العلمية المحكمة لكلية الهندسة لنشر الأبحاث الأكاديمية والتطبيقية متعددة التخصصات عبر منصة بنك المعرفة المصري.',
                'external_url' => 'https://msaeng.journals.ekb.eg/',
                'year' => 2026,
            ],
            [
                'slug' => 'engineering-outstanding-hub-student-research',
                'dept' => 'ASE',
                'title_en' => 'Engineering Outstanding Hub & Undergraduate Peer-Reviewed Publications',
                'title_ar' => 'مبادرة Outstanding Hub والنشر البحثي لطلاب كلية الهندسة',
                'authors_en' => 'Prof. Maysa Omar (Committee Head), Assoc. Prof. Ghada Abdelhady (Hub Head)',
                'authors_ar' => 'أ.د. مايسة عمر (رئيس اللجنة)، أ.م.د. غادة عبد الهادي (رئيس المبادرة)',
                'journal_en' => 'Faculty of Engineering Student Research Initiative',
                'journal_ar' => 'مبادرة البحث العلمي الطلابي بكلية الهندسة',
                'abstract_en' => 'Faculty-supervised initiative guiding engineering students across research planning, execution, science simplification, and publication in international peer-reviewed journals.',
                'abstract_ar' => 'مبادرة بإشراف أعضاء هيئة التدريس لتوجيه طلاب الهندسة في تخطيط وتنفيذ البحث العلمي وتبسيط العلوم والنشر في الدوريات الدولية المحكمة.',
                'external_url' => 'https://msa.edu.eg/msauniversity/faculties/engineering/outstanding-hub/',
                'year' => 2026,
            ],
        ];

        foreach ($researchRecords as $r) {
            Research::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => $r['slug']],
                [
                    'department_id' => $departmentsByCode[$r['dept']]->id ?? null,
                    'title_en' => $r['title_en'],
                    'title_ar' => $r['title_ar'],
                    'slug_ar' => $r['slug'].'-ar',
                    'abstract_en' => $r['abstract_en'],
                    'abstract_ar' => $r['abstract_ar'],
                    'authors_en' => $r['authors_en'],
                    'authors_ar' => $r['authors_ar'],
                    'journal_en' => $r['journal_en'],
                    'journal_ar' => $r['journal_ar'],
                    'doi' => null,
                    'research_url' => $r['external_url'],
                    'publication_year' => $r['year'],
                    'status' => 'published',
                    'is_featured' => true,
                    'author_id' => $authorId,
                ]
            );
        }

        // 9. AUTHENTIC FAQS GROUNDED STRICTLY IN OFFICIAL JSON FACTS
        $faqs = [
            [
                'q_en' => 'How does the shared first year work at the Faculty of Engineering?',
                'q_ar' => 'كيف تعمل السنة الأولى المشتركة في كلية الهندسة؟',
                'a_en' => '<p>All students begin in the Basic Engineering Sciences foundation year covering engineering mathematics, physics, modern physics, chemistry, mechanics, engineering graphics, workshops, and IT before specializing in one of the six B.Sc. majors.</p>',
                'a_ar' => '<p>يبدأ جميع الطلاب بسنة تأسيسية مشتركة في قسم العلوم الهندسية الأساسية تغطي الرياضيات الهندسية والفيزياء والفيزياء الحديثة والكيمياء والميكانيكا والرسم الهندسي والورش وتقنية المعلومات قبل التخصص في أحد البرامج الستة.</p>',
            ],
            [
                'q_en' => 'How many credit hours and study years are published for the B.Sc. programs?',
                'q_ar' => 'ما عدد الساعات المعتمدة وسنوات الدراسة المعلنة لبرامج البكالوريوس؟',
                'a_en' => '<p>The Faculty publishes a nominal five-year curriculum across Fall and Spring semesters (with an optional limited Summer semester): 168 reported credit hours for ASE, CSE, ECE, ISE, and MSE, and 165 reported credit hours for CES. Prospective students should confirm exact cohort rules with Admissions.</p>',
                'a_ar' => '<p>تنشر الكلية خطة دراسية نموذجية لمدة خمس سنوات عبر فصلي الخريف والربيع (مع فصل صيفي اختياري محدود): 168 ساعة معتمدة لبرامج ASE وCSE وECE وISE وMSE، و165 ساعة معتمدة لبرنامج CES، مع مراجعة اللوائح السارية لكل دفعة مع مكتب القبول.</p>',
            ],
            [
                'q_en' => 'What dual-degree recognition and accreditations apply to Engineering?',
                'q_ar' => 'ما الاعتمادات الأكاديمية وترتيبات الشهادة المزدوجة بكلية الهندسة؟',
                'a_en' => '<p>MSA reports dual-degree recognition combining an MSA B.Sc. approved by the Egyptian Supreme Council of Universities with University of Greenwich (UK) academic validation. Architectural Systems Engineering specifically holds unconditional RIBA Part 1 validation (announced Dec 2026). The faculty also holds published NAQAAE institutional accreditation (initial award April 2021) and Federation of Arab Engineers (ACAET) accreditation.</p>',
                'a_ar' => '<p>تجمع الدراسة بين شهادة البكالوريوس المعتمدة من المجلس الأعلى للجامعات المصرية والاعتماد الأكاديمي من جامعة جرينتش البريطانية. كما حصل برنامج الهندسة المعمارية تحديدًا على اعتماد RIBA Part 1 غير المشروط (ديسمبر 2026)، إلى جانب اعتماد NAQAAE (منح أولي أبريل 2021) واعتماد اتحاد المهندسين العرب.</p>',
            ],
            [
                'q_en' => 'Which secondary school certificates are accepted for admission?',
                'q_ar' => 'ما الشهادات الثانوية المقبولة للالتحاق بكلية الهندسة؟',
                'a_en' => '<p>Published admissions pathways cover Egyptian Thanaweya Amma (Scientific Mathematics branch only), IGCSE, American Diploma, Canadian Diploma, International Baccalaureate (IB), Abitur, French Baccalauréat, and other foreign or Arab certificates evaluated under Egyptian Ministry of Higher Education regulations.</p>',
                'a_ar' => '<p>تشمل الشهادات المنشورة للقبول: الثانوية العامة المصرية (شعبة علمي رياضة فقط)، وIGCSE، والدبلومة الأمريكية، والدبلومة الكندية، والبكالوريا الدولية IB، والأبيتور، والبكالوريا الفرنسية، وغيرها من الشهادات العربية والأجنبية المعادلة وفق لوائح وزارة التعليم العالي.</p>',
            ],
            [
                'q_en' => 'Does the Faculty of Engineering offer postgraduate programs?',
                'q_ar' => 'هل تقدم كلية الهندسة برامج دراسات عليا؟',
                'a_en' => '<p>Published postgraduate pathways in Sustainable Architecture Design include the Fundamental Diploma (FDES — 12 credits / 1 semester), Advanced Diploma (ADES — 24 credits / 2 semesters), and Master of Sciences (MSc — 36 credits / 4 semesters). Applicants should verify the latest postgraduate regulations with the Faculty.</p>',
                'a_ar' => '<p>تتضمن مسارات الدراسات العليا المنشورة في التصميم المعماري المستدام: الدبلوم الأساسي (FDES — 12 ساعة / فصل واحد)، والدبلوم المتقدم (ADES — 24 ساعة / فصلين)، وماجستير العلوم (MSc — 36 ساعة / 4 فصول)، مع مراجعة أحدث اللوائح مع إدارة الدراسات العليا.</p>',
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

        // 10. HYBRID DESKTOP NAVIGATION MENU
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
            ['en' => 'About', 'ar' => 'عن الكلية', 'url' => $faculty->publicUrl('about')],
            ['en' => 'Programs', 'ar' => 'البرامج الأكاديمية', 'url' => $faculty->publicUrl('programs')],
            ['en' => 'Laboratories', 'ar' => 'المعامل والاستوديوهات', 'url' => $faculty->publicUrl('facilities')],
            ['en' => 'Research', 'ar' => 'البحث العلمي', 'url' => $faculty->publicUrl('research')],
            ['en' => 'News', 'ar' => 'الأخبار', 'url' => $faculty->publicUrl('news')],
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
