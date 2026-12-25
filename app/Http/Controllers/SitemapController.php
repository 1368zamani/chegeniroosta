<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Village;
use App\Models\SectionNews;
use Illuminate\Support\Facades\Response;

class SitemapController extends Controller
{
    public function sitemap()
    {
        $baseDomain = config('app.base_domain', 'chegeniroosta.ir');
        $scheme = request()->getScheme() . '://';

        $urls = [];

        // صفحه اصلی
        $urls[] = [
            'loc' => $scheme . $baseDomain . '/',
            'priority' => '1.0',
            'changefreq' => 'daily',
        ];

        // فهرست روستاها (صفحه HTML عمومی)
        $urls[] = [
            'loc' => $scheme . $baseDomain . '/villages.html',
            'priority' => '0.8',
            'changefreq' => 'weekly',
        ];

        // بخش‌ها
        $sections = Section::where('is_active', true)->get();
        foreach ($sections as $section) {
            $sub = $section->subdomain . '.' . $baseDomain;
            $urls[] = ['loc' => $scheme . $sub . '/', 'priority' => '0.9', 'changefreq' => 'daily'];
            $urls[] = ['loc' => $scheme . $sub . '/news', 'priority' => '0.8', 'changefreq' => 'daily'];
            if ($section->bakhshdar_name) {
                $urls[] = ['loc' => $scheme . $sub . '/bakhshdar', 'priority' => '0.6', 'changefreq' => 'monthly'];
            }
        }

        // روستاها
        $villages = Village::where('is_active', true)->get();
        foreach ($villages as $village) {
            $urls[] = [
                'loc' => $scheme . $baseDomain . '/' . $village->slug,
                'priority' => '0.7',
                'changefreq' => 'weekly',
            ];
        }

        // اخبار بخش‌ها
        $news = SectionNews::with('section:id,subdomain,is_active')
            ->where('is_published', true)
            ->whereNotNull('section_id')
            ->orderByDesc('published_at')
            ->get();
        foreach ($news as $item) {
            $section = $item->section;
            if ($section && $section->is_active && $section->subdomain) {
                $sub = $section->subdomain . '.' . $baseDomain;
                $urls[] = [
                    'loc' => $scheme . $sub . '/news/' . $item->id . '/' . $item->shortSlug(),
                    'lastmod' => optional($item->published_at ?? $item->updated_at)->toAtomString(),
                    'priority' => '0.6',
                    'changefreq' => 'monthly',
                ];
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            if (!empty($url['lastmod'])) {
                $xml .= "    <lastmod>" . $url['lastmod'] . "</lastmod>\n";
            }
            $xml .= "    <changefreq>" . $url['changefreq'] . "</changefreq>\n";
            $xml .= "    <priority>" . $url['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function rss()
    {
        $baseDomain = config('app.base_domain', 'chegeniroosta.ir');
        $scheme = request()->getScheme() . '://';

        $news = SectionNews::with('section:id,subdomain,is_active')
            ->where('is_published', true)
            ->whereNotNull('section_id')
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->limit(100)
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . "\n";
        $xml .= "  <channel>\n";
        $xml .= "    <title>اخبار بخشداری‌های شهرستان چگنی</title>\n";
        $xml .= "    <link>" . $scheme . $baseDomain . "</link>\n";
        $xml .= "    <description>آخرین اخبار و اطلاعیه‌های بخش‌های شهرستان چگنی</description>\n";
        $xml .= "    <language>fa-IR</language>\n";
        $xml .= '    <atom:link href="' . $scheme . $baseDomain . '/feed.xml" rel="self" type="application/rss+xml" />' . "\n";

        foreach ($news as $item) {
            $section = $item->section;
            if (!$section || !$section->is_active || !$section->subdomain) {
                continue;
            }
            $sub = $section->subdomain . '.' . $baseDomain;
            $link = $scheme . $sub . '/news/' . $item->id . '/' . $item->shortSlug();

            $pubDate = $item->published_at ? $item->published_at->toRfc2822String() : $item->created_at->toRfc2822String();
            $desc = strip_tags($item->excerpt ?: $item->content);

            $xml .= "    <item>\n";
            $xml .= "      <title><![CDATA[" . $item->title . "]]></title>\n";
            $xml .= "      <link>" . htmlspecialchars($link) . "</link>\n";
            $xml .= "      <guid>" . htmlspecialchars($link) . "</guid>\n";
            $xml .= "      <pubDate>" . $pubDate . "</pubDate>\n";
            $xml .= "      <description><![CDATA[" . mb_substr($desc, 0, 300) . "]]></description>\n";
            $xml .= "    </item>\n";
        }

        $xml .= "  </channel>\n";
        $xml .= '</rss>';

        return response($xml, 200, ['Content-Type' => 'application/rss+xml; charset=UTF-8']);
    }

    /** sitemap اخبار برای Google News */
    public function sitemapNews()
    {
        $baseDomain = config('app.base_domain', 'chegeniroosta.ir');
        $scheme = request()->getScheme() . '://';

        $news = \App\Models\SectionNews::query()
            ->with('section:id,name,subdomain,is_active')
            ->where('is_published', true)
            ->whereNotNull('published_at')
            ->whereNotNull('section_id')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(1000)
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:news="http://www.google.com/schemas/sitemap-news/0.9">' . "\n";

        foreach ($news as $n) {
            $section = $n->section;
            if (!$section || !$section->is_active || !$section->subdomain) {
                continue;
            }
            $loc = $scheme . $section->subdomain . '.' . $baseDomain . '/news/' . $n->id . '/' . $n->shortSlug();
            $date = $n->published_at ?? $n->created_at;
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($loc) . "</loc>\n";
            $xml .= "    <news:news>\n";
            $xml .= "      <news:publication>\n";
            $xml .= "        <news:name>پایگاه اطلاع‌رسانی چگنی</news:name>\n";
            $xml .= "        <news:language>fa</news:language>\n";
            $xml .= "      </news:publication>\n";
            $xml .= "      <news:publication_date>" . $date->toAtomString() . "</news:publication_date>\n";
            $xml .= "      <news:title>" . htmlspecialchars($n->title) . "</news:title>\n";
            $xml .= "    </news:news>\n";
            $xml .= "  </url>\n";
        }

        // اخبار روستاها
        $villageNews = \App\Models\VillageNews::query()
            ->with('village:id,name,slug,is_active')
            ->where('is_published', true)
            ->whereNotNull('village_id')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(1000)
            ->get();

        foreach ($villageNews as $n) {
            $village = $n->village;
            if (!$village || !$village->is_active || !$village->slug) {
                continue;
            }
            $loc = $scheme . $baseDomain . '/' . $village->slug . '/news/' . $n->id . '/' . $n->shortSlug();
            $date = $n->published_at ?? $n->created_at;
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($loc) . "</loc>\n";
            $xml .= "    <news:news>\n";
            $xml .= "      <news:publication>\n";
            $xml .= "        <news:name>پایگاه اطلاع‌رسانی چگنی</news:name>\n";
            $xml .= "        <news:language>fa</news:language>\n";
            $xml .= "      </news:publication>\n";
            $xml .= "      <news:publication_date>" . $date->toAtomString() . "</news:publication_date>\n";
            $xml .= "      <news:title>" . htmlspecialchars($n->title) . "</news:title>\n";
            $xml .= "    </news:news>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }


    /**
     * Sitemap اختصاصی هر روستا
     */
    public function villageSitemap(string $slug)
    {
        $village = \App\Models\Village::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $urls = [];
        $base = url('/' . $village->slug);

        // فقط صفحاتی که محتوای واقعی دارند در سایت‌مپ ثبت می‌شوند
        // (صفحات خالی در خود سایت هم noindex هستند).
        $hasAttractions = \App\Models\VillageAttraction::where('village_id', $village->id)
            ->where('is_active', true)->exists();
        $hasGallery = \App\Models\VillageImage::where('village_id', $village->id)->exists();
        $aboutHasContent = filled($village->description)
            || filled($village->history_text)
            || filled($village->naming_story)
            || filled($village->bank_account)
            || filled($village->bank_iban)
            || $hasAttractions
            || $hasGallery;
        $hasDehyar = filled($village->dehyar_name)
            || filled($village->dehyar_photo)
            || filled($village->dehyar_phone)
            || filled($village->dehyar_bio);
        $hasCouncil = \App\Models\VillageCouncilMember::where('village_id', $village->id)
            ->where('is_active', true)->exists();
        $hasProjects = \App\Models\VillageProject::where('village_id', $village->id)
            ->where('is_active', true)->exists();
        $hasEvents = \App\Models\VillageEvent::where('village_id', $village->id)
            ->where('is_active', true)->exists();
        $hasFacilities = \App\Models\VillageFacility::where('village_id', $village->id)
            ->where('is_active', true)->exists();
        $hasResolutions = \App\Models\VillageCouncilResolution::where('village_id', $village->id)
            ->where('is_public', true)->exists();
        $hasProducts = \App\Models\VillageProduct::forVillage($village->id)->active()->exists();
        $hasDownloads = \App\Models\VillageDownload::forVillage($village->id)->active()->exists();

        $urls[] = ['loc' => $base, 'priority' => '1.0', 'changefreq' => 'daily'];

        if ($aboutHasContent) {
            $urls[] = ['loc' => $base . '/about', 'priority' => '0.8', 'changefreq' => 'weekly'];
        }

        // اخبار روستا
        $news = \App\Models\VillageNews::where('village_id', $village->id)
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(100)
            ->get();

        if ($news->isNotEmpty()) {
            $urls[] = ['loc' => $base . '/news', 'priority' => '0.8', 'changefreq' => 'daily'];
        }

        if ($hasCouncil) {
            $urls[] = ['loc' => $base . '/council', 'priority' => '0.7', 'changefreq' => 'monthly'];
        }
        if ($hasDehyar) {
            $urls[] = ['loc' => $base . '/dehyar', 'priority' => '0.7', 'changefreq' => 'monthly'];
        }
        if ($hasProjects) {
            $urls[] = ['loc' => $base . '/projects', 'priority' => '0.6', 'changefreq' => 'weekly'];
        }
        if ($hasEvents) {
            $urls[] = ['loc' => $base . '/events', 'priority' => '0.6', 'changefreq' => 'weekly'];
        }
        if ($hasFacilities) {
            $urls[] = ['loc' => $base . '/facilities', 'priority' => '0.5', 'changefreq' => 'monthly'];
        }
        if ($hasAttractions) {
            $urls[] = ['loc' => $base . '/attractions', 'priority' => '0.6', 'changefreq' => 'monthly'];
        }
        if ($hasGallery) {
            $urls[] = ['loc' => $base . '/gallery', 'priority' => '0.5', 'changefreq' => 'monthly'];
        }
        if ($hasResolutions) {
            $urls[] = ['loc' => $base . '/resolutions', 'priority' => '0.5', 'changefreq' => 'monthly'];
        }
        if ($hasProducts) {
            $urls[] = ['loc' => $base . '/products', 'priority' => '0.6', 'changefreq' => 'weekly'];
        }
        if ($hasDownloads) {
            $urls[] = ['loc' => $base . '/downloads', 'priority' => '0.5', 'changefreq' => 'monthly'];
        }

        foreach ($news as $n) {
            $urls[] = [
                'loc' => $base . '/news/' . $n->id . '/' . $n->shortSlug(),
                'lastmod' => optional($n->updated_at)->toAtomString(),
                'priority' => '0.6',
                'changefreq' => 'monthly',
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($urls as $u) {
            $xml .= '  <url>' . PHP_EOL;
            $xml .= '    <loc>' . htmlspecialchars($u['loc']) . '</loc>' . PHP_EOL;
            if (!empty($u['lastmod'])) {
                $xml .= '    <lastmod>' . $u['lastmod'] . '</lastmod>' . PHP_EOL;
            }
            if (!empty($u['changefreq'])) {
                $xml .= '    <changefreq>' . $u['changefreq'] . '</changefreq>' . PHP_EOL;
            }
            if (!empty($u['priority'])) {
                $xml .= '    <priority>' . $u['priority'] . '</priority>' . PHP_EOL;
            }
            $xml .= '  </url>' . PHP_EOL;
        }

        $xml .= '</urlset>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }

    /**
     * RSS اخبار هر روستا
     */
    public function villageRss(string $slug)
    {
        $village = \App\Models\Village::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $news = \App\Models\VillageNews::where('village_id', $village->id)
            ->where('is_published', true)
            ->orderBy('published_at', 'desc')
            ->limit(50)
            ->get();

        $base = url('/' . $village->slug);

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">' . PHP_EOL;
        $xml .= '  <channel>' . PHP_EOL;
        $xml .= '    <title>اخبار روستای ' . htmlspecialchars($village->name) . '</title>' . PHP_EOL;
        $xml .= '    <link>' . htmlspecialchars($base) . '</link>' . PHP_EOL;
        $xml .= '    <description>آخرین اخبار و اطلاعیه‌های روستای ' . htmlspecialchars($village->name) . '</description>' . PHP_EOL;
        $xml .= '    <language>fa-IR</language>' . PHP_EOL;
        $xml .= '    <atom:link href="' . htmlspecialchars($base . '/feed.xml') . '" rel="self" type="application/rss+xml" />' . PHP_EOL;

        foreach ($news as $n) {
            $link = $base . '/news/' . $n->id . '/' . $n->shortSlug();
            $pubDate = optional($n->published_at ?? $n->created_at)->toRfc2822String();

            $xml .= '    <item>' . PHP_EOL;
            $xml .= '      <title>' . htmlspecialchars($n->title ?? '') . '</title>' . PHP_EOL;
            $xml .= '      <link>' . htmlspecialchars($link) . '</link>' . PHP_EOL;
            $xml .= '      <guid isPermaLink="true">' . htmlspecialchars($link) . '</guid>' . PHP_EOL;
            if ($pubDate) {
                $xml .= '      <pubDate>' . $pubDate . '</pubDate>' . PHP_EOL;
            }
            $desc = strip_tags($n->summary ?? $n->content ?? '');
            $desc = mb_substr($desc, 0, 300);
            $xml .= '      <description>' . htmlspecialchars($desc) . '</description>' . PHP_EOL;
            $xml .= '    </item>' . PHP_EOL;
        }

        $xml .= '  </channel>' . PHP_EOL;
        $xml .= '</rss>';

        return response($xml, 200)->header('Content-Type', 'application/rss+xml; charset=utf-8');
    }

    /**
     * Sitemap ایندکس همه روستاها
     */
    public function villagesIndex()
    {
        $villages = \App\Models\Village::where('is_active', true)
            ->orderBy('id')
            ->get();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        foreach ($villages as $v) {
            $xml .= '  <sitemap>' . PHP_EOL;
            $xml .= '    <loc>' . htmlspecialchars(url('/' . $v->slug . '/sitemap.xml')) . '</loc>' . PHP_EOL;
            $xml .= '    <lastmod>' . optional($v->updated_at)->toAtomString() . '</lastmod>' . PHP_EOL;
            $xml .= '  </sitemap>' . PHP_EOL;
        }

        $xml .= '</sitemapindex>';

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=utf-8');
    }

}
