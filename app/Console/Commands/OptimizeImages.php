<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class OptimizeImages extends Command
{
    protected $signature = 'images:optimize
                            {--dry : فقط گزارش بده، چیزی را عوض نکن}
                            {--max-mb=5 : حجم حداقلی (MB) برای بررسی فایل}';

    protected $description = 'کوچک‌کردن خودکار تصاویر storage بر اساس عرض واقعی نمایش در قالب';

    /**
     * قاعده‌ها بر اساس CSS واقعی سایت:
     *   .hcard            width: min(390px, 100%)   → هیرو: 800px (retina 2x)
     *   .vg-cover img     width: 100% در wrap 1120px → 1400px
     *   .feat-slide .feat-bg  width: 100% (~640px)   → 1280px
     */
    private const RULES = [
        'village-hero-images' => 800,
        'village-images'      => 1400,
        'section-news'        => 1280,
        'gallery'             => 1400,
        'dehyar-photos'       => 800,
        'village-news'        => 1400,
        'village-projects'    => 1400,
        'village-attractions' => 1400,
        'village-downloads'   => 1400,
        'officials'           => 800,
        'bakhshdars'          => 800,
        'covers'              => 1400,
        'hero'                => 1600,
    ];

    private const JPEG_Q = 80;
    private const WEBP_Q = 80;
    private const MIN_BYTES = 153600; // 150KB

    public function handle(): int
    {
        $dry   = (bool) $this->option('dry');
        $dir   = storage_path('app/public');
        $minB  = (float) $this->option('max-mb') * 1048576;

        if (! is_dir($dir)) {
            $this->error('پوشهٔ storage پیدا نشد: ' . $dir);
            return self::FAILURE;
        }

        $checked = $changed = $skipped = $failed = 0;
        $beforeTotal = $afterTotal = 0;
        $rows = [];

        foreach (File::allFiles($dir) as $file) {
            $ext = strtolower($file->getExtension());
            if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                continue;
            }

            $path = $file->getPathname();
            $rel  = str_replace($dir . DIRECTORY_SEPARATOR, '', $path);
            $folder = explode(DIRECTORY_SEPARATOR, $rel)[0];

            if (! isset(self::RULES[$folder])) {
                continue;
            }

            $maxW = self::RULES[$folder];
            $before = $file->getSize();

            if ($before <= max(self::MIN_BYTES, $minB)) {
                $skipped++;
                continue;
            }

            $info = @getimagesize($path);
            if ($info === false) {
                $failed++;
                continue;
            }

            [$w, $h] = $info;
            if ($w <= $maxW) {
                $skipped++;
                continue;
            }

            $checked++;
            $beforeTotal += $before;

            $nw = $maxW;
            $nh = (int) round($h * $maxW / $w);
            $tmp = $path . '.optme';

            $ok = $this->resize($path, $tmp, $ext, $w, $h, $nw, $nh);

            $after = ($ok && is_file($tmp)) ? (int) filesize($tmp) : 0;

            if ($ok && $after > 0 && $after < $before) {
                $v = @getimagesize($tmp);
                if ($v !== false && $v[0] === $nw) {
                    if ($dry) {
                        @unlink($tmp);
                        $rows[] = [basename($rel), "{$w}x{$h}→{$nw}x{$nh}", round($before / 1024), round($after / 1024)];
                        $afterTotal += $after;
                        $changed++;
                        continue;
                    }

                    @chmod($tmp, fileperms($path) & 0777);
                    if (! @rename($tmp, $path)) {
                        @unlink($tmp);
                        $failed++;
                        $beforeTotal -= $before;
                        continue;
                    }
                    $rows[] = [basename($rel), "{$w}x{$h}→{$nw}x{$nh}", round($before / 1024), round($after / 1024)];
                    $afterTotal += $after;
                    $changed++;
                    continue;
                }
            }

            if (is_file($tmp)) {
                @unlink($tmp);
            }
            $beforeTotal -= $before;
            $skipped++;
        }

        $this->newLine();
        $this->line(($dry ? '[DRY-RUN] ' : '') . 'تصاویر بررسی‌شده: ' . $checked . ' | بهینه‌شده: ' . $changed . ' | رد شد: ' . $skipped . ' | ناموفق: ' . $failed);

        if ($beforeTotal > 0) {
            $saved = $beforeTotal - $afterTotal;
            $this->line(sprintf(
                'حجم: %s → %s  (صرفه‌جویی %s / %.1f%%)',
                $this->mb($beforeTotal),
                $this->mb($afterTotal),
                $this->mb($saved),
                100 * $saved / $beforeTotal
            ));
        }

        if ($rows) {
            $this->newLine();
            $this->table(['فایل', 'ابعاد', 'قبل (KB)', 'بعد (KB)'], $rows);
        }

        if (! $dry && $changed > 0) {
            $this->info('✅ تصاویر بهینه شدند.');
        }

        return self::SUCCESS;
    }

    private function resize(string $src, string $dst, string $ext, int $w, int $h, int $nw, int $nh): bool
    {
        try {
            if ($ext === 'png') {
                $im = @imagecreatefrompng($src);
                if ($im === false) return false;
                $out = imagecreatetruecolor($nw, $nh);
                imagealphablending($out, false);
                imagesavealpha($out, true);
                imagefilledrectangle($out, 0, 0, $nw, $nh, imagecolorallocatealpha($out, 0, 0, 0, 127));
                imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
                $ok = imagepng($out, $dst, 6);
                imagedestroy($im);
                imagedestroy($out);
                if ($ok && trim((string) @shell_exec('command -v optipng')) !== '') {
                    @shell_exec('optipng -quiet -o2 ' . escapeshellarg($dst) . ' 2>/dev/null');
                }
                return $ok;
            }

            if ($ext === 'webp') {
                $im = @imagecreatefromwebp($src);
                if ($im === false) return false;
                $out = imagecreatetruecolor($nw, $nh);
                imagealphablending($out, false);
                imagesavealpha($out, true);
                imagefilledrectangle($out, 0, 0, $nw, $nh, imagecolorallocatealpha($out, 0, 0, 0, 127));
                imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
                $ok = imagewebp($out, $dst, self::WEBP_Q);
                imagedestroy($im);
                imagedestroy($out);
                return $ok;
            }

            $im = @imagecreatefromjpeg($src);
            if ($im === false) return false;
            $out = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($out, $im, 0, 0, 0, 0, $nw, $nh, $w, $h);
            $ok = imagejpeg($out, $dst, self::JPEG_Q);
            imagedestroy($im);
            imagedestroy($out);
            if ($ok && trim((string) @shell_exec('command -v jpegoptim')) !== '') {
                @shell_exec('jpegoptim --quiet --strip-all --max=' . self::JPEG_Q . ' ' . escapeshellarg($dst) . ' 2>/dev/null');
            }
            return $ok;
        } catch (\Throwable $e) {
            report($e);
            return false;
        }
    }

    private function mb(int $bytes): string
    {
        return number_format($bytes / 1048576, 2) . ' MB';
    }
}
