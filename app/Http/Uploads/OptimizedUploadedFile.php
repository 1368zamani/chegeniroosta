<?php

namespace App\Http\Uploads;

use App\Support\UploadedImageOptimizer;
use Illuminate\Http\UploadedFile;

/**
 * فایل آپلودشده که پیش از ذخیره‌شدن خودکار بهینه می‌شود.
 *
 * بهینه‌سازی عمداً داخل store() انجام می‌شود، نه در middleware:
 * قواعد اعتبارسنجی (image/mimes) محتوای اصلی فایل را می‌بینند و رد می‌کنند؛
 * بنابراین هیچ فرم معتبری به خاطر تغییر فرمت، خطای اعتبارسنجی نمی‌گیرد.
 * نام فایل ذخیره‌شده هم بعد از بهینه‌سازی از محتوا حدس زده می‌شود، پس
 * پسوند و محتوا همیشه با هم سازگار می‌مانند.
 */
class OptimizedUploadedFile extends UploadedFile
{
    private bool $optimized = false;

    public function store($path = '', $options = [])
    {
        // تغییر فرمت مجاز است چون نام فایل از محتوا ساخته می‌شود
        $this->optimizeOnce($path, true);

        return parent::store($path, $options);
    }

    public function storeAs($path, $name = null, $options = [])
    {
        // نام فایل این‌جا دستی داده می‌شود؛ فقط ابعاد/کیفیت تنظیم می‌شود
        // تا پسوندِ خواسته‌شده همیشه با محتوا یکی باشد.
        $this->optimizeOnce($path, false);

        return parent::storeAs($path, $name, $options);
    }

    private function optimizeOnce(string $storePath, bool $convertFormat): void
    {
        if ($this->optimized) {
            return;
        }

        $this->optimized = true;

        try {
            UploadedImageOptimizer::optimize(
                $this->getPathname(),
                UploadedImageOptimizer::maxWidthFor($storePath),
                $convertFormat,
                true
            );
        } catch (\Throwable $e) {
            report($e); // بهینه‌سازی هرگز نباید آپلود را بشکند
        }
    }
}
