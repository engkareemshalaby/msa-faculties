<?php

namespace Tests\Feature;

use App\Models\AcademicProgram;
use App\Models\Domain;
use App\Models\Event;
use App\Models\Faculty;
use App\Models\FacultyUser;
use App\Models\News;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DemoFacultiesSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationAndDomainsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesAndPermissionsSeeder::class);
    }

    public function test_faculty_admin_cannot_switch_to_unauthorized_faculty_or_all_faculties(): void
    {
        $facultyA = Faculty::factory()->create(['slug' => 'cs']);
        $facultyB = Faculty::factory()->create(['slug' => 'engineering']);
        $role = Role::query()->where('slug', Role::FACULTY_ADMIN)->firstOrFail();

        $user = User::factory()->create(['is_active' => true]);
        FacultyUser::query()->create([
            'faculty_id' => $facultyA->id,
            'user_id' => $user->id,
            'role_id' => $role->id,
            'is_primary' => true,
        ]);

        $this->actingAs($user)
            ->post('/admin/context/faculty', ['faculty_id' => $facultyB->id])
            ->assertForbidden();

        $this->actingAs($user)
            ->post('/admin/context/faculty', ['faculty_id' => 'all'])
            ->assertForbidden();
    }

    public function test_faculty_admin_cannot_access_or_modify_other_faculty_records(): void
    {
        $facultyA = Faculty::factory()->create();
        $facultyB = Faculty::factory()->create();
        $role = Role::query()->where('slug', Role::FACULTY_ADMIN)->firstOrFail();

        $userA = User::factory()->create(['is_active' => true]);
        FacultyUser::query()->create([
            'faculty_id' => $facultyA->id,
            'user_id' => $userA->id,
            'role_id' => $role->id,
            'is_primary' => true,
        ]);

        $pageB = Page::factory()->create(['faculty_id' => $facultyB->id]);
        $newsB = News::factory()->create(['faculty_id' => $facultyB->id]);

        $this->actingAs($userA)->get('/admin/pages/'.$pageB->id.'/edit')->assertForbidden();
        $this->actingAs($userA)->delete('/admin/pages/'.$pageB->id)->assertForbidden();
        $this->actingAs($userA)->get('/admin/news/'.$newsB->id.'/edit')->assertForbidden();
        $this->actingAs($userA)->delete('/admin/news/'.$newsB->id)->assertForbidden();
    }

    public function test_host_based_tenant_resolution_and_maintenance_mode(): void
    {
        $faculty = Faculty::factory()->create([
            'slug' => 'cs',
            'name_en' => 'Faculty of Computer Science',
            'is_active' => true,
            'maintenance_mode' => false,
        ]);

        Domain::query()->create([
            'faculty_id' => $faculty->id,
            'domain' => 'cs.msa.test',
            'is_primary' => true,
            'is_active' => true,
        ]);

        // Known active domain resolves
        $this->get('http://cs.msa.test/')
            ->assertOk()
            ->assertSee('Faculty of Computer Science');

        // Unknown domain is rejected
        $this->get('http://unknown-faculty.msa.test/')
            ->assertNotFound();

        // Maintenance mode returns 503
        $faculty->update(['maintenance_mode' => true]);
        $this->get('http://cs.msa.test/')->assertStatus(503);
    }

    public function test_local_dev_faculty_urls_and_seo_endpoints(): void
    {
        $faculty = Faculty::factory()->create(['slug' => 'engineering', 'is_active' => true]);
        Page::factory()->create(['faculty_id' => $faculty->id, 'slug_en' => 'about', 'status' => 'published', 'no_index' => false]);
        Page::factory()->create(['faculty_id' => $faculty->id, 'slug_en' => 'secret-draft', 'status' => 'draft', 'no_index' => false]);

        $this->get('/faculty/engineering')->assertOk();
        $this->get('/faculty/nonexistent')->assertNotFound();

        $this->get('/faculty/engineering/robots.txt')
            ->assertOk()
            ->assertSee('Disallow: /admin')
            ->assertSee('sitemap.xml');

        $this->get('/faculty/engineering/sitemap.xml')
            ->assertOk()
            ->assertSee('/faculty/engineering/about')
            ->assertDontSee('secret-draft');
    }

    public function test_engineering_showcase_template_renders_bilingual_content(): void
    {
        $this->seed(DemoFacultiesSeeder::class);

        $this->get('/faculty/engineering')
            ->assertOk()
            ->assertSee('Architectural Systems Engineering')
            ->assertSee('Mechatronics Systems Engineering')
            ->assertSee('University of Greenwich');

        $this->withSession(['locale' => 'ar'])
            ->get('/faculty/engineering')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('كلية الهندسة')
            ->assertSee('هندسة النظم المعمارية');
    }

    public function test_all_eleven_official_msa_faculties_render_with_official_logos_and_colors(): void
    {
        $this->seed(DemoFacultiesSeeder::class);

        $expected = [
            'dentistry' => ['#095683', 'images/branding/faculties/dentistry.png', 'data-pub-3d-scene="dentistry_arch"'],
            'physical-therapy' => ['#718637', 'images/branding/faculties/physical-therapy.png', 'data-pub-3d-scene="pt_kinematics"'],
            'pharmacy' => ['#0F8F46', 'images/branding/faculties/pharmacy.png', 'data-pub-3d-scene="pharmacy_molecular"'],
            'biotechnology' => ['#45499F', 'images/branding/faculties/biotechnology.png', 'data-pub-3d-scene="biotech_dna"'],
            'nutrition' => ['#BC9D85', 'images/branding/faculties/nutrition.png', 'data-pub-3d-scene="nutrition_botanical"'],
            'engineering' => ['#DCA127', 'images/branding/faculties/engineering.png', 'data-pub-3d-scene="engineering_robotics"'],
            'cs' => ['#6FCCDD', 'images/branding/faculties/cs.png', 'data-pub-3d-scene="cs_neural"'],
            'arts-design' => ['#AB4C9D', 'images/branding/faculties/arts-design.png', 'data-pub-3d-scene="arts_sculpture"'],
            'management' => ['#08799B', 'images/branding/faculties/management.png', 'data-pub-3d-scene="management_dataviz"'],
            'mass-communication' => ['#F15A25', 'images/branding/faculties/mass-communication.png', 'data-pub-3d-scene="media_lens"'],
            'languages' => ['#AB1F24', 'images/branding/faculties/languages.png', 'data-pub-3d-scene="languages_typography"'],
        ];

        $this->assertSame(11, Faculty::query()->whereIn('slug', array_keys($expected))->count());

        foreach ($expected as $slug => [$hex, $logo, $signature]) {
            $expectedHeroImg = $slug === 'nutrition'
                ? 'images/faculties/official/nutrition-lab-1.webp'
                : 'images/faculties/'.$slug.'.webp';

            $this->get('/faculty/'.$slug)
                ->assertOk()
                ->assertSee('--pub-accent: '.$hex, false)
                ->assertSee($logo, false)
                ->assertSee($expectedHeroImg, false)
                ->assertDontSee('msa-logo-wide.png', false)
                ->assertSee($signature, false);
        }

        // Verify official curated MSA program photos, certificates, partner logos, and new Research/Staff internal pages
        $this->get('/faculty/engineering')
            ->assertOk()
            ->assertSee('images/faculties/official/eng-ase.webp', false)
            ->assertSee('images/faculties/official/eng-mse.webp', false)
            ->assertSee('images/branding/partners/university-of-greenwich.webp', false)
            ->assertSee('images/branding/partners/federation-arab-engineers.webp', false)
            ->assertSee('images/faculties/official/msa-greenwich-graduates.webp', false);

        $this->get('/faculty/engineering/about')
            ->assertOk()
            ->assertSee('images/faculties/official/eng-cert-fae.webp', false);

        $this->get('/faculty/engineering/research')
            ->assertOk()
            ->assertSee('Research Publications');

        $this->get('/faculty/engineering/staff')
            ->assertOk()
            ->assertSee('Faculty Leadership');

        $this->get('/faculty/cs/about')
            ->assertOk()
            ->assertSee('images/faculties/official/cs-cert-naqaae.webp', false)
            ->assertSee('images/faculties/official/cs-dean-ali-bastawissy.webp', false);

        $this->get('/faculty/physical-therapy/about')
            ->assertOk()
            ->assertSee('images/faculties/official/pt-dean.webp', false);
    }

    public function test_public_internal_pages_and_strict_cross_tenant_isolation(): void
    {
        $this->seed(DemoFacultiesSeeder::class);

        $eng = Faculty::query()->where('slug', 'engineering')->firstOrFail();
        $cs = Faculty::query()->where('slug', 'cs')->firstOrFail();

        $engProgram = AcademicProgram::query()->where('faculty_id', $eng->id)->where('status', 'published')->firstOrFail();
        $engNews = News::factory()->create([
            'faculty_id' => $eng->id,
            'title_en' => 'Engineering Exclusive Innovation Update',
            'slug_en' => 'engineering-exclusive-innovation-update',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $engEvent = Event::query()->where('faculty_id', $eng->id)->where('status', 'published')->firstOrFail();

        $cmsPage = Page::factory()->create([
            'faculty_id' => $eng->id,
            'title_en' => 'About MSA Engineering',
            'slug_en' => 'about-engineering',
            'status' => 'published',
        ]);
        PageSection::query()->create([
            'page_id' => $cmsPage->id,
            'faculty_id' => $eng->id,
            'type' => 'rich_text',
            'title_en' => 'Our Mission',
            'content_en' => ['body' => '<p>Engineering excellence since 1996.</p>'],
            'sort_order' => 1,
            'is_enabled' => true,
        ]);

        $draftPage = Page::factory()->create([
            'faculty_id' => $eng->id,
            'slug_en' => 'internal-draft-only',
            'status' => 'draft',
        ]);

        // Public internal pages render cleanly (Pilot 4+ distinct internal layouts: About, Programs, Program Details, Facilities, News, Events, CMS Page)
        $this->get('/faculty/engineering/about')
            ->assertOk()
            ->assertSee('Faculty of Engineering')
            ->assertSee('Academic Departments');

        $this->get('/faculty/engineering/programs')
            ->assertOk()
            ->assertSee($engProgram->name_en);

        $this->get('/faculty/engineering/programs/'.$engProgram->slug_en)
            ->assertOk()
            ->assertSee($engProgram->name_en);

        $this->get('/faculty/engineering/facilities')
            ->assertOk()
            ->assertSee('Laboratories, Studios');

        $this->get('/faculty/engineering/news')->assertOk()->assertSee($engNews->title_en);
        $this->get('/faculty/engineering/news/'.$engNews->slug_en)->assertOk()->assertSee($engNews->title_en);

        $this->get('/faculty/engineering/events')->assertOk()->assertSee($engEvent->title_en);
        $this->get('/faculty/engineering/events/'.$engEvent->slug_en)->assertOk()->assertSee($engEvent->title_en);

        // Bilingual RTL verification on Pilot internal pages
        $this->withSession(['locale' => 'ar'])
            ->get('/faculty/engineering/about')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('كلية الهندسة');

        $this->withSession(['locale' => 'ar'])
            ->get('/faculty/engineering/facilities')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('المعامل المتخصصة');

        $this->get('/faculty/engineering/p/about-engineering')
            ->assertOk()
            ->assertSee('Our Mission')
            ->assertSee('Engineering excellence since 1996.');

        // Strict isolation: CS cannot access Engineering's program or news, and drafts return 404
        $this->get('/faculty/cs/programs/'.$engProgram->slug_en)->assertNotFound();
        $this->get('/faculty/cs/news/'.$engNews->slug_en)->assertNotFound();
        $this->get('/faculty/engineering/p/'.$draftPage->slug_en)->assertNotFound();
        $this->assertNotEquals($eng->id, $cs->id);
    }

    public function test_computer_science_and_dentistry_flagship_experiences_render_bilingually(): void
    {
        $this->seed(DemoFacultiesSeeder::class);

        // Computer Science Flagship (#6FCCDD, cs_neural, CSP/SEP/ICP, 140 credits)
        $this->get('/faculty/cs')
            ->assertOk()
            ->assertSee('--pub-accent: #6FCCDD', false)
            ->assertSee('data-pub-3d-scene="cs_neural"', false)
            ->assertSee('Computer Science Pathway (CSP)')
            ->assertSee('Software Engineering Pathway (SEP)')
            ->assertSee('Internet Computing Pathway (ICP)')
            ->assertSee('140');

        $this->get('/faculty/cs/about')->assertOk()->assertSee('University of Greenwich');
        $this->get('/faculty/cs/facilities')->assertOk()->assertSee('Artificial Intelligence & Deep Learning Lab');

        $this->withSession(['locale' => 'ar'])
            ->get('/faculty/cs')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('كلية علوم الحاسب')
            ->assertSee('مسار هندسة البرمجيات');

        // Dentistry Flagship (#095683, dentistry_arch, 420+ stations, 14 clinics, NAQAAE + ADEE)
        $this->withSession(['locale' => 'en'])
            ->get('/faculty/dentistry')
            ->assertOk()
            ->assertSee('--pub-accent: #095683', false)
            ->assertSee('data-pub-3d-scene="dentistry_arch"', false)
            ->assertSee('420+')
            ->assertSee('ADEE')
            ->assertSee('Bachelor of Oral & Dental Medicine and Surgery (BDS)');

        $this->get('/faculty/dentistry/about')->assertOk()->assertSee('NAQAAE');
        $this->get('/faculty/dentistry/facilities')->assertOk()->assertSee('Advanced Oral Radiology');

        $this->withSession(['locale' => 'ar'])
            ->get('/faculty/dentistry')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('كلية طب الأسنان')
            ->assertSee('مستشفى طب الفم والأسنان الجامعي');
    }

    public function test_engineering_renders_verified_official_content_from_migration_reference(): void
    {
        $this->seed(DemoFacultiesSeeder::class);

        // About page: Dean Prof. Dr. Nahed Sobhi, Vision/Mission, Values, Admission Certificates, RIBA Part 1 & both official certificates
        $this->withSession(['locale' => 'en'])
            ->get('/faculty/engineering/about')
            ->assertOk()
            ->assertSee('Prof. Dr. Nahed Sobhi')
            ->assertSee('eng-dean-nahed-sobhi.webp', false)
            ->assertSee('eng-cert-naqaae.webp', false)
            ->assertSee('eng-cert-fae.webp', false)
            ->assertSee('RIBA Part 1')
            ->assertSee('Egyptian Thanaweya Amma')
            ->assertSee('https://newcomers.msa.edu.eg/', false);

        // Programs index: 6 B.Sc. majors + 3 Postgraduate Sustainable Architecture pathways (FDES, ADES, MSc)
        $this->get('/faculty/engineering/programs')
            ->assertOk()
            ->assertSee('168')
            ->assertSee('165')
            ->assertSee('FDES')
            ->assertSee('ADES')
            ->assertSee('Master of Sciences in Sustainable Architecture Design');

        // Program details: ASE RIBA note + CSE 4 official elective tracks + verified PDF handbooks
        $this->get('/faculty/engineering/programs/bsc-architectural-systems-engineering')
            ->assertOk()
            ->assertSee('RIBA Part 1')
            ->assertSee('Prof. Dr. Maysa Omar')
            ->assertSee('ASE-student-handbook 2026-2027');

        $this->get('/faculty/engineering/programs/bsc-computer-systems-engineering')
            ->assertOk()
            ->assertSee('Dr. Samer Ibrahim Mohamed, FHEA, PMP, ITIL')
            ->assertSee('CSE 4531 Computer Vision')
            ->assertSee('CSE 5634 Deep Learning')
            ->assertSee('CSE-Program-Educational-Objectives.pdf');

        // Staff page: Dean + all department leaders + official staff directory link
        $this->get('/faculty/engineering/staff')
            ->assertOk()
            ->assertSee('Prof. Dr. Nahed Sobhi')
            ->assertSee('Assoc. Prof. Emad Helal')
            ->assertSee('Dr. Ahmed Mohamed Diaa Eldeen')
            ->assertSee('Dr. Mohamed Elsaed Hassan')
            ->assertSee('Prof. Mostafa Zaki')
            ->assertSee('apex.msa.edu.eg', false);

        // Research page: MSA Engineering Journal, Outstanding Hub, Achievement Books (no fabricated DOIs)
        $this->get('/faculty/engineering/research')
            ->assertOk()
            ->assertSee('MSA Engineering Journal')
            ->assertSee('https://msaeng.journals.ekb.eg/', false)
            ->assertSee('Engineering Outstanding Hub')
            ->assertSee('2024/2025')
            ->assertDontSee('10.1109/MSA.ENG');

        // Verified official news & conference event
        $this->get('/faculty/engineering/news')
            ->assertOk()
            ->assertSee('IBM Data Engineering Series')
            ->assertSee('Unconditional RIBA Part 1 Validation');

        $this->get('/faculty/engineering/events')
            ->assertOk()
            ->assertSee('Second Engineering Conference');
    }
}
