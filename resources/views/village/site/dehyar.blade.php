<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
@php
    $__dehyarHasContent = filled($village->dehyar_name) || filled($village->dehyar_photo) || filled($village->dehyar_phone) || filled($village->dehyar_bio);
    $__dehyarSection = is_string($village->section) ? $village->section : optional($village->section)->name;
    $__dehyarIntro = 'روستای ' . $village->name . ' در ' . ($__dehyarSection ? $__dehyarSection . ' ' : '') . 'شهرستان ' . ($village->county ?: 'چگنی') . '، استان ' . ($village->province ?: 'لرستان') . ' واقع شده است.';
@endphp
<title>معرفی دهیار روستای {{ $village->name }} چگنی</title>
<meta name="description" content="معرفی دهیار روستای {{ $village->name }} چگنی؛ نام، سوابق، تحصیلات و راه‌های ارتباطی با دفتر دهیاری در شهرستان چگنی، استان لرستان.">
<meta name="robots" content="{{ $__dehyarHasContent ? 'index, follow' : 'noindex, follow' }}">
<meta property="og:site_name" content="دهیاری روستای {{ $village->name }} چگنی">
<meta property="og:type" content="profile">
<meta property="og:title" content="معرفی دهیار روستای {{ $village->name }} چگنی">
<meta property="og:description" content="معرفی دهیار روستای {{ $village->name }} چگنی؛ نام، سوابق، تحصیلات و راه‌های ارتباطی با دفتر دهیاری در شهرستان چگنی، استان لرستان.">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary">
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: 'Vazirmatn', Tahoma, Arial, sans-serif; background: #F0FFF7; color: #0E2A1F; }
.wrap { width: min(900px, 94%); margin: 40px auto; padding: 0 15px; }
.profile-card { background: white; border-radius: 16px; box-shadow: 0 10px 35px rgba(0,0,0,0.08); overflow: hidden; }
.profile-top {
    display: flex; gap: 30px; padding: 35px;
    background: linear-gradient(135deg, #E9FFF7, #F0FFF7);
    align-items: center; flex-wrap: wrap;
}
.profile-photo {
    width: 240px; height: 240px; border-radius: 50%;
    object-fit: cover; border: 6px solid white;
    box-shadow: 0 0 0 1px #DFFEF3, 0 14px 35px rgba(0,168,114,0.28); flex-shrink: 0;
    display: block; transition: transform .2s ease, box-shadow .2s ease;
}
.profile-photo-btn {
    position: relative; padding: 0; border: 0; background: none; line-height: 0;
    border-radius: 50%; cursor: zoom-in; flex-shrink: 0;
}
.profile-photo-btn:hover .profile-photo {
    transform: scale(1.03);
    box-shadow: 0 0 0 1px #DFFEF3, 0 18px 42px rgba(0,168,114,0.38);
}
.profile-photo-btn:focus-visible { outline: 3px solid #00A872; outline-offset: 4px; }
.profile-photo-zoom {
    position: absolute; bottom: 8px; left: 8px; width: 38px; height: 38px;
    border-radius: 50%; background: rgba(14, 42, 31, .72); color: #fff;
    display: flex; align-items: center; justify-content: center; font-size: 18px;
    pointer-events: none; box-shadow: 0 4px 12px rgba(0,0,0,.25);
}
.profile-photo-placeholder {
    width: 240px; height: 240px; border-radius: 50%;
    background: #C5E8D9; display: flex; align-items: center; justify-content: center;
    font-size: 72px; color: #8CA396; border: 6px solid white; flex-shrink: 0;
}
.profile-info h1 { margin: 0 0 8px; color: #00A872; font-size: 26px; }
.profile-info .role { color: #4F6A5E; font-size: 15px; margin-bottom: 12px; }
.profile-info .contact { font-size: 14px; color: #4F6A5E; line-height: 2; }
.profile-info .contact a { color: #00A872; text-decoration: none; direction: ltr; display: inline-block; }
.profile-info .contact a:hover { text-decoration: underline; }
.profile-body { padding: 35px; }
.profile-section { margin-bottom: 35px; }
.profile-section:last-child { margin-bottom: 0; }
.profile-section h3 {
    color: #00A872; font-size: 18px; margin: 0 0 15px;
    padding-bottom: 10px; border-bottom: 2px solid #E9FFF7;
}
.profile-section p { color: #4F6A5E; line-height: 2; margin: 0; white-space: pre-line; }
.empty-note { color: #8CA396; font-style: italic; font-size: 14px; }
@media (max-width: 700px) {
    .profile-top { flex-direction: column; text-align: center; padding: 25px; }
    .profile-photo, .profile-photo-placeholder { width: 180px; height: 180px; }
    .profile-photo-placeholder { font-size: 56px; }
    .profile-photo-zoom { width: 32px; height: 32px; font-size: 15px; bottom: 5px; left: 5px; }
    .profile-info h1 { font-size: 22px; }
    .profile-body { padding: 25px; }
}
</style>
<link rel="stylesheet" href="{{ asset('css/persian-fonts.css') }}?v=11">
@include('partials.site-animations')
@include('partials.pwa')
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=12">
</head>
<body class="v3-body">

@include('partials.gov-header', ['headerTitle' => 'معرفی دهیار ' . $village->name])
@include('partials.v3-village-nav', ['label' => 'دهیاری و دهیار'])
<div class="wrap">
    <div class="profile-card">

        <div class="profile-top">
            @if($village->dehyar_photo)
                <button type="button" class="profile-photo-btn" data-photo-zoom="{{ asset('storage/' . $village->dehyar_photo) }}" data-photo-caption="{{ $village->dehyar_name }}" aria-label="بزرگ‌نمایی عکس دهیار">
                    <img src="{{ asset('storage/' . $village->dehyar_photo) }}" alt="{{ $village->dehyar_name }}" class="profile-photo">
                    <span class="profile-photo-zoom" aria-hidden="true">🔍</span>
                </button>
            @else
                <div class="profile-photo-placeholder">👤</div>
            @endif

            <div class="profile-info">
                <h1>{{ $village->dehyar_name ?? 'در حال تکمیل' }}</h1>
                <div class="role">دهیار روستای {{ $village->name }}</div>
                <div class="contact">
                    @if($village->dehyar_phone)
                        <div>📞 <a href="tel:{{ $village->dehyar_phone }}">{{ $village->dehyar_phone }}</a></div>
                    @endif
                    @if($village->dehyar_email)
                        <div>✉️ <a href="mailto:{{ $village->dehyar_email }}">{{ $village->dehyar_email }}</a></div>
                    @endif
                    @if($village->dehyar_instagram)
                        @php
                            $ig = $village->dehyar_instagram;
                            $igUrl = \Illuminate\Support\Str::startsWith($ig, ['http://', 'https://'])
                                ? $ig
                                : 'https://instagram.com/' . ltrim($ig, '@/');
                        @endphp
                        <div>📷 <a href="{{ $igUrl }}" target="_blank" rel="noopener">صفحه اینستاگرام دهیار</a></div>
                    @endif
                    @if($village->dehyar_hours)
                        <div>🕐 ساعات حضور: {{ $village->dehyar_hours }}</div>
                    @endif
                </div>
            </div>
        </div>

        <div class="profile-body">

            <div class="profile-section">
                <p>{{ $__dehyarIntro }}@if(filled($village->dehyar_name)) امور دهیاری این روستا بر عهده {{ $village->dehyar_name }} است.@endif</p>
            </div>

            <div class="profile-section">
                <h3>📝 درباره دهیار</h3>
                @if($village->dehyar_bio)
                    <p>{{ $village->dehyar_bio }}</p>
                @else
                    <p class="empty-note">بیوگرافی دهیار در حال تکمیل است.</p>
                @endif
            </div>

            <div class="profile-section">
                <h3>🎓 تحصیلات</h3>
                @if($village->dehyar_education)
                    <p>{{ $village->dehyar_education }}</p>
                @else
                    <p class="empty-note">اطلاعات تحصیلات در حال تکمیل است.</p>
                @endif
            </div>

            <div class="profile-section">
                <h3>💼 سوابق شغلی</h3>
                @if($village->dehyar_experience)
                    <p>{{ $village->dehyar_experience }}</p>
                @else
                    <p class="empty-note">اطلاعات سوابق در حال تکمیل است.</p>
                @endif
            </div>

            <div style="text-align:center;margin-top:30px;">
                <a href="{{ route('public.village.show', $village->slug) }}"
                   style="display:inline-block;background:#00A872;color:white;padding:12px 30px;border-radius:8px;text-decoration:none;font-weight:600;">
                    → بازگشت به سایت روستا
                </a>
            </div>

        </div>
    </div>
</div>

@include('partials.gov-footer')
@include('partials.photo-lightbox')

</body>
</html>
