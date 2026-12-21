<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\News;
use App\Models\Page;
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

        return view('public.faculty-placeholder', ['faculty' => $faculty]);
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
