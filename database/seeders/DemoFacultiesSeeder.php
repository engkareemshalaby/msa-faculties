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
use App\Models\FacultyUser;
use App\Models\Faq;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\News;
use App\Models\NewsCategory;
use App\Models\NewsTag;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Research;
use App\Models\Role;
use App\Models\SeoSetting;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoFacultiesSeeder extends Seeder
{
    public function run(): void
    {
        $superAdminRole = Role::query()->where('slug', Role::SUPER_ADMIN)->firstOrFail();
        $eContentRole = Role::query()->where('slug', Role::E_CONTENT_ADMIN)->firstOrFail();
        $facultyAdminRole = Role::query()->where('slug', Role::FACULTY_ADMIN)->firstOrFail();
        $editorRole = Role::query()->where('slug', Role::CONTENT_EDITOR)->firstOrFail();
        $reviewerRole = Role::query()->where('slug', Role::CONTENT_REVIEWER)->firstOrFail();
        $analystRole = Role::query()->where('slug', Role::ANALYST)->firstOrFail();

        $superAdmin = User::query()->updateOrCreate(
            ['email' => 'superadmin@msa.edu.eg'],
            [
                'name' => 'MSA Super Admin (Demo)',
                'password' => Hash::make('Password@123'),
                'locale' => 'en',
                'theme' => 'light',
                'job_title_en' => 'Platform Super Administrator',
                'job_title_ar' => 'مدير النظام الأعلى',
                'is_active' => true,
                'is_super_admin' => true,
                'email_verified_at' => now(),
            ]
        );
        $superAdmin->globalRoles()->syncWithoutDetaching([$superAdminRole->id]);

        $eContentAdmin = User::query()->updateOrCreate(
            ['email' => 'econtent@msa.edu.eg'],
            [
                'name' => 'Dr. Mona El-Sayed (Demo)',
                'password' => Hash::make('Password@123'),
                'locale' => 'ar',
                'theme' => 'light',
                'job_title_en' => 'Director of Digital Content',
                'job_title_ar' => 'مدير المحتوى الإلكتروني',
                'is_active' => true,
                'is_super_admin' => false,
                'email_verified_at' => now(),
            ]
        );
        $eContentAdmin->globalRoles()->syncWithoutDetaching([$eContentRole->id]);

        $facultiesData = [
            [
                'code' => 'CS',
                'slug' => 'cs',
                'domain' => 'cs.msa-faculties.test',
                'name_en' => 'Faculty of Computer Science',
                'name_ar' => 'كلية علوم الحاسب',
                'short_name_en' => 'Computer Science',
                'short_name_ar' => 'علوم الحاسب',
                'description_en' => '[Demo] Accredited computing programs in AI, Software Engineering, and Cybersecurity with UK dual-degree pathways.',
                'description_ar' => '[بيانات تجريبية] برامج معتمدة في الذكاء الاصطناعي وهندسة البرمجيات والأمن السيبراني بشهادة مزدوجة بريطانية.',
                'primary_color' => '#0B1F3A',
                'secondary_color' => '#C8A45D',
                'email' => 'cs@msa.edu.eg',
                'phone' => '+20 2 3837 1517',
            ],
            [
                'code' => 'ENG',
                'slug' => 'engineering',
                'domain' => 'engineering.msa-faculties.test',
                'name_en' => 'Faculty of Engineering',
                'name_ar' => 'كلية الهندسة',
                'short_name_en' => 'Engineering',
                'short_name_ar' => 'الهندسة',
                'description_en' => '[Demo] Multidisciplinary engineering education in Architecture, Electrical, Civil, and Industrial Systems Engineering.',
                'description_ar' => '[بيانات تجريبية] تعليم هندسي متعدد التخصصات في العمارة والكهرباء والمدني والنظم الصناعية.',
                'primary_color' => '#0B1F3A',
                'secondary_color' => '#B8893D',
                'email' => 'engineering@msa.edu.eg',
                'phone' => '+20 2 3837 1518',
            ],
            [
                'code' => 'MGT',
                'slug' => 'management',
                'domain' => 'management.msa-faculties.test',
                'name_en' => 'Faculty of Management Sciences',
                'name_ar' => 'كلية العلوم الإدارية',
                'short_name_en' => 'Management Sciences',
                'short_name_ar' => 'العلوم الإدارية',
                'description_en' => '[Demo] Preparing future business leaders in Finance, Marketing, Accounting, and Economics.',
                'description_ar' => '[بيانات تجريبية] إعداد قادة المستقبل في التمويل والتسويق والمحاسبة والاقتصاد.',
                'primary_color' => '#102A4C',
                'secondary_color' => '#C8A45D',
                'email' => 'management@msa.edu.eg',
                'phone' => '+20 2 3837 1519',
            ],
            [
                'code' => 'PHARM',
                'slug' => 'pharmacy',
                'domain' => 'pharmacy.msa-faculties.test',
                'name_en' => 'Faculty of Pharmacy',
                'name_ar' => 'كلية الصيدلة',
                'short_name_en' => 'Pharmacy',
                'short_name_ar' => 'الصيدلة',
                'description_en' => '[Demo] Clinical pharmacy and pharmaceutical sciences integrated with modern biomedical research laboratories.',
                'description_ar' => '[بيانات تجريبية] الصيدلة الإكلينيكية والعلوم الصيدلانية المتكاملة مع معامل البحث الطبي الحديث.',
                'primary_color' => '#0B1F3A',
                'secondary_color' => '#C8A45D',
                'email' => 'pharmacy@msa.edu.eg',
                'phone' => '+20 2 3837 1520',
            ],
        ];

        $faculties = [];
        foreach ($facultiesData as $item) {
            $domainName = $item['domain'];
            unset($item['domain']);

            $faculty = Faculty::query()->updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'address_en' => '26 July Mehwar Road, 6th of October City, Giza, Egypt',
                    'address_ar' => 'محور 26 يوليو، مدينة 6 أكتوبر، الجيزة، مصر',
                    'social_links' => [
                        'facebook' => 'https://facebook.com/MSAUniversity',
                        'linkedin' => 'https://linkedin.com/school/msa-university',
                        'youtube' => 'https://youtube.com/@MSAUniversity',
                    ],
                    'homepage_layout' => [
                        'hero_style' => 'academic_split',
                        'show_news' => true,
                        'show_events' => true,
                        'show_programs' => true,
                        'show_stats' => true,
                    ],
                    'is_active' => true,
                ])
            );

            Domain::query()->updateOrCreate(
                ['domain' => $domainName],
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
                    [
                        'is_enabled' => false,
                        'consent_required' => true,
                        'public_config' => [],
                    ]
                );
            }

            $faculties[$faculty->slug] = $faculty;
        }

        // Demo Faculty Admin, Editor, Reviewer, Analyst users
        $csAdmin = User::query()->updateOrCreate(
            ['email' => 'cs.admin@msa.edu.eg'],
            [
                'name' => 'Eng. Karim Hassan (Demo)',
                'password' => Hash::make('Password@123'),
                'locale' => 'en',
                'job_title_en' => 'CS Faculty Administrator',
                'job_title_ar' => 'مدير كلية علوم الحاسب',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        FacultyUser::query()->updateOrCreate(
            ['faculty_id' => $faculties['cs']->id, 'user_id' => $csAdmin->id],
            ['role_id' => $facultyAdminRole->id, 'is_primary' => true]
        );

        $multiFacultyEditor = User::query()->updateOrCreate(
            ['email' => 'editor@msa.edu.eg'],
            [
                'name' => 'Nourhan Adel (Demo)',
                'password' => Hash::make('Password@123'),
                'locale' => 'en',
                'job_title_en' => 'Senior Content Editor',
                'job_title_ar' => 'محرر محتوى أول',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        FacultyUser::query()->updateOrCreate(
            ['faculty_id' => $faculties['cs']->id, 'user_id' => $multiFacultyEditor->id],
            ['role_id' => $editorRole->id, 'is_primary' => true]
        );
        FacultyUser::query()->updateOrCreate(
            ['faculty_id' => $faculties['engineering']->id, 'user_id' => $multiFacultyEditor->id],
            ['role_id' => $reviewerRole->id, 'is_primary' => false]
        );

        $analyst = User::query()->updateOrCreate(
            ['email' => 'analyst@msa.edu.eg'],
            [
                'name' => 'Youssef Tarek (Demo)',
                'password' => Hash::make('Password@123'),
                'locale' => 'en',
                'job_title_en' => 'Institutional Data Analyst',
                'job_title_ar' => 'محلل بيانات مؤسسية',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
        FacultyUser::query()->updateOrCreate(
            ['faculty_id' => $faculties['cs']->id, 'user_id' => $analyst->id],
            ['role_id' => $analystRole->id, 'is_primary' => true]
        );

        // Seed representative demo content for each faculty
        foreach ($faculties as $faculty) {
            $dept = Department::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'core-studies'],
                [
                    'code' => $faculty->code.'-101',
                    'name_en' => $faculty->short_name_en.' Core Department [Demo]',
                    'name_ar' => 'القسم الأساسي — '.$faculty->short_name_ar.' [تجريبي]',
                    'slug_ar' => 'core-studies-ar',
                    'description_en' => '<p>Demo academic department overview for '.$faculty->name_en.'.</p>',
                    'description_ar' => '<p>نظرة عامة تجريبية على القسم الأكاديمي في '.$faculty->name_ar.'.</p>',
                    'head_name_en' => 'Prof. Ahmed Mansour',
                    'head_name_ar' => 'أ.د. أحمد منصور',
                    'email' => 'dept.'.$faculty->slug.'@msa.edu.eg',
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );

            AcademicProgram::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'bachelor-honours'],
                [
                    'department_id' => $dept->id,
                    'code' => $faculty->code.'-BSC',
                    'degree_type' => 'bachelor',
                    'name_en' => 'B.Sc. (Hons) in '.$faculty->short_name_en.' [Demo]',
                    'name_ar' => 'بكالوريوس (مع مرتبة الشرف) في '.$faculty->short_name_ar.' [تجريبي]',
                    'slug_ar' => 'bachelor-honours-ar',
                    'summary_en' => 'Dual-validated British & Egyptian honours undergraduate degree.',
                    'summary_ar' => 'درجة بكالوريوس معتمدة بشهادة مصرية وبريطانية مزدوجة.',
                    'overview_en' => '<p>Comprehensive 4-year honours curriculum designed to align with international academic standards.</p>',
                    'overview_ar' => '<p>برنامج دراسي متكامل لمدة 4 سنوات وفق أعلى المعايير الأكاديمية الدولية.</p>',
                    'duration_years' => 4,
                    'credit_hours' => 140,
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );

            $homePage = Page::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'home'],
                [
                    'title_en' => $faculty->name_en.' — Home [Demo]',
                    'title_ar' => $faculty->name_ar.' — الرئيسية [تجريبي]',
                    'slug_ar' => 'home-ar',
                    'excerpt_en' => $faculty->description_en,
                    'excerpt_ar' => $faculty->description_ar,
                    'template' => 'homepage',
                    'status' => 'published',
                    'is_homepage' => true,
                    'published_at' => now(),
                    'author_id' => $superAdmin->id,
                ]
            );

            if ($homePage->sections()->count() === 0) {
                PageSection::query()->create([
                    'page_id' => $homePage->id,
                    'faculty_id' => $faculty->id,
                    'type' => 'hero',
                    'title_en' => 'Welcome to '.$faculty->name_en,
                    'title_ar' => 'مرحباً بكم في '.$faculty->name_ar,
                    'content_en' => ['subtitle' => 'British Higher Education in Egypt — MSA University', 'cta_label' => 'Explore Programs', 'cta_url' => '/programs'],
                    'content_ar' => ['subtitle' => 'التعليم العالي البريطاني في مصر — جامعة MSA', 'cta_label' => 'استكشف البرامج', 'cta_url' => '/programs'],
                    'settings' => ['theme' => 'navy', 'alignment' => 'start'],
                    'sort_order' => 1,
                    'is_enabled' => true,
                ]);
                PageSection::query()->create([
                    'page_id' => $homePage->id,
                    'faculty_id' => $faculty->id,
                    'type' => 'statistics',
                    'title_en' => 'Faculty at a Glance',
                    'title_ar' => 'الكلية في أرقام',
                    'content_en' => ['items' => [['label' => 'Dual Degree Partners', 'value' => '2 UK'], ['label' => 'Graduate Employability', 'value' => '94%']]],
                    'content_ar' => ['items' => [['label' => 'شركاء الشهادة المزدوجة', 'value' => '2 UK'], ['label' => 'نسبة التوظيف', 'value' => '94%']]],
                    'settings' => ['columns' => 4],
                    'sort_order' => 2,
                    'is_enabled' => true,
                ]);
            }

            $menu = Menu::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug' => 'main-navigation'],
                [
                    'name_en' => 'Main Desktop Navigation',
                    'name_ar' => 'القائمة الرئيسية',
                    'location' => 'primary_desktop',
                    'is_active' => true,
                ]
            );

            if ($menu->items()->count() === 0) {
                $academics = MenuItem::query()->create([
                    'menu_id' => $menu->id,
                    'faculty_id' => $faculty->id,
                    'label_en' => 'Academics',
                    'label_ar' => 'البرامج الأكاديمية',
                    'type' => 'custom_url',
                    'url_en' => '/academics',
                    'url_ar' => '/ar/academics',
                    'sort_order' => 1,
                    'is_active' => true,
                ]);
                MenuItem::query()->create([
                    'menu_id' => $menu->id,
                    'faculty_id' => $faculty->id,
                    'parent_id' => $academics->id,
                    'label_en' => 'Undergraduate Programs',
                    'label_ar' => 'برامج البكالوريوس',
                    'type' => 'custom_url',
                    'url_en' => '/programs',
                    'url_ar' => '/ar/programs',
                    'sort_order' => 1,
                    'is_active' => true,
                ]);
                MenuItem::query()->create([
                    'menu_id' => $menu->id,
                    'faculty_id' => $faculty->id,
                    'label_en' => 'News & Events',
                    'label_ar' => 'الأخبار والفعاليات',
                    'type' => 'custom_url',
                    'url_en' => '/news',
                    'url_ar' => '/ar/news',
                    'sort_order' => 2,
                    'is_active' => true,
                ]);
            }

            $category = NewsCategory::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'announcements'],
                [
                    'name_en' => 'Academic Announcements',
                    'name_ar' => 'الإعلانات الأكاديمية',
                    'slug_ar' => 'announcements-ar',
                    'sort_order' => 1,
                ]
            );

            $tag = NewsTag::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug' => 'msa-excellence'],
                ['name_en' => 'MSA Excellence', 'name_ar' => 'تميز MSA']
            );

            $newsItem = News::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'spring-academic-showcase'],
                [
                    'category_id' => $category->id,
                    'title_en' => '[Demo] '.$faculty->short_name_en.' Annual Innovation & Research Showcase',
                    'title_ar' => '[تجريبي] المعرض السنوي للابتكار والبحث العلمي — '.$faculty->short_name_ar,
                    'slug_ar' => 'spring-academic-showcase-ar',
                    'excerpt_en' => 'Students and faculty present applied graduation projects and international research collaborations.',
                    'excerpt_ar' => 'يستعرض الطلاب وأعضاء هيئة التدريس مشاريع التخرج التطبيقية والأبحاث الدولية.',
                    'content_en' => '<p>Welcome to the demo news article highlighting student innovation at '.$faculty->name_en.'.</p>',
                    'content_ar' => '<p>مقال تجريبي يسلط الضوء على ابتكارات الطلاب في '.$faculty->name_ar.'.</p>',
                    'status' => 'published',
                    'is_featured' => true,
                    'author_id' => $superAdmin->id,
                    'approved_by' => $superAdmin->id,
                    'published_at' => now()->subDays(rand(1, 20)),
                ]
            );
            $newsItem->tags()->syncWithoutDetaching([$tag->id]);

            Event::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'open-day-orientation'],
                [
                    'title_en' => '[Demo] '.$faculty->short_name_en.' Open Day & Campus Tour',
                    'title_ar' => '[تجريبي] اليوم المفتوح وجولة الحرم الجامعي — '.$faculty->short_name_ar,
                    'slug_ar' => 'open-day-orientation-ar',
                    'summary_en' => 'Meet faculty deans, tour laboratories, and explore dual-degree opportunities.',
                    'summary_ar' => 'التقِ بعمداء الكليات وقم بجولة في المعامل واستكشف فرص الشهادة المزدوجة.',
                    'description_en' => '<p>Join us for an interactive orientation session for prospective students and families.</p>',
                    'description_ar' => '<p>انضم إلينا في جلسة تعريفية تفاعلية للطلاب الجدد وأولياء الأمور.</p>',
                    'starts_at' => now()->addDays(12),
                    'ends_at' => now()->addDays(12)->addHours(4),
                    'location_en' => 'MSA University Main Campus, Building '.$faculty->code,
                    'location_ar' => 'الحرم الرئيسي لجامعة MSA، مبنى '.$faculty->code,
                    'organizer_en' => $faculty->name_en.' Admissions Office',
                    'organizer_ar' => 'مكتب القبول — '.$faculty->name_ar,
                    'status' => 'published',
                    'is_featured' => true,
                    'author_id' => $superAdmin->id,
                    'published_at' => now(),
                ]
            );

            Research::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'applied-research-initiative'],
                [
                    'department_id' => $dept->id,
                    'title_en' => '[Demo] Sustainable Innovation Research Initiative',
                    'title_ar' => '[تجريبي] مبادرة البحث العلمي للابتكار المستدام',
                    'slug_ar' => 'applied-research-initiative-ar',
                    'abstract_en' => 'Peer-reviewed interdisciplinary publication produced by faculty researchers.',
                    'abstract_ar' => 'بحث علمي محكم متعدد التخصصات مقدم من باحثي الكلية.',
                    'authors_en' => 'Dr. Hany Farid, Dr. Salma Nabil',
                    'authors_ar' => 'د. هاني فريد، د. سلمى نبيل',
                    'journal_en' => 'International Journal of Academic Innovation',
                    'journal_ar' => 'المجلة الدولية للابتكار الأكاديمي',
                    'publication_year' => 2026,
                    'status' => 'published',
                    'author_id' => $superAdmin->id,
                ]
            );

            Facility::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'slug_en' => 'innovation-laboratory'],
                [
                    'department_id' => $dept->id,
                    'name_en' => '[Demo] '.$faculty->short_name_en.' Innovation Laboratory',
                    'name_ar' => '[تجريبي] معمل الابتكار — '.$faculty->short_name_ar,
                    'slug_ar' => 'innovation-laboratory-ar',
                    'description_en' => '<p>State-of-the-art teaching and research facility equipped for hands-on learning.</p>',
                    'description_ar' => '<p>معمل تعليمي وبحثي حديث مجهز للتدريب العملي.</p>',
                    'location_en' => 'Building '.$faculty->code.', Floor 2',
                    'location_ar' => 'مبنى '.$faculty->code.'، الدور الثاني',
                    'capacity' => 45,
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );

            Accreditation::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'certificate_number' => 'NAQAAE-'.$faculty->code.'-2026'],
                [
                    'title_en' => '[Demo] NAQAAE & UK Partner Validation',
                    'title_ar' => '[تجريبي] اعتماد الهيئة القومية لضمان جودة التعليم والاعتماد والشريك البريطاني',
                    'body_en' => 'NAQAAE / University of Greenwich / University of Bedfordshire',
                    'body_ar' => 'الهيئة القومية لضمان جودة التعليم والاعتماد / الجامعات البريطانية الشريكة',
                    'granted_at' => now()->subYear()->toDateString(),
                    'expires_at' => now()->addYears(4)->toDateString(),
                    'summary_en' => 'Full institutional and program accreditation demonstrating academic quality.',
                    'summary_ar' => 'اعتماد مؤسسي وبرامجي كامل يعكس جودة التعليم الأكاديمي.',
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );

            Faq::query()->updateOrCreate(
                ['faculty_id' => $faculty->id, 'question_en' => 'How do students apply for the UK dual degree?'],
                [
                    'category_en' => 'Admissions',
                    'category_ar' => 'القبول والتسجيل',
                    'question_ar' => 'كيف يتقدم الطلاب للحصول على الشهادة البريطانية المزدوجة؟',
                    'answer_en' => '<p>All enrolled students meeting MSA and UK partner progression criteria automatically qualify for dual certification.</p>',
                    'answer_ar' => '<p>يتأهل جميع الطلاب الملتحقين والمستوفين لمعايير التقدم الأكاديمي تلقائياً للحصول على الشهادة المزدوجة.</p>',
                    'status' => 'published',
                    'sort_order' => 1,
                ]
            );
        }

        // Global defaults for System Settings & Global SEO & Global Analytics
        $globalSettings = [
            ['group' => 'general', 'key' => 'institution_name_en', 'value' => 'MSA University — October University for Modern Sciences and Arts', 'type' => 'string'],
            ['group' => 'general', 'key' => 'institution_name_ar', 'value' => 'جامعة أكتوبر للعلوم الحديثة والآداب (MSA)', 'type' => 'string'],
            ['group' => 'general', 'key' => 'support_email', 'value' => 'cms-support@msa.edu.eg', 'type' => 'string'],
            ['group' => 'appearance', 'key' => 'primary_color', 'value' => '#0B1F3A', 'type' => 'string'],
            ['group' => 'appearance', 'key' => 'secondary_color', 'value' => '#C8A45D', 'type' => 'string'],
            ['group' => 'appearance', 'key' => 'default_theme', 'value' => 'light', 'type' => 'string'],
            ['group' => 'localization', 'key' => 'default_locale', 'value' => 'en', 'type' => 'string'],
            ['group' => 'media', 'key' => 'max_upload_kb', 'value' => '15360', 'type' => 'integer'],
            ['group' => 'media', 'key' => 'generate_webp', 'value' => '1', 'type' => 'boolean'],
            ['group' => 'security', 'key' => 'require_2fa_for_admins', 'value' => '0', 'type' => 'boolean'],
            ['group' => 'security', 'key' => 'session_lifetime_minutes', 'value' => '120', 'type' => 'integer'],
            ['group' => 'maintenance', 'key' => 'global_maintenance_mode', 'value' => '0', 'type' => 'boolean'],
        ];

        foreach ($globalSettings as $setting) {
            SystemSetting::query()->updateOrCreate(
                ['group' => $setting['group'], 'key' => $setting['key']],
                ['value' => $setting['value'], 'type' => $setting['type'], 'is_encrypted' => false]
            );
        }

        SeoSetting::query()->firstOrCreate(
            ['faculty_id' => null],
            [
                'default_meta_title_en' => 'MSA University Faculties',
                'default_meta_title_ar' => 'كليات جامعة MSA',
                'default_meta_description_en' => 'Official multi-faculty academic portal for MSA University.',
                'default_meta_description_ar' => 'البوابة الأكاديمية الرسمية لكليات جامعة MSA.',
                'robots_txt' => "User-agent: *\nDisallow: /admin\nAllow: /\n",
                'sitemap_enabled' => true,
                'hreflang_enabled' => true,
            ]
        );

        foreach (array_keys(config('cms.analytics_providers', [])) as $provider) {
            AnalyticsSetting::query()->firstOrCreate(
                ['faculty_id' => null, 'provider' => $provider],
                [
                    'is_enabled' => false,
                    'consent_required' => true,
                    'public_config' => [],
                ]
            );
        }

        $this->call([
            MsaFacultiesIdentitySeeder::class,
            EngineeringShowcaseSeeder::class,
            ComputerScienceShowcaseSeeder::class,
            DentistryShowcaseSeeder::class,
            OfficialMsaMediaSeeder::class,
        ]);
    }
}
