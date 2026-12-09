<?php

namespace App\Support;

/**
 * موتور بهینه‌سازی تصاویر آپلودشده توسط ادمین‌ها و کاربران.
 *
 * قاعده‌های ایمنی:
 *  - نام فایل ذخیره‌شده از محتوای نهایی حدس زده می‌شود (UploadedFile::hashName)؛
 *    پس تغییر فرمت به WebP هیچ‌وقت پسوند و محتوا را ناسازگار نمی‌کند.
 *  - خروجی فقط وقتی جایگزین می‌شود که هم معتبر باشد و هم حداقل ۸٪ کوچک‌تر؛
 *    یعنی هیچ تصویری بدتر یا بزرگ‌تر ذخیره نمی‌شود.
 *  - چرخش EXIF پیش از ذخیره اعمال می‌شود تا عکس‌های موبایل کج نشوند.
 *  - upscale هرگز انجام نمی‌شود.
 */
final class UploadedImageOptimizer
{
    /**
     * پوشهٔ مقصد آپلود => حداکثر عرض بر اساس عرض واقعی نمایش در قالب.
     * (اگر پوشه‌ای نبود DEFAULT_MAX_WIDTH اعمال می‌شود.)
     */
    public const RULES = [
        'bakhshdars'          => 800,
        'dehyar-photos'       => 800,
        'gallery'             => 1400,
        'hero'                => 1600,
        'levy-receipts'       => 1600,
        'news'                => 1280,
        'officials'           => 800,
        'section-council'     => 1400,
        'section-gallery'     => 1400,
        'section-news'        => 1280,
        'section-requests'    => 1600,
        'sections'            => 1400,
        'settings'            => 1600,
        'tariff-receipts'     => 1600,
        'village-attractions' => 1400,
        'village-council'     => 1400,
        'village-downloads'   => 1400,
        'village-events'      => 1400,
        'village-facilities'  => 1400,
        'village-hero-images' => 800,
        'village-images'      => 1400,
        'village-news'        => 1400,
        'village-notables'    => 800,
        'village-products'    => 1400,
        'village-projects'    => 1400,
        'village-requests'    => 1400,
        'village-resolutions' => 1400,
        'villages'            => 1400,
    ];

    public const DEFAULT_MAX_WIDTH = 1920;

    /** خروجی باید حداقل این‌قدر کوچک‌تر باشد تا جایگزین شود (۸٪) */
    private const MIN_GAIN = 0.92;

    private const Q_JPEG = 80;
    private const Q_PNG  = 86;
    private const Q_WEBP = 82;

    /** حداکثر عرض مجاز برای مسیر آپلود (اولین سطح پوشه) */
    public static function maxWidthFor(string $storePath): int
    {
        $folder = explode('/', ltrim($storePath, '/'))[0] ?? '';

        return self::RULES[$folder] ?? self::DEFAULT_MAX_WIDTH;
    }

    /**
     * بهینه‌سازی درجا یک فایل تصویری.
     *
     * @param  string     $path          مسیر فایل (روی دیسک، قابل نوشتن)
     * @param  int        $maxWidth      حداکثر عرض خروجی
     * @param  bool       $convertFormat تبدیل به WebP (فقط برای آپلودهای جدید)
     * @param  bool       $apply         false = فقط محاسبه و گزارش (dry-run)
     * @return array{before:int,after:int,w:int,h:int,nw:int,nh:int,mime:string,out:string}|null
     */
    public static function optimize(string $path, int $maxWidth, bool $convertFormat, bool $apply = true): ?array
    {
        if ($maxWidth < 64 || ! is_file($path) || ! is_readable($path)) {
            return null;
        }

        $info = @getimagesize($path);
        if ($info === false) {
            return null; // تصویر نیست (مثلاً PDF یا سند اداری)
        }

        $mime = $info['mime'] ?? '';
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }

        [$w, $h] = $info;
        if ($w < 1 || $h < 1) {
            return null;
        }

        $before = (int) filesize($path);
        if ($before < 2) {
            return null;
        }

        $origW = $w;
        $origH = $h;

        // عکس‌های موبایل: جهت EXIF روی ابعاد نمایش اثر می‌گذارد
        $orientation = $mime === 'image/jpeg' ? self::exifOrientation($path) : 1;
        if ($orientation >= 5 && $orientation <= 8) {
            [$w, $h] = [$h, $w];
        }

        $toWebp     = $convertFormat && $mime !== 'image/webp';
        $needsSize  = $w > $maxWidth;

        if (! $needsSize && ! $toWebp) {
            return null;
        }

        if (! self::hasMemoryFor($w, $h)) {
            return null;
        }

        $src = self::decode($path, $mime);
        if ($src === false) {
            return null;
        }

        if ($orientation > 1) {
            $src = self::applyOrientation($src, $orientation);
        }

        $nw = min($w, $maxWidth);
        $nh = max(1, (int) round($h * $nw / $w));

        $dst = imagecreatetruecolor($nw, $nh);
        if ($dst === false) {
            imagedestroy($src);

            return null;
        }

        if ($mime !== 'image/jpeg') {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagefilledrectangle($dst, 0, 0, $nw - 1, $nh - 1, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        }

        if ($nw === $w && $nh === $h) {
            imagecopy($dst, $src, 0, 0, 0, 0, $nw, $nh);
        } else {
            imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
        }

        $tmp = $path . '.opt';
        $out = $toWebp ? 'webp' : substr($mime, 6);

        $encoded = self::encode($dst, $tmp, $mime, $toWebp);
        imagedestroy($src);
        imagedestroy($dst);

        if (! $encoded || ! is_file($tmp)) {
            @unlink($tmp);

            return null;
        }

        clearstatcache(true, $tmp);
        $after = (int) @filesize($tmp);

        $check = $after > 0 && $after < (int) ceil($before * self::MIN_GAIN) ? @getimagesize($tmp) : false;

        if ($check === false || $check[0] !== $nw || $check[1] !== $nh) {
            @unlink($tmp); // صرفه‌جویی کافی نبود یا خروجی معیوب بود

            return null;
        }

        $stats = [
            'before' => $before,
            'after'  => $after,
            'w'      => $origW,
            'h'      => $origH,
            'nw'     => $nw,
            'nh'     => $nh,
            'mime'   => $mime,
            'out'    => $out,
        ];

        if (! $apply) {
            @unlink($tmp);

            return $stats;
        }

        @chmod($tmp, fileperms($path) & 0777);

        if (! @rename($tmp, $path)) {
            @unlink($tmp);

            return null;
        }

        return $stats;
    }

    private static function decode(string $path, string $mime)
    {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png'  => @imagecreatefrompng($path),
            default      => @imagecreatefromwebp($path),
        };
    }

    private static function encode(\GdImage $dst, string $tmp, string $mime, bool $toWebp): bool
    {
        if ($toWebp) {
            // PNGها معمولاً اسکرین‌شات/گرافیک‌اند؛ کیفیت بالاتری می‌گیرند
            return (bool) @imagewebp($dst, $tmp, $mime === 'image/png' ? self::Q_PNG : self::Q_WEBP);
        }

        return (bool) match ($mime) {
            'image/png'  => @imagepng($dst, $tmp, 6),
            'image/webp' => @imagewebp($dst, $tmp, self::Q_WEBP),
            default      => @imagejpeg($dst, $tmp, self::Q_JPEG),
        };
    }

    /** جهت EXIF (۱ تا ۸)؛ نامعتبر/غیرقابل‌خواندن => ۱ */
    private static function exifOrientation(string $path): int
    {
        if (! function_exists('exif_read_data')) {
            return 1;
        }

        $data = @exif_read_data($path, 'IFD0', true);
        if (! is_array($data)) {
            return 1;
        }

        $orientation = (int) ($data['IFD0']['Orientation'] ?? $data['Orientation'] ?? 1);

        return ($orientation >= 1 && $orientation <= 8) ? $orientation : 1;
    }

    /**
     * اعمال چرخش/آینهٔ EXIF.
     *
     * ۲=آینهٔ افقی  ۳=۱۸۰°  ۴=آینهٔ عمودی  ۵=transpose
     * ۶=۹۰° ساعتگرد  ۷=transverse  ۸=۹۰° خلاف‌ساعت
     */
    private static function applyOrientation(\GdImage $im, int $orientation): \GdImage
    {
        switch ($orientation) {
            case 2:
                imageflip($im, IMG_FLIP_HORIZONTAL);
                break;

            case 3:
                $im = imagerotate($im, 180, 0) ?: $im;
                break;

            case 4:
                imageflip($im, IMG_FLIP_VERTICAL);
                break;

            case 5:
                $im = imagerotate($im, -90, 0) ?: $im;
                imageflip($im, IMG_FLIP_HORIZONTAL);
                break;

            case 6:
                $im = imagerotate($im, -90, 0) ?: $im;
                break;

            case 7:
                $im = imagerotate($im, -90, 0) ?: $im;
                imageflip($im, IMG_FLIP_VERTICAL);
                break;

            case 8:
                $im = imagerotate($im, 90, 0) ?: $im;
                break;
        }

        return $im;
    }

    /** آیا برای رمزگذاری این ابعاد حافظه کافی هست؟ (در صورت شک، دست نمی‌خورد) */
    private static function hasMemoryFor(int $w, int $h): bool
    {
        $limit = self::bytes(ini_get('memory_limit'));

        if ($limit <= 0) {
            return true;
        }

        // منبع + مقصد + چرخش + بافر GD
        return ($w * $h * 4) * 4 + 48 * 1024 * 1024 <= $limit;
    }

    private static function bytes(string $value): int
    {
        $value = trim($value);

        if ($value === '' || $value === '-1') {
            return -1;
        }

        $number = (float) $value;

        return (int) match (strtolower(substr($value, -1))) {
            'g' => $number * 1073741824,
            'm' => $number * 1048576,
            'k' => $number * 1024,
            default => $number,
        };
    }
}
