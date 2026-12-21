<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * @return array<string, array{label_en: string, label_ar: string, actions: list<string>}>
     */
    public static function permissionMatrix(): array
    {
        return [
            'faculties' => [
                'label_en' => 'Faculties',
                'label_ar' => 'الكليات',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'manage_settings'],
            ],
            'users' => [
                'label_en' => 'Users',
                'label_ar' => 'المستخدمون',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'export'],
            ],
            'roles' => [
                'label_en' => 'Roles & Permissions',
                'label_ar' => 'الأدوار والصلاحيات',
                'actions' => ['view', 'create', 'edit', 'delete'],
            ],
            'pages' => [
                'label_en' => 'Pages & Builder',
                'label_ar' => 'الصفحات وبناء الأقسام',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish', 'approve'],
            ],
            'menus' => [
                'label_en' => 'Navigation Menus',
                'label_ar' => 'قوائم التنقل',
                'actions' => ['view', 'create', 'edit', 'delete'],
            ],
            'departments' => [
                'label_en' => 'Departments',
                'label_ar' => 'الأقسام الأكاديمية',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish'],
            ],
            'programs' => [
                'label_en' => 'Academic Programs',
                'label_ar' => 'البرامج الأكاديمية',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish'],
            ],
            'news' => [
                'label_en' => 'News',
                'label_ar' => 'الأخبار',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish', 'approve', 'export'],
            ],
            'events' => [
                'label_en' => 'Events',
                'label_ar' => 'الفعاليات',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish', 'approve', 'export'],
            ],
            'media' => [
                'label_en' => 'Media Library',
                'label_ar' => 'مكتبة الوسائط',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore'],
            ],
            'research' => [
                'label_en' => 'Research',
                'label_ar' => 'البحث العلمي',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish'],
            ],
            'facilities' => [
                'label_en' => 'Facilities & Labs',
                'label_ar' => 'المعامل والمرافق',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish'],
            ],
            'accreditations' => [
                'label_en' => 'Accreditations',
                'label_ar' => 'الاعتمادات الأكاديمية',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish'],
            ],
            'faqs' => [
                'label_en' => 'FAQs',
                'label_ar' => 'الأسئلة الشائعة',
                'actions' => ['view', 'create', 'edit', 'delete', 'restore', 'publish'],
            ],
            'seo' => [
                'label_en' => 'SEO & Redirects',
                'label_ar' => 'تحسين محركات البحث',
                'actions' => ['view', 'edit', 'manage_settings'],
            ],
            'analytics' => [
                'label_en' => 'Analytics & Tracking',
                'label_ar' => 'التحليلات والتتبع',
                'actions' => ['view', 'export', 'manage_settings'],
            ],
            'activity_logs' => [
                'label_en' => 'Activity Logs',
                'label_ar' => 'سجل النشاط',
                'actions' => ['view', 'export'],
            ],
            'settings' => [
                'label_en' => 'System Settings',
                'label_ar' => 'إعدادات النظام',
                'actions' => ['view', 'manage_settings'],
            ],
        ];
    }

    public function run(): void
    {
        $actionLabels = [
            'view' => ['View', 'عرض'],
            'create' => ['Create', 'إنشاء'],
            'edit' => ['Edit', 'تعديل'],
            'delete' => ['Delete', 'حذف'],
            'restore' => ['Restore', 'استعادة'],
            'publish' => ['Publish', 'نشر'],
            'approve' => ['Approve', 'اعتماد'],
            'export' => ['Export', 'تصدير'],
            'manage_settings' => ['Manage Settings', 'إدارة الإعدادات'],
        ];

        $allPermissionIds = [];

        foreach (self::permissionMatrix() as $module => $meta) {
            foreach ($meta['actions'] as $action) {
                $name = $module.'.'.$action;
                $perm = Permission::query()->updateOrCreate(
                    ['name' => $name],
                    [
                        'module' => $module,
                        'action' => $action,
                        'display_name_en' => $actionLabels[$action][0].' '.$meta['label_en'],
                        'display_name_ar' => $actionLabels[$action][1].' '.$meta['label_ar'],
                    ]
                );
                $allPermissionIds[$name] = $perm->id;
            }
        }

        $roles = [
            [
                'slug' => Role::SUPER_ADMIN,
                'name' => 'Super Admin',
                'display_name_en' => 'Super Admin',
                'display_name_ar' => 'مدير النظام الأعلى',
                'description_en' => 'Full unrestricted access across the entire MSA University CMS platform.',
                'description_ar' => 'صلاحيات كاملة غير مقيدة على مستوى جميع كليات وإعدادات جامعة MSA.',
                'scope' => Role::SCOPE_GLOBAL,
                'is_system' => true,
                'level' => 1000,
                'permissions' => array_keys($allPermissionIds),
            ],
            [
                'slug' => Role::E_CONTENT_ADMIN,
                'name' => 'E-Content Admin',
                'display_name_en' => 'E-Content Admin',
                'display_name_ar' => 'مدير المحتوى الإلكتروني',
                'description_en' => 'University-wide editorial, SEO, analytics, and multi-faculty content governance.',
                'description_ar' => 'إدارة المحتوى الرقمي وتحسين محركات البحث والتحليلات على مستوى جميع الكليات.',
                'scope' => Role::SCOPE_GLOBAL,
                'is_system' => true,
                'level' => 800,
                'permissions' => array_values(array_filter(
                    array_keys($allPermissionIds),
                    static fn (string $perm): bool => ! str_starts_with($perm, 'roles.') && $perm !== 'settings.manage_settings'
                )),
            ],
            [
                'slug' => Role::FACULTY_ADMIN,
                'name' => 'Faculty Admin',
                'display_name_en' => 'Faculty Admin',
                'display_name_ar' => 'مدير الكلية',
                'description_en' => 'Complete administration of assigned faculty websites, content, staff and settings.',
                'description_ar' => 'إدارة كاملة لموقع الكلية المخصصة والمحتوى والفريق والإعدادات.',
                'scope' => Role::SCOPE_FACULTY,
                'is_system' => true,
                'level' => 500,
                'permissions' => array_values(array_filter(
                    array_keys($allPermissionIds),
                    static fn (string $perm): bool => ! in_array($perm, [
                        'faculties.create',
                        'faculties.delete',
                        'faculties.restore',
                        'roles.create',
                        'roles.edit',
                        'roles.delete',
                        'settings.manage_settings',
                    ], true)
                )),
            ],
            [
                'slug' => Role::CONTENT_REVIEWER,
                'name' => 'Content Reviewer',
                'display_name_en' => 'Content Reviewer',
                'display_name_ar' => 'مراجع المحتوى',
                'description_en' => 'Reviews, approves, and publishes faculty content submitted by editors.',
                'description_ar' => 'مراجعة واعتماد ونشر المحتوى المقدم من محرري الكلية.',
                'scope' => Role::SCOPE_FACULTY,
                'is_system' => true,
                'level' => 300,
                'permissions' => [
                    'pages.view', 'pages.edit', 'pages.approve', 'pages.publish',
                    'menus.view', 'menus.edit',
                    'departments.view', 'departments.edit', 'departments.publish',
                    'programs.view', 'programs.edit', 'programs.publish',
                    'news.view', 'news.edit', 'news.approve', 'news.publish',
                    'events.view', 'events.edit', 'events.approve', 'events.publish',
                    'media.view', 'media.edit',
                    'research.view', 'research.edit', 'research.publish',
                    'facilities.view', 'facilities.edit', 'facilities.publish',
                    'accreditations.view', 'accreditations.edit', 'accreditations.publish',
                    'faqs.view', 'faqs.edit', 'faqs.publish',
                    'seo.view', 'seo.edit',
                    'activity_logs.view',
                ],
            ],
            [
                'slug' => Role::CONTENT_EDITOR,
                'name' => 'Content Editor',
                'display_name_en' => 'Content Editor',
                'display_name_ar' => 'محرر المحتوى',
                'description_en' => 'Creates and edits bilingual pages, news, events, and academic modules for review.',
                'description_ar' => 'إنشاء وتعديل الصفحات والأخبار والفعاليات والمحتوى الأكاديمي ثنائي اللغة للمراجعة.',
                'scope' => Role::SCOPE_FACULTY,
                'is_system' => true,
                'level' => 200,
                'permissions' => [
                    'pages.view', 'pages.create', 'pages.edit',
                    'menus.view',
                    'departments.view', 'departments.create', 'departments.edit',
                    'programs.view', 'programs.create', 'programs.edit',
                    'news.view', 'news.create', 'news.edit',
                    'events.view', 'events.create', 'events.edit',
                    'media.view', 'media.create', 'media.edit',
                    'research.view', 'research.create', 'research.edit',
                    'facilities.view', 'facilities.create', 'facilities.edit',
                    'accreditations.view', 'accreditations.create', 'accreditations.edit',
                    'faqs.view', 'faqs.create', 'faqs.edit',
                    'seo.view',
                ],
            ],
            [
                'slug' => Role::ANALYST,
                'name' => 'Analyst',
                'display_name_en' => 'Analyst',
                'display_name_ar' => 'محلل البيانات',
                'description_en' => 'Read-only access to dashboards, analytics metrics, exports, and audit trails.',
                'description_ar' => 'صلاحية قراءة وتصدير للوحات التحليلات والتقارير وسجل النشاط.',
                'scope' => Role::SCOPE_FACULTY,
                'is_system' => true,
                'level' => 100,
                'permissions' => [
                    'faculties.view',
                    'pages.view',
                    'departments.view',
                    'programs.view',
                    'news.view', 'news.export',
                    'events.view', 'events.export',
                    'research.view',
                    'analytics.view', 'analytics.export',
                    'activity_logs.view', 'activity_logs.export',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            $permNames = $roleData['permissions'];
            unset($roleData['permissions']);

            $role = Role::query()->updateOrCreate(['slug' => $roleData['slug']], $roleData);
            $syncIds = array_values(array_intersect_key($allPermissionIds, array_flip($permNames)));
            $role->permissions()->sync($syncIds);
        }
    }
}
