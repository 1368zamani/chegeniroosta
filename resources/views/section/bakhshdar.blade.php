<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta name="google-site-verification" content="{{ config('services.google.search_console_verification') }}">
    <meta charset="UTF-8">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php $__bakhshdarHasContent = filled($section->bakhshdar_name) || filled($section->bakhshdar_bio); @endphp
    <title>معرفی بخشدار بخش {{ $section->name }} چگنی | پایگاه اطلاع‌رسانی چگنی</title>
    <meta name="robots" content="{{ $__bakhshdarHasContent ? 'index, follow' : 'noindex, follow' }}">
    <meta name="description" content="معرفی بخشدار بخش {{ $section->name }} چگنی؛ نام، سوابق، تحصیلات و راه‌های ارتباطی با بخشداری بخش {{ $section->name }} در شهرستان چگنی، استان لرستان.">
    <meta property="og:site_name" content="بخشداری {{ $section->name }} چگنی">
    <meta property="og:type" content="website">
    <meta property="og:title" content="معرفی بخشدار بخش {{ $section->name }} چگنی">
    <meta property="og:description" content="معرفی بخشدار بخش {{ $section->name }} چگنی؛ نام، سوابق، تحصیلات و راه‌های ارتباطی با بخشداری بخش {{ $section->name }} در شهرستان چگنی، استان لرستان.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <link rel="canonical" href="{{ url()->current() }}">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Tahoma, Arial, sans-serif; background: #F0FFF7; color: #0E2A1F; }
        .header { background: linear-gradient(135deg, #00A872, #007854); color: white; padding: 20px; }
        .header-inner { width: min(1150px, 92%); margin: auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
        .header h1 { margin: 0; font-size: 20px; }
        .header a { color: white; text-decoration: none; font-size: 14px; }
        .container { width: min(900px, 92%); margin: auto; padding: 40px 0; }
        .profile-card { background: white; border-radius: 16px; box-shadow: 0 10px 35px rgba(0,0,0,0.08); overflow: hidden; }
        .profile-top { display: flex; gap: 30px; padding: 35px; background: linear-gradient(135deg, #E9FFF7, #F0FFF7); align-items: center; flex-wrap: wrap; }
        .profile-photo { width: 180px; height: 180px; border-radius: 50%; object-fit: cover; border: 5px solid white; box-shadow: 0 8px 25px rgba(21,101,192,0.25); flex-shrink: 0; }
        .profile-photo-placeholder { width: 180px; height: 180px; border-radius: 50%; background: #C5E8D9; display: flex; align-items: center; justify-content: center; font-size: 60px; color: #8CA396; border: 5px solid white; flex-shrink: 0; }
        .profile-info h1 { margin: 0 0 8px; color: #00A872; font-size: 26px; }
        .profile-info .role { color: #4F6A5E; font-size: 15px; margin-bottom: 12px; }
        .profile-info .contact { font-size: 14px; color: #4F6A5E; line-height: 2; }
        .profile-info .contact a { color: #00A872; text-decoration: none; direction: ltr; display: inline-block; }
        .profile-body { padding: 35px; }
        .profile-section { margin-bottom: 35px; }
        .profile-section:last-child { margin-bottom: 0; }
        .profile-section h3 { color: #00A872; font-size: 18px; margin: 0 0 15px; padding-bottom: 10px; border-bottom: 2px solid #E9FFF7; }
        .profile-section p { color: #4F6A5E; line-height: 2; margin: 0; }
        .timeline-list { list-style: none; margin: 0; padding: 0; }
        .timeline-list li { padding: 12px 20px; border-right: 3px solid #00A872; margin-bottom: 10px; background: #FFFFFF; border-radius: 6px; color: #1E4034; line-height: 1.8; }
        .empty-note { color: #8CA396; font-style: italic; font-size: 14px; }
        @media (max-width: 700px) {
            .profile-top { flex-direction: column; text-align: center; padding: 25px; }
            .profile-photo, .profile-photo-placeholder { width: 140px; height: 140px; }
            .profile-info h1 { font-size: 22px; }
            .profile-body { padding: 25px; }
        }
    
        /* ============ عکس بخشدار - مربع و بزرگ ============ */
        .bakhshdar-side-card {
            text-align: center;
            padding: 22px 16px;
        }
        .bakhshdar-side-card .photo {
            width: 100%;
            max-width: 220px;
            height: 220px;
            border-radius: 12px;
            object-fit: cover;
            border: 3px solid #FFD23F;
            box-shadow: 0 8px 25px rgba(255,213,79,0.4);
            display: block;
            margin: 0 auto 14px;
        }
        .bakhshdar-side-card .photo-ph {
            width: 100%;
            max-width: 220px;
            height: 220px;
            border-radius: 12px;
            background: linear-gradient(135deg, #E9FFF7, #F0FFF7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 80px;
            color: #8CA396;
            margin: 0 auto 14px;
            border: 3px solid #FFD23F;
            box-shadow: 0 8px 25px rgba(255,213,79,0.3);
        }
        .bakhshdar-side-card .label {
            display: inline-block;
            font-size: 11px;
            background: #0E2A1F;
            color: #FFD23F;
            padding: 3px 14px;
            border-radius: 14px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .bakhshdar-side-card h4 {
            margin: 0 0 4px;
            color: #0E2A1F;
            font-size: 17px;
            font-weight: 800;
        }
        .bakhshdar-side-card .role {
            font-size: 12.5px;
            color: #5A7166;
            margin: 0 0 16px;
        }
        .bakhshdar-side-card .btn {
            display: inline-block;
            background: #0E2A1F;
            color: #fff;
            padding: 10px 22px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .bakhshdar-side-card .btn:hover {
            background: #FFD23F;
            color: #0E2A1F;
            transform: translateY(-2px);
        }

        @media (max-width: 700px) {
            .bakhshdar-side-card .photo,
            .bakhshdar-side-card .photo-ph {
                max-width: 180px;
                height: 180px;
            }
        }

    </style>
    @include("partials.analytics")

<style>
/* CARD-HOVER-2026 */
.info-item,
.info-card,
[class*="info-"] {
    transition: transform .25s ease, box-shadow .25s ease !important;
}
.info-item:hover,
.info-card:hover {
    transform: translateY(-3px) !important;
    box-shadow: 0 8px 24px rgba(13,46,79,0.15) !important;
}
.v-gallery-item:hover {
    transform: translateY(-3px) !important;
    box-shadow: 0 12px 30px rgba(13,46,79,0.18) !important;
}
/* tel: — لینک تماس */
a[href^="tel:"] {
    direction: ltr;
    display: inline-block;
    font-weight: 600;
}
</style>

<link rel="stylesheet" href="{{ asset('css/persian-fonts.css') }}?v=11">
@include('partials.pwa')
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=12">
</head>
<body class="v3-body">

@include('partials.gov-header', ['headerTitle' => isset($section) ? 'پایگاه اطلاع‌رسانی بخشداری ' . $section->name : 'پایگاه اطلاع‌رسانی بخش‌های شهرستان چگنی'])
@include('partials.v3-crumbs', ['crumbs' => [
    ['label' => 'پرتال چگنی', 'url' => url('/')],
    ['label' => 'بخش ' . $section->name, 'url' => url('/')],
    ['label' => 'بخشدار'],
]])

<div class="container">
    <div class="profile-card">

        <div class="profile-top">
            @if($section->bakhshdar_photo)
                <img src="{{ asset('storage/' . $section->bakhshdar_photo) }}" alt="{{ $section->bakhshdar_name }}" class="profile-photo">
            @else
                <div class="profile-photo-placeholder">👤</div>
            @endif

            <div class="profile-info">
                <h1>{{ $section->bakhshdar_name ?? 'در حال تکمیل' }}</h1>
                <div class="role">
                    بخشدار {{ $section->name }}
                    @if($section->county) — شهرستان {{ $section->county }} @endif
                </div>
                <div class="contact">
                    @if($section->bakhshdar_phone)
                        <div>📞 <a href="tel:{{ $section->bakhshdar_phone }}">{{ $section->bakhshdar_phone }}</a></div>
                    @endif
                    @if($section->bakhshdar_email)
                        <div>✉️ <a href="mailto:{{ $section->bakhshdar_email }}">{{ $section->bakhshdar_email }}</a></div>
                    @endif
                    @if($section->bakhshdar_instagram)
                        @php
                            $ig = $section->bakhshdar_instagram;
                            $igUrl = \Illuminate\Support\Str::startsWith($ig, ['http://', 'https://'])
                                ? $ig
                                : 'https://instagram.com/' . ltrim($ig, '@/');
                        @endphp
                        <div>📷 <a href="{{ $igUrl }}" target="_blank" rel="noopener">صفحه اینستاگرام بخشدار</a></div>
                    @endif
                </div>
            </div>
        </div>

        <div class="profile-body">

            <div class="profile-section">
                <h3>📝 درباره بخشدار</h3>
                @if($section->bakhshdar_bio)
                    <p>{{ $section->bakhshdar_bio }}</p>
                @else
                    <p class="empty-note">بیوگرافی بخشدار در حال تکمیل است.</p>
                @endif
            </div>

            <div class="profile-section">
                <h3>🎓 تحصیلات</h3>
                @if(!empty(trim((string) ($section->bakhshdar_education ?? ''))))
                    <p style="white-space: pre-line; line-height: 2; color: #4F6A5E;">{{ $section->bakhshdar_education }}</p>
                @else
                    <p class="empty-note">اطلاعات تحصیلات در حال تکمیل است.</p>
                @endif
            </div>

            <div class="profile-section">
                <h3>💼 سوابق شغلی</h3>
                @if(!empty(trim((string) ($section->bakhshdar_experience ?? ''))))
                    <p style="white-space: pre-line; line-height: 2; color: #4F6A5E;">{{ $section->bakhshdar_experience }}</p>
                @else
                    <p class="empty-note">اطلاعات سوابق در حال تکمیل است.</p>
                @endif
            </div>

        </div>
    </div>
</div>

</body>
</html>