<?php

namespace App\Http\Middleware;

use App\Models\Village;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Uppercase village slugs (e.g. /ABUZAR) are 301-redirected to lowercase
 * canonical URLs so search engines never see duplicate uppercase URLs.
 */
class CanonicalizeVillageSlug
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!in_array($request->method(), ['GET', 'HEAD'], true)) {
            return $next($request);
        }

        $first = $request->segment(1);
        if ($first === null || $first === '' || $first === strtolower($first)) {
            return $next($request);
        }

        $lower = strtolower($first);
        $slug = Village::where('slug', $lower)->value('slug');
        if (!$slug || $slug !== $lower) {
            return $next($request);
        }

        $segments = $request->segments();
        $segments[0] = $slug;
        $query = $request->getQueryString();

        return redirect()->to(
            $request->getSchemeAndHttpHost() . '/' . implode('/', $segments) . ($query ? '?' . $query : ''),
            301
        );
    }
}
