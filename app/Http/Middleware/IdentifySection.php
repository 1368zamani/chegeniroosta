<?php

namespace App\Http\Middleware;

use App\Models\Section;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifySection
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $baseDomain = config('app.base_domain', 'chegeniroosta.ir');

        if (!str_ends_with($host, '.' . $baseDomain)) {
            return $next($request);
        }

        $subdomain = substr($host, 0, -strlen('.' . $baseDomain));

        if (
            $subdomain === '' ||
            $subdomain === 'www' ||
            $subdomain === 'admin'
        ) {
            return $next($request);
        }

        $section = Section::where('subdomain', $subdomain)->first();

        if (!$section) {
            return $next($request);
        }

        // زیردامنهٔ بخش‌های غیرفعال نباید نسخهٔ تکراری صفحهٔ اصلی را index کند.
        if (!$section->is_active) {
            if (in_array($request->method(), ['GET', 'HEAD'], true)) {
                return redirect()->to($request->getScheme() . '://' . $baseDomain . '/', 301);
            }
            abort(404);
        }

        app()->instance('currentSection', $section);
        view()->share('currentSection', $section);

        return $next($request);
    }
}
