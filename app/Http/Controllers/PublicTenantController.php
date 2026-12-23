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
        $faculty = $this->requireFaculty();

        return $this->renderFacultyHome($faculty);
    }

    public function renderFacultyHome(Faculty $faculty): View
    {
        $shell = $this->sharedShellData($faculty);

        $departments = Department::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->withCount('academicPrograms')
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
            ->orderByRaw('COALESCE(starts_at, published_at) DESC')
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

        return view('public.faculties.editorial-home', array_merge($shell, [
            'departments' => $departments,
            'facilities' => $facilities,
            'accreditations' => $accreditations,
            'news' => $news,
            'events' => $events,
            'research' => $research,
            'faqs' => $faqs,
        ]));
    }

    public function about(): View
    {
        $faculty = $this->requireFaculty();
        $departments = Department::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->withCount('academicPrograms')
            ->orderBy('sort_order')
            ->get();
        $accreditations = Accreditation::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get();
        $faqs = Faq::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get();

        return view('public.pages.about', array_merge($this->sharedShellData($faculty), [
            'departments' => $departments,
            'accreditations' => $accreditations,
            'faqs' => $faqs,
        ]));
    }

    public function programsIndex(): View
    {
        $faculty = $this->requireFaculty();

        return view('public.pages.programs-index', $this->sharedShellData($faculty));
    }

    public function facilitiesIndex(): View
    {
        $faculty = $this->requireFaculty();
        $facilities = Facility::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with(['department', 'featuredImage'])
            ->orderBy('sort_order')
            ->get();

        return view('public.pages.facilities-index', array_merge($this->sharedShellData($faculty), [
            'facilities' => $facilities,
        ]));
    }

    public function researchIndex(): View
    {
        $faculty = $this->requireFaculty();
        $researchList = Research::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with('department')
            ->orderByDesc('publication_year')
            ->paginate(10);

        return view('public.pages.research-index', array_merge($this->sharedShellData($faculty), [
            'researchList' => $researchList,
        ]));
    }

    public function staffIndex(): View
    {
        $faculty = $this->requireFaculty();
        $departments = Department::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->orderBy('sort_order')
            ->get();
        $facultyMembers = $faculty->users()
            ->where('users.is_active', true)
            ->orderBy('users.name')
            ->limit(12)
            ->get();

        return view('public.pages.staff-index', array_merge($this->sharedShellData($faculty), [
            'departments' => $departments,
            'facultyMembers' => $facultyMembers,
        ]));
    }

    public function program(string $facultySlug, string $programSlug): View
    {
        $faculty = $this->requireFaculty();
        $program = AcademicProgram::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where(fn ($q) => $q->where('slug_en', $programSlug)->orWhere('slug_ar', $programSlug))
            ->with(['department', 'featuredImage'])
            ->firstOrFail();

        return view('public.pages.program-show', array_merge($this->sharedShellData($faculty), [
            'program' => $program,
        ]));
    }

    public function newsIndex(): View
    {
        $faculty = $this->requireFaculty();
        $articles = News::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with(['category', 'featuredImage', 'author'])
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('public.pages.news-index', array_merge($this->sharedShellData($faculty), [
            'articles' => $articles,
        ]));
    }

    public function newsShow(string $facultySlug, string $newsSlug): View
    {
        $faculty = $this->requireFaculty();
        $article = News::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where(fn ($q) => $q->where('slug_en', $newsSlug)->orWhere('slug_ar', $newsSlug))
            ->with(['category', 'tags', 'featuredImage', 'author'])
            ->firstOrFail();

        $relatedNews = News::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.pages.news-show', array_merge($this->sharedShellData($faculty), [
            'article' => $article,
            'relatedNews' => $relatedNews,
        ]));
    }

    public function eventsIndex(): View
    {
        $faculty = $this->requireFaculty();
        $eventsList = Event::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->orderByRaw('COALESCE(starts_at, published_at) DESC')
            ->paginate(10);

        return view('public.pages.events-index', array_merge($this->sharedShellData($faculty), [
            'eventsList' => $eventsList,
        ]));
    }

    public function eventShow(string $facultySlug, string $eventSlug): View
    {
        $faculty = $this->requireFaculty();
        $event = Event::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where(fn ($q) => $q->where('slug_en', $eventSlug)->orWhere('slug_ar', $eventSlug))
            ->with(['featuredImage'])
            ->firstOrFail();

        return view('public.pages.event-show', array_merge($this->sharedShellData($faculty), [
            'event' => $event,
        ]));
    }

    public function pageShow(string $facultySlug, string $pageSlug): View
    {
        $faculty = $this->requireFaculty();
        $page = Page::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where(fn ($q) => $q->where('slug_en', $pageSlug)->orWhere('slug_ar', $pageSlug))
            ->with(['sections'])
            ->firstOrFail();

        $shell = $this->sharedShellData($faculty);
        $news = News::query()->where('faculty_id', $faculty->id)->where('status', 'published')->orderByDesc('published_at')->limit(3)->get();
        $events = Event::query()->where('faculty_id', $faculty->id)->where('status', 'published')->orderBy('starts_at')->limit(3)->get();

        return view('public.pages.cms-page', array_merge($shell, [
            'page' => $page,
            'news' => $news,
            'events' => $events,
        ]));
    }

    public function robots(): Response
    {
        $faculty = $this->requireFaculty();

        $seo = SeoSetting::query()->where('faculty_id', $faculty->id)->first();
        $content = $seo?->robots_txt ?: "User-agent: *\nDisallow: /admin\nAllow: /\n";

        if (! $seo || $seo->sitemap_enabled) {
            $content = rtrim($content)."\nSitemap: ".url('/faculty/'.$faculty->slug.'/sitemap.xml')."\n";
        }

        return response($content, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }

    public function sitemap(): Response
    {
        $faculty = $this->requireFaculty();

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

        AcademicProgram::query()->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->get()
            ->each(function (AcademicProgram $prog) use (&$urls, $baseUrl): void {
                $urls[] = ['loc' => $baseUrl.'/programs/'.$prog->slug_en, 'lastmod' => $prog->updated_at?->toAtomString()];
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

    private function requireFaculty(): Faculty
    {
        $faculty = $this->tenantContext->faculty();
        if (! $faculty) {
            abort(404);
        }

        return $faculty;
    }

    /**
     * @return array<string, mixed>
     */
    private function sharedShellData(Faculty $faculty): array
    {
        $programs = AcademicProgram::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->with(['department', 'featuredImage'])
            ->orderBy('sort_order')
            ->get();

        $publishedPages = Page::query()
            ->where('faculty_id', $faculty->id)
            ->where('status', 'published')
            ->where('is_homepage', false)
            ->orderBy('sort_order')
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

        return [
            'faculty' => $faculty,
            'programs' => $programs,
            'publishedPages' => $publishedPages,
            'primaryMenu' => $primaryMenu,
            'seo' => $seo,
            'consentRequired' => $consentRequired,
        ];
    }
}
