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

        // All 11 Official MSA University Faculties — Verified Color Codes, Logos, 3D Scenes & msa.edu.eg Partners
        $catalog = [
            [
                'code' => 'DENT',
                'slug' => 'dentistry',
                'color' => '#095683',
                'logo' => 'images/branding/faculties/dentistry.png',
                'scene_3d' => 'dentistry_arch',
                'pattern' => 'architectural_grid',
                'name_en' => 'Faculty of Dentistry',
                'name_ar' => 'كلية طب الأسنان',
                'short_name_en' => 'Dentistry',
                'short_name_ar' => 'طب الأسنان',
                'headline_en' => 'Precision Digital Dentistry & Clinical Care',
                'highlight_en' => 'Digital Dentistry',
                'headline_ar' => 'دقة طب الأسنان الرقمي والرعاية الإكلينيكية',
                'highlight_ar' => 'طب الأسنان الرقمي',
                'desc_en' => 'Clinical dental surgery education supported by MSA’s dedicated oral hospital, specialized dental clinics, simulation labs, and ADEE-acknowledged educational frameworks.',
                'desc_ar' => 'تعليم إكلينيكي متقدم في طب وجراحة الفم والأسنان مدعوم بمستشفى الأسنان الجامعي والعيادات التخصصية ومعامل المحاكاة الرقمية.',
                'partner_en' => 'Dedicated Oral Hospital · Acknowledged by ADEE & ESCU Accredited',
                'partner_ar' => 'مستشفى طب الأسنان الجامعي · معتمدة من المجلس الأعلى للجامعات وADEE',
                'duration' => 5,
                'template' => 'stem_innovation',
                'programs' => [
                    ['code' => 'BDS', 'en' => 'Bachelor of Dental Surgery (BDS)', 'ar' => 'بكالوريوس طب وجراحة الفم والأسنان'],
                    ['code' => 'CLIN-D', 'en' => 'Oral Hospital Clinical Internship & Digital Dentistry', 'ar' => 'التدريب الإكلينيكي بمستشفى الأسنان وطب الأسنان الرقمي'],
                ],
                'lab' => ['en' => 'MSA Oral Hospital & Digital CAD/CAM Simulation Clinics', 'ar' => 'مستشفى طب الأسنان الجامعي وعيادات المحاكاة CAD/CAM', 'loc_en' => 'Dental Hospital Complex, MSA Campus', 'loc_ar' => 'مجمع مستشفى طب الأسنان، حرم جامعة MSA'],
            ],
            [
                'code' => 'PT',
                'slug' => 'physical-therapy',
                'color' => '#718637',
                'logo' => 'images/branding/faculties/physical-therapy.png',
                'scene_3d' => 'pt_kinematics',
                'pattern' => 'dot_matrix',
                'name_en' => 'Faculty of Physical Therapy',
                'name_ar' => 'كلية العلاج الطبيعي',
                'short_name_en' => 'Physical Therapy',
                'short_name_ar' => 'العلاج الطبيعي',
                'headline_en' => 'Restoring Human Motion Through Clinical Biomechanics',
                'highlight_en' => 'Human Motion',
                'headline_ar' => 'علم الحركة البشرية وإعادة التأهيل الإكلينيكي',
                'highlight_ar' => 'الحركة البشرية',
                'desc_en' => 'A 195-credit-hour Bachelor degree followed by a one-year clinical internship across six specialized departments and 11 training laboratories, in partnership with the University of Bedfordshire, UK.',
                'desc_ar' => 'بكالوريوس معتمد (195 ساعة معتمدة + سنة امتياز إكلينيكي) عبر 6 أقسام علمية و11 معمل تدريب تخصصي بالشراكة مع جامعة بيدفوردشير البريطانية.',
                'partner_en' => 'University of Bedfordshire (UK) · 6 Departments · 11 Labs',
                'partner_ar' => 'شراكة جامعة بيدفوردشير البريطانية · 6 أقسام · 11 معملًا',
                'duration' => 5,
                'template' => 'stem_innovation',
                'programs' => [
                    ['code' => 'ORTHO', 'en' => 'Physical Therapy for Orthopedics', 'ar' => 'العلاج الطبيعي لأمراض وجراحة العظام'],
                    ['code' => 'NEURO', 'en' => 'Physical Therapy for Neurology & Neurosurgery', 'ar' => 'العلاج الطبيعي للأعصاب وجراحتها'],
                    ['code' => 'PED', 'en' => 'Physical Therapy for Pediatrics', 'ar' => 'العلاج الطبيعي للأطفال'],
                    ['code' => 'INT-M', 'en' => 'Physical Therapy for Internal Medicine & Geriatrics', 'ar' => 'العلاج الطبيعي لأمراض الباطنة والمسنين'],
                    ['code' => 'SURG', 'en' => 'Physical Therapy for Surgery & Women’s Health', 'ar' => 'العلاج الطبيعي للجراحة وصحة المرأة'],
                    ['code' => 'BASIC', 'en' => 'Basic Sciences & Biomechanics', 'ar' => 'العلوم الأساسية والميكانيكا الحيوية'],
                ],
                'lab' => ['en' => 'Biomechanics, Motion Analysis & Hydrotherapy Labs', 'ar' => 'معامل الميكانيكا الحيوية وتحليل الحركة والعلاج المائي', 'loc_en' => 'Physical Therapy Complex, MSA Campus', 'loc_ar' => 'مبنى العلاج الطبيعي، حرم جامعة MSA'],
            ],
            [
                'code' => 'PHARM',
                'slug' => 'pharmacy',
                'color' => '#0F8F46',
                'logo' => 'images/branding/faculties/pharmacy.png',
                'scene_3d' => 'pharmacy_molecular',
                'pattern' => 'dot_matrix',
                'name_en' => 'Faculty of Pharmacy',
                'name_ar' => 'كلية الصيدلة',
                'short_name_en' => 'Pharmacy',
                'short_name_ar' => 'الصيدلة',
                'headline_en' => 'Advancing Drug Discovery & Clinical Pharmacy',
                'highlight_en' => 'Drug Discovery',
                'headline_ar' => 'ريادة اكتشاف الدواء والصيدلة الإكلينيكية',
                'highlight_ar' => 'اكتشاف الدواء',
                'desc_en' => 'Dual-validated pharmaceutical and clinical pharmacy education combining pharmacology, pharmaceutics, toxicology, biotechnology, and a mandatory graduation research project with the University of Greenwich, UK.',
                'desc_ar' => 'تعليم صيدلي متكامل يجمع الصيدلة الإكلينيكية والعلوم الدوائية ومشروع التخرج البحثي بشهادة مزدوجة معتمدة من جامعة جرينتش البريطانية.',
                'partner_en' => 'Dual Degree Validated by University of Greenwich, UK',
                'partner_ar' => 'شهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة',
                'duration' => 5,
                'template' => 'stem_innovation',
                'programs' => [
                    ['code' => 'PHARMD', 'en' => 'Bachelor of Pharmacy (PharmD)', 'ar' => 'بكالوريوس الصيدلة (PharmD)'],
                    ['code' => 'CLIN', 'en' => 'PharmD — Clinical Pharmacy', 'ar' => 'بكالوريوس الصيدلة الإكلينيكية'],
                ],
                'lab' => ['en' => 'Pharmaceutical Formulation, Pharmacology & HPLC Lab', 'ar' => 'معمل الصياغة الدوائية وعلم الأدوية والتحليل الكروماتوجرافي', 'loc_en' => 'Pharmacy Building, MSA Campus', 'loc_ar' => 'مبنى الصيدلة، حرم جامعة MSA'],
            ],
            [
                'code' => 'BIOT',
                'slug' => 'biotechnology',
                'color' => '#45499F',
                'logo' => 'images/branding/faculties/biotechnology.png',
                'scene_3d' => 'biotech_dna',
                'pattern' => 'architectural_grid',
                'name_en' => 'Faculty of Biotechnology',
                'name_ar' => 'كلية التكنولوجيا الحيوية',
                'short_name_en' => 'Biotechnology',
                'short_name_ar' => 'التكنولوجيا الحيوية',
                'headline_en' => 'Decoding Genomics & Molecular Bio-Innovation',
                'highlight_en' => 'Genomics',
                'headline_ar' => 'فك شفرة الجينوم والهندسة الوراثية الحديثة',
                'highlight_ar' => 'الجينوم',
                'desc_en' => 'Modern biotechnology education spanning genetic engineering, molecular biology, bioinformatics, healthcare, industrial, and environmental biotech validated by the University of Greenwich, UK.',
                'desc_ar' => 'تعليم وبحث علمي متطور في الهندسة الوراثية والبيولوجيا الجزيئية والمعلوماتية الحيوية والتطبيقات الطبية والبيئية بشهادة مزدوجة من جامعة جرينتش.',
                'partner_en' => 'Dual Degree Validated by University of Greenwich, UK',
                'partner_ar' => 'شهادة مزدوجة معتمدة من جامعة جرينتش — المملكة المتحدة',
                'duration' => 4,
                'template' => 'stem_innovation',
                'programs' => [
                    ['code' => 'GEN', 'en' => 'B.Sc. (Hons) in Biotechnology & Genetic Engineering', 'ar' => 'بكالوريوس التكنولوجيا الحيوية والهندسة الوراثية'],
                    ['code' => 'BINF', 'en' => 'Molecular Biology & Bioinformatics Track', 'ar' => 'مسار البيولوجيا الجزيئية والمعلوماتية الحيوية'],
                ],
                'lab' => ['en' => 'Genomics, PCR & Molecular Biology Research Center', 'ar' => 'مركز أبحاث الجينوم وتقنيات PCR والبيولوجيا الجزيئية', 'loc_en' => 'Biotechnology Center, MSA Campus', 'loc_ar' => 'مركز التكنولوجيا الحيوية، حرم جامعة MSA'],
            ],
            [
                'code' => 'NFT',
                'slug' => 'nutrition',
                'color' => '#BC9D85',
                'logo' => 'images/branding/faculties/nutrition.png',
                'scene_3d' => 'nutrition_botanical',
                'pattern' => 'none',
                'name_en' => 'Faculty of Nutrition and Food Technology',
                'name_ar' => 'كلية التغذية وتكنولوجيا الغذاء',
                'short_name_en' => 'Nutrition & Food Tech',
                'short_name_ar' => 'التغذية وتكنولوجيا الغذاء',
                'headline_en' => 'Pioneering Clinical Nutrition & Food Science',
                'highlight_en' => 'Clinical Nutrition',
                'headline_ar' => 'ابتكار التغذية العلاجية وعلوم وسلامة الغذاء',
                'highlight_ar' => 'التغذية العلاجية',
                'desc_en' => 'Combining human nutrition, clinical dietetics, food safety, wellness, and modern food science technologies in partnership with the University of Greenwich, UK.',
                'desc_ar' => 'تأهيل متخصصين في التغذية البشرية والتغذية العلاجية وسلامة وجودة الغذاء وتكنولوجيا الأغذية بالشراكة مع جامعة جرينتش البريطانية.',
                'partner_en' => 'Academic Partnership with University of Greenwich, UK',
                'partner_ar' => 'شراكة أكاديمية مع جامعة جرينتش — المملكة المتحدة',
                'duration' => 4,
                'template' => 'stem_innovation',
                'programs' => [
                    ['code' => 'CLIN-N', 'en' => 'B.Sc. in Human Nutrition & Dietetics', 'ar' => 'بكالوريوس التغذية البشرية والتغذية العلاجية'],
                    ['code' => 'FOOD-T', 'en' => 'B.Sc. in Food Safety & Food Science Technology', 'ar' => 'بكالوريوس سلامة وتكنولوجيا علوم الغذاء'],
                ],
                'lab' => ['en' => 'Food Chemistry, Safety & Sensory Innovation Lab', 'ar' => 'معمل كيمياء وسلامة الغذاء والتحليل الحسي', 'loc_en' => 'Life Sciences Wing, MSA Campus', 'loc_ar' => 'جناح علوم الحياة، حرم جامعة MSA'],
            ],
            [
                'code' => 'ENG',
                'slug' => 'engineering',
                'color' => '#DCA127',
                'logo' => 'images/branding/faculties/engineering.png',
                'scene_3d' => 'engineering_robotics',
                'pattern' => 'architectural_grid',
                'name_en' => 'Faculty of Engineering',
                'name_ar' => 'كلية الهندسة',
                'short_name_en' => 'Engineering',
                'short_name_ar' => 'الهندسة',
                'headline_en' => 'Engineering the Future Through Design & Systems Craft',
                'highlight_en' => 'Future',
                'headline_ar' => 'هندسة المستقبل بدقة التصميم والابتكار التطبيقي',
                'highlight_ar' => 'المستقبل',
                'desc_en' => 'A 5-year B.Sc. engineering curriculum beginning with a unified preparatory year and leading into six specialized departments, accredited by NAQAAE (2021) and validated with the University of Greenwich, UK.',
                'desc_ar' => 'مسار هندسي لمدة 5 سنوات يبدأ بسنة إعدادية موحدة يعقبها التخصص في 6 أقسام هندسية معتمدة من NAQAAE وجامعة جرينتش البريطانية.',
                'partner_en' => 'NAQAAE Accredited · University of Greenwich, UK',
                'partner_ar' => 'معتمدة من NAQAAE · جامعة جرينتش — المملكة المتحدة',
                'duration' => 5,
                'template' => 'engineering_architectural',
                'programs' => [],
                'lab' => null,
            ],
            [
                'code' => 'CS',
                'slug' => 'cs',
                'color' => '#6FCCDD',
                'logo' => 'images/branding/faculties/cs.png',
                'scene_3d' => 'cs_neural',
                'pattern' => 'dot_matrix',
                'name_en' => 'Faculty of Computer Science',
                'name_ar' => 'كلية علوم الحاسب',
                'short_name_en' => 'Computer Science',
                'short_name_ar' => 'علوم الحاسب',
                'headline_en' => 'Architecting AI Engineering & Software Systems',
                'highlight_en' => 'AI Engineering',
                'headline_ar' => 'بناء أنظمة الذكاء الاصطناعي وهندسة البرمجيات',
                'highlight_ar' => 'الذكاء الاصطناعي',
                'desc_en' => 'B.Sc. Honours degrees in computer science, artificial intelligence engineering, and software engineering validated by the University of Greenwich’s School of Computing and Mathematical Sciences, UK.',
                'desc_ar' => 'برامج بكالوريوس علوم الحاسب والذكاء الاصطناعي وهندسة البرمجيات بشهادة بريطانية مزدوجة معتمدة من جامعة جرينتش.',
                'partner_en' => 'Dual B.Sc. (Hons) · University of Greenwich, UK',
                'partner_ar' => 'شهادة بريطانية مزدوجة · جامعة جرينتش — المملكة المتحدة',
                'duration' => 4,
                'template' => 'stem_innovation',
                'programs' => [
                    ['code' => 'CS-AI', 'en' => 'B.Sc. (Hons) in Computer Science & AI Engineering', 'ar' => 'بكالوريوس علوم الحاسب وهندسة الذكاء الاصطناعي'],
                    ['code' => 'SWE', 'en' => 'B.Sc. (Hons) in Software Engineering', 'ar' => 'بكالوريوس هندسة البرمجيات'],
                ],
                'lab' => ['en' => 'AI, Software Engineering & Computing Systems Labs', 'ar' => 'معامل الذكاء الاصطناعي وهندسة البرمجيات ونظم الحوسبة', 'loc_en' => 'Computing & Technology Complex, MSA Campus', 'loc_ar' => 'مبنى الحاسبات والتكنولوجيا، حرم جامعة MSA'],
            ],
            [
                'code' => 'ART',
                'slug' => 'arts-design',
                'color' => '#AB4C9D',
                'logo' => 'images/branding/faculties/arts-design.png',
                'scene_3d' => 'arts_sculpture',
                'pattern' => 'architectural_grid',
                'name_en' => 'Faculty of Arts and Design',
                'name_ar' => 'كلية الفنون والتصميم',
                'short_name_en' => 'Arts & Design',
                'short_name_ar' => 'الفنون والتصميم',
                'headline_en' => 'Where Visual Craft Meets Contemporary Studio Design',
                'highlight_en' => 'Visual Craft',
                'headline_ar' => 'مساحة الإبداع البصري والتصميم المعاصر',
                'highlight_ar' => 'الإبداع البصري',
                'desc_en' => 'Immersive studio-driven arts and design education structured around professional portfolios, exhibitions, and contemporary craft, validated by the University of Bedfordshire, UK.',
                'desc_ar' => 'تعليم إبداعي قائم على الاستوديوهات العملية وبناء ملفات الأعمال الاحترافية والمعارض الفنية بشهادة مزدوجة من جامعة بيدفوردشير البريطانية.',
                'partner_en' => 'Dual B.A. (Hons) · University of Bedfordshire, UK',
                'partner_ar' => 'شهادة بريطانية مزدوجة · جامعة بيدفوردشير — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'programs' => [
                    ['code' => 'GRA', 'en' => 'Graphics & Media Arts', 'ar' => 'التصميم الجرافيكي وفنون الميديا'],
                    ['code' => 'INT', 'en' => 'Interior Design', 'ar' => 'التصميم الداخلي'],
                    ['code' => 'FASH', 'en' => 'Fashion Design', 'ar' => 'تصميم الأزياء'],
                    ['code' => 'CINE', 'en' => 'Cinema & Theatre Design', 'ar' => 'تصميم السينما والمسرح'],
                ],
                'lab' => ['en' => 'Design Ateliers, Fabrication & Exhibition Gallery', 'ar' => 'استوديوهات التصميم ومعامل التنفيذ وجاليري المعرض السنوي', 'loc_en' => 'Arts & Design Studios, MSA Campus', 'loc_ar' => 'مبنى استوديوهات الفنون والتصميم، حرم جامعة MSA'],
            ],
            [
                'code' => 'MGT',
                'slug' => 'management',
                'color' => '#08799B',
                'logo' => 'images/branding/faculties/management.png',
                'scene_3d' => 'management_dataviz',
                'pattern' => 'architectural_grid',
                'name_en' => 'Faculty of Management Sciences',
                'name_ar' => 'كلية العلوم الإدارية',
                'short_name_en' => 'Management Sciences',
                'short_name_ar' => 'العلوم الإدارية',
                'headline_en' => 'Shaping Global Leaders in Finance, FinTech & Strategy',
                'highlight_en' => 'Global Leaders',
                'headline_ar' => 'صناعة قادة الأعمال والتمويل والتكنولوجيا المالية',
                'highlight_ar' => 'قادة الأعمال',
                'desc_en' => 'Business administration, accounting, finance, FinTech, and supply chain management programs preparing globally competitive executives in partnership with the University of Bedfordshire, UK.',
                'desc_ar' => 'برامج إدارة الأعمال والمحاسبة والتمويل والتكنولوجيا المالية وسلاسل الإمداد لإعداد قادة الأعمال بشهادة مزدوجة من جامعة بيدفوردشير البريطانية.',
                'partner_en' => 'Dual B.A. (Hons) · University of Bedfordshire, UK',
                'partner_ar' => 'شهادة بريطانية مزدوجة · جامعة بيدفوردشير — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'programs' => [
                    ['code' => 'BUS', 'en' => 'Business Administration', 'ar' => 'إدارة الأعمال'],
                    ['code' => 'ACC', 'en' => 'Accounting & Finance', 'ar' => 'المحاسبة والتمويل'],
                    ['code' => 'FINT', 'en' => 'FinTech & Digital Finance', 'ar' => 'التكنولوجيا المالية FinTech'],
                    ['code' => 'SCM', 'en' => 'Supply Chain & Operations Management', 'ar' => 'إدارة سلاسل الإمداد والعمليات'],
                ],
                'lab' => ['en' => 'Financial Trading Simulation & Business Analytics Lab', 'ar' => 'معمل محاكاة التداول المالي وتحليلات الأعمال', 'loc_en' => 'Management Sciences Building, MSA Campus', 'loc_ar' => 'مبنى العلوم الإدارية، حرم جامعة MSA'],
            ],
            [
                'code' => 'MC',
                'slug' => 'mass-communication',
                'color' => '#F15A25',
                'logo' => 'images/branding/faculties/mass-communication.png',
                'scene_3d' => 'media_lens',
                'pattern' => 'dot_matrix',
                'name_en' => 'Faculty of Mass Communication',
                'name_ar' => 'كلية الإعلام',
                'short_name_en' => 'Mass Communication',
                'short_name_ar' => 'الإعلام',
                'headline_en' => 'Mastering Broadcast Platforms, Journalism & Strategic Media',
                'highlight_en' => 'Broadcast Platforms',
                'headline_ar' => 'ريادة البث التلفزيوني والصحافة الرقمية والاتصال الاستراتيجي',
                'highlight_ar' => 'البث التلفزيوني',
                'desc_en' => 'Hands-on media education across Multimedia Journalism, Broadcast Platforms (Production & Webcasting), and Strategic Communication (PR & Advertising), validated by the University of Bedfordshire, UK.',
                'desc_ar' => 'تعليم إعلامي تطبيقي عبر أقسام الصحافة المتعددة الوسائط، منصات البث والإنتاج، والعلاقات العامة والإعلان بشهادة مزدوجة من جامعة بيدفوردشير.',
                'partner_en' => 'Dual B.A. (Hons) · University of Bedfordshire, UK',
                'partner_ar' => 'شهادة بريطانية مزدوجة · جامعة بيدفوردشير — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'programs' => [
                    ['code' => 'BCAST', 'en' => 'Broadcast Platforms (Production & Webcasting)', 'ar' => 'منصات البث (الإنتاج والبث الرقمي)'],
                    ['code' => 'JOUR', 'en' => 'Multimedia Journalism (Digital & Social Media)', 'ar' => 'الصحافة المتعددة الوسائط والرقمية'],
                    ['code' => 'PR', 'en' => 'Public Relations & Advertising (Strategic Communication)', 'ar' => 'العلاقات العامة والإعلان (الاتصال الاستراتيجي)'],
                ],
                'lab' => ['en' => '4K Television Broadcast, Radio & Digital Newsroom Studios', 'ar' => 'استوديوهات البث التلفزيوني 4K والراديو وغرفة الأخبار الرقمية', 'loc_en' => 'Media Production Center, MSA Campus', 'loc_ar' => 'مركز الإنتاج الإعلامي، حرم جامعة MSA'],
            ],
            [
                'code' => 'LANG',
                'slug' => 'languages',
                'color' => '#AB1F24',
                'logo' => 'images/branding/faculties/languages.png',
                'scene_3d' => 'languages_typography',
                'pattern' => 'none',
                'name_en' => 'Faculty of Languages',
                'name_ar' => 'كلية اللغات',
                'short_name_en' => 'Languages',
                'short_name_ar' => 'اللغات',
                'headline_en' => 'Bridging Global Languages, Linguistics & Translation',
                'highlight_en' => 'Global Languages',
                'headline_ar' => 'جسور اللغات واللغويات التطبيقية والترجمة الفورية',
                'highlight_ar' => 'اللغات',
                'desc_en' => 'Applied English language studies, linguistics, literature, simultaneous translation, and TESOL pathways in collaboration with the University of Bedfordshire, UK.',
                'desc_ar' => 'دراسات اللغويات التطبيقية والأدب والترجمة الفورية وتدريس اللغة الإنجليزية بالتعاون الأكاديمي مع جامعة بيدفوردشير البريطانية.',
                'partner_en' => 'Academic Partnership with University of Bedfordshire, UK',
                'partner_ar' => 'شراكة أكاديمية مع جامعة بيدفوردشير — المملكة المتحدة',
                'duration' => 4,
                'template' => 'academic_flagship',
                'programs' => [
                    ['code' => 'TRANS', 'en' => 'B.A. (Hons) in English Language & Translation', 'ar' => 'بكالوريوس اللغة الإنجليزية والترجمة'],
                    ['code' => 'LING', 'en' => 'Applied Linguistics, Literature & TESOL Track', 'ar' => 'مسار اللغويات التطبيقية والأدب وTESOL'],
                ],
                'lab' => ['en' => 'Simultaneous Conference Interpretation & Phonetics Center', 'ar' => 'مركز الترجمة الفورية للمؤتمرات ومعامل الصوتيات', 'loc_en' => 'Languages Building, MSA Campus', 'loc_ar' => 'مبنى اللغات، حرم جامعة MSA'],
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
                        'hero_layout' => 'editorial_split',
                        'scene_3d' => $item['scene_3d'],
                        'animation_intensity' => 'refined',
                        'visual_pattern' => $item['pattern'],
                        'hero_image' => 'images/faculties/'.$item['slug'].'.webp',
                        'headline_en' => $item['headline_en'],
                        'highlight_en' => $item['highlight_en'],
                        'headline_ar' => $item['headline_ar'],
                        'highlight_ar' => $item['highlight_ar'],
                        'uk_partner_en' => $item['partner_en'],
                        'uk_partner_ar' => $item['partner_ar'],
                        'stats' => [
                            ['value' => (string) max(count($item['programs']), 2), 'label_en' => 'Specialized Tracks', 'label_ar' => 'تخصصات وبرامج'],
                            ['value' => (string) $item['duration'], 'label_en' => 'Years of Study', 'label_ar' => 'سنوات الدراسة'],
                            ['value' => '2', 'label_en' => 'Dual Recognition (EG + UK)', 'label_ar' => 'اعتماد مصري وبريطاني'],
                            ['value' => '1996', 'label_en' => 'MSA Founded', 'label_ar' => 'تأسيس الجامعة'],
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
                        'degree_type' => 'bachelor',
                        'name_en' => $prog['en'],
                        'name_ar' => $prog['ar'],
                        'slug_ar' => 'prog-'.$slug.'-ar',
                        'summary_en' => $item['desc_en'],
                        'summary_ar' => $item['desc_ar'],
                        'duration_years' => $item['duration'],
                        'credit_hours' => $item['slug'] === 'physical-therapy' ? 195 : null,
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
                        'status' => 'published',
                        'sort_order' => 1,
                    ]
                );
            }

            Accreditation::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'certificate_number' => 'MSA-'.$item['code']],
                [
                    'title_en' => $item['partner_en'],
                    'title_ar' => $item['partner_ar'],
                    'body_en' => 'Supreme Council of Universities (ESCU) & International Partner',
                    'body_ar' => 'المجلس الأعلى للجامعات والشريك الأكاديمي الدولي',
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
                    'summary_en' => 'Explore laboratories, meet faculty professors, and discover accredited degree pathways.',
                    'summary_ar' => 'تعرّف على المعامل والأساتذة ومسارات الدراسة المعتمدة.',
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
