#!/usr/bin/env bash
# =============================================================
# deploy-quick.sh — استقرار سریع تغییرات قالب و کد
# =============================================================
# چرا لازم است:
#   روی این سرور opcache.validate_timestamps=0 است. یعنی بعد از ویرایش
#   هر فایل PHP/Blade، PHP-FPM تا زمان reload همان نسخهٔ قدیمی را سرو
#   می‌کند. پاک‌کردن کش قالب به‌تنهایی کافی نیست چون فایل کامپایل‌شدهٔ
#   Blade هم از همان opcache کهنه اجرا می‌شود.
#
# کاربرد: بعد از ویرایش resources/views، app، routes یا config
# (بدون git pull، بدون composer، بدون migrate — برای استقرار کامل
#  از scripts/deploy.sh استفاده کنید)
#
# مصرف:  sudo bash scripts/deploy-quick.sh
# =============================================================
set -euo pipefail

APP=/var/www/chegeniroosta
BASE_URL="${BASE_URL:-https://chegeniroosta.ir}"

cd "$APP"

echo "==> 1/5 پاک‌سازی کش قالب‌ها"
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan event:clear

echo "==> 2/5 آزمون پیکربندی php-fpm"
if ! /usr/sbin/php-fpm8.5 -t >/dev/null 2>&1; then
    echo "FAIL: پیکربندی php-fpm نامعتبر است — reload انجام نشد"
    exit 1
fi
echo "      پیکربندی معتبر است"

echo "==> 3/5 بازخوانی php-fpm (پاک‌سازی opcache، بدون خاموشی)"
systemctl reload php8.5-fpm

echo "==> 4/5 بازسازی کش‌ها برای سرعت"
if php artisan config:cache >/dev/null && php artisan route:cache >/dev/null && php artisan view:cache >/dev/null && php artisan event:cache >/dev/null; then
    echo "      caches rebuilt"
else
    echo "      WARN: cache rebuild failed; clearing partial caches"
    php artisan config:clear >/dev/null 2>&1 || true
    php artisan route:clear >/dev/null 2>&1 || true
    php artisan view:clear >/dev/null 2>&1 || true
    php artisan event:clear >/dev/null 2>&1 || true
fi

echo "==> 5/5 بررسی سلامت سایت"
rc=0
for url in "$BASE_URL/" "$BASE_URL/abuzar"; do
    code=000
    for i in $(seq 1 10); do
        code=$(curl -s -o /dev/null -w '%{http_code}' --max-time 10 "$url" || echo 000)
        if [ "$code" = "200" ]; then
            break
        fi
        sleep 1
    done
    printf '      %-46s %s\n' "$url" "$code"
    if [ "$code" != "200" ]; then
        rc=1
    fi
done

if [ $rc -eq 0 ]; then
    echo "OK: تغییرات اعمال شد و سایت سالم است"
else
    echo "FAIL: سایت پاسخ سالم نمی‌دهد — لاگ: $APP/storage/logs/laravel.log"
    exit 1
fi
