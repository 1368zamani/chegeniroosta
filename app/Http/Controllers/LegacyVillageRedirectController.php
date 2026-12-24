<?php

namespace App\Http\Controllers;

use App\Models\Village;
use App\Models\VillageNews;
use Illuminate\Http\Request;

class LegacyVillageRedirectController extends Controller
{
    public function redirect(Request $request, string $slug, string $any = '')
    {
        $village = Village::where('slug', $slug)
            ->where('is_active', true)
            ->first();

        if (!$village) {
            abort(404);
        }

        $query = $request->getQueryString();
        $suffix = $query ? '?' . $query : '';
        $any = trim($any, '/');

        // /village/{slug}/news/{newsSlug} -> /{slug}/news/{id}/{shortSlug} (single hop)
        if (preg_match('#^news/([^/]+)$#', $any, $m)) {
            $news = VillageNews::where('village_id', $village->id)
                ->where('slug', urldecode($m[1]))
                ->where('is_published', true)
                ->first();

            if ($news) {
                return redirect()->to(
                    url('/' . $village->slug . '/news/' . $news->id . '/' . $news->shortSlug()) . $suffix,
                    301
                );
            }
        }

        $path = '/' . $village->slug . ($any !== '' ? '/' . $any : '');
        $status = in_array($request->method(), ['GET', 'HEAD'], true) ? 301 : 308;

        return redirect()->to(url($path) . $suffix, $status);
    }
}
