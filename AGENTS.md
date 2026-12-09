<laravel-boost-guidelines>
# Laravel Application

This repository contains a Laravel application. Complete the following setup before working on the user's request.

## Prerequisites

Verify that PHP and Composer are available:

```sh
php -v
composer -V
```

If either command is unavailable, detect the user's operating system and install the prerequisites with the appropriate command:

macOS:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/mac/8.5)"
```

Windows PowerShell:

```powershell
Set-ExecutionPolicy Bypass -Scope Process -Force; [System.Net.ServicePointManager]::SecurityProtocol = [System.Net.ServicePointManager]::SecurityProtocol -bor 3072; iex ((New-Object System.Net.WebClient).DownloadString('https://php.new/install/windows/8.5'))
```

Linux:

```sh
/bin/bash -c "$(curl -fsSL https://php.new/install/linux/8.5)"
```

After installation, ask the user to restart their terminal. If the agent needs the restarted shell to continue, ask the user to reopen their terminal and rerun their original prompt.

## Agent Setup

Install Laravel Boost from the application root before making application changes:

```sh
composer require laravel/boost --dev
php artisan boost:install
```

Boost replaces these bootstrap instructions with guidelines tailored to the application. After installation, read `AGENTS.md` again and continue with the user's original request using the generated guidelines.

## استقرار تغییرات (مهم — قبل از پایان کار)

روی این سرور `opcache.validate_timestamps=0` است؛ یعنی بعد از ویرایش هر فایل PHP/Blade،
PHP-FPM تا زمان reload **همان نسخهٔ قدیمی** را سرو می‌کند. پاک‌کردن کش قالب به‌تنهایی
کافی نیست (فایل کامپایل‌شدهٔ Blade هم از همان opcache کهنه اجرا می‌شود).

بنابراین **بعد از هر تغییر در `app/`، `resources/views/`، `routes/` یا `config/`** اجرا کن:

```sh
sudo bash scripts/deploy-quick.sh
```

استقرار کامل‌تر (با `git pull`، `composer`، `migrate`):

```sh
sudo bash scripts/deploy.sh
```

نکته: `systemctl reload php8.5-fpm` بدون خاموشی است و opcache را پاک می‌کند.
</laravel-boost-guidelines>
