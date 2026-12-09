<?php

namespace App\Http\Middleware;

use App\Http\Uploads\OptimizedUploadedFile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\File\UploadedFile as SymfonyUploadedFile;
use Symfony\Component\HttpFoundation\Response;

/**
 * همهٔ فایل‌های آپلودشدهٔ درخواست را در همان ابتدا در کلاس
 * OptimizedUploadedFile می‌پیچاند تا store() آن‌ها را خودکار بهینه کند.
 *
 * این middleware فقط نمونه‌های فایل را عوض می‌کند؛ محتوای فایل دست
 * نمی‌خورد، پس اعتبارسنجی و بقیهٔ رفتار درخواست دقیقاً مثل قبل است.
 */
class WrapUploadedFiles
{
    public function handle(Request $request, Closure $next): Response
    {
        $files = $request->files->all();

        if ($files !== []) {
            foreach ($this->wrap($files) as $key => $value) {
                $request->files->set($key, $value);
            }

            // کش «فایل‌های تبدیل‌شدهٔ» Request خالی می‌شود تا کنترلرها
            // همین نمونه‌های بهینه‌شده را ببینند.
            \Closure::bind(function (): void {
                $this->convertedFiles = null;
            }, $request, Request::class)();
        }

        return $next($request);
    }

    private function wrap(array $files): array
    {
        $wrapped = [];

        foreach ($files as $key => $file) {
            if (is_array($file)) {
                $wrapped[$key] = $this->wrap($file);
            } elseif ($file instanceof SymfonyUploadedFile) {
                $wrapped[$key] = OptimizedUploadedFile::createFromBase($file, $this->isTestMode($file));
            } else {
                $wrapped[$key] = $file;
            }
        }

        return $wrapped;
    }

    /**
     * حالت test فایل قبلی حفظ می‌شود تا آپلودهای جعلی (UploadedFile::fake
     * در تست‌ها) همچنان isValid() بمانند.
     */
    private function isTestMode(SymfonyUploadedFile $file): bool
    {
        $test = \Closure::bind(
            static fn (SymfonyUploadedFile $f): bool => $f->test,
            null,
            SymfonyUploadedFile::class
        )($file);

        return $test;
    }
}
