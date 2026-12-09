<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| بهینه‌سازی خودکار تصاویر
|--------------------------------------------------------------------------
| هر تصویری که از پنل آپلود شود و عرضش از حد نمایش در قالب بزرگ‌تر باشد،
| با این دستور کوچک می‌شود (بدون عوض‌شدن نام فایل، پس مسیرهای دیتابیس
| دست‌نخورده می‌مانند). اجرای شبانه کافی است.
*/
Schedule::command('images:optimize')->dailyAt('03:40');
