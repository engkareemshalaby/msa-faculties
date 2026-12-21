<?php

namespace App\Http\Controllers;

use App\Models\AcademicProgram;
use App\Models\Accreditation;
use App\Models\AnalyticsSetting;
use App\Models\Department;
use App\Models\Event;
use App\Models\Facility;
use App\Models\Faculty;
use App\Models\Faq;
use App\Models\Menu;
use App\Models\News;
use App\Models\Page;
use App\Models\Research;
use App\Models\SeoSetting;
use App\Services\TenantContext;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PublicTenantController extends Controller
{
    public function __construct(private readonly TenantContext $tenantContext) {}

    public function home(): View
    {
        $faculty = $this->tenantContext->faculty();
        if (! $faculty) {
            abort(404);
        }

        return $this->renderFacultyHome($faculty);
    }

    public function renderFacultyHome(Faculty $faculty): View
    {
        $departments = Department::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->withCount('academicPrograms')
            ->orderBy('sort_order')
            ->get();

        $programs = AcademicProgram::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with('department')
            ->orderBy('sort_order')
            ->get();

        $facilities = Facility::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with('department')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $accreditations = Accreditation::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get();

        $news = News::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with(['category', 'featuredImage'])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get();

        $events = Event::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->orderBy('starts_at')
            ->limit(4)
            ->get();

        $research = Research::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with('department')
            ->orderByDesc('publication_year')
            ->limit(4)
            ->get();

        $faqs = Faq::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->limit(6)
            ->get();

        $primaryMenu = Menu::query()
            ->where('faculty_id', $faculty->id)
            ->where('is_active', true)
            ->with(['rootItems.children'])
            ->first();

        $seo = SeoSetting::query()->where('faculty_id', $faculty->id)->first();
        $consentRequired = AnalyticsSetting::query()
            ->where(fn ($q) => $q->where('faculty_id', $faculty->id)->orWhereNull('faculty_id'))
            ->where('is_enabled', true)
            ->where('consent_required', true)
            ->exists();

        $template = $faculty->homepage_layout['template'] ?? ($faculty->slug === 'engineering' ? 'engineering_architectural' : 'academic_flagship');

        return view('public.templates.engineering', [
            'faculty' => $faculty,
            'template' => $template,
            'departments' => $departments,
            'programs' => $programs,
            'facilities' => $facilities,
            'accreditations' => $accreditations,
            'news' => $news,
            'events' => $events,
            'research' => $research,
            'faqs' => $faqs,
            'primaryMenu' => $primaryMenu,
            'seo' => $seo,
            'consentRequired' => $consentRequired,
        ]);
    }

    public function robots(): Response
    {
        $faculty = $this->tenantContext->faculty();
        if (! $faculty) {
            abort(404);
        }

        $seo = SeoSetting::query()->where('faculty_id', $faculty->id)->first();
        $content = $seo?->robots_txt ?: "User-agent: *\nDisallow: /admin\nAllow: /\n";

        if (! $seo || $seo->sitemap_enabled) {
            $content = rtrim($content)."\nSitemap: ".url('/faculty/'.$faculty->slug.'/sitemap.xml')."\n";
        }

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $faculty = $this->tenantContext->faculty();
        if (! $faculty) {
            abort(404);
        }

        $baseUrl = url('/faculty/'.$faculty->slug);
        $urls = [
            ['loc' => $baseUrl, 'lastmod' => $faculty->updated_at?->toAtomString()],
        ];

        Page::query()->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where('no_index', false)
            ->get()
            ->each(function (Page $page) use (&$urls, $baseUrl): void {
                $urls[] = ['loc' => $baseUrl.'/'.$page->slug_en, 'lastmod' => $page->updated_at?->toAtomString()];
            });

        News::query()->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where('no_index', false)
            ->get()
            ->each(function (News $item) use (&$urls, $baseUrl): void {
                $urls[] = ['loc' => $baseUrl.'/news/'.$item->slug_en, 'lastmod' => $item->updated_at?->toAtomString()];
            });

        Event::query()->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->get()
            ->each(function (Event $event) use (&$urls, $baseUrl): void {
                $urls[] = ['loc' => $baseUrl.'/events/'.$event->slug_en, 'lastmod' => $event->updated_at?->toAtomString()];
            });

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.e($u['loc']).'</loc>';
            if (! empty($u['lastmod'])) {
                $xml .= '<lastmod>'.e($u['lastmod']).'</lastmod>';
            }
            $xml .= "</url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
