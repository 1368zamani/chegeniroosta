<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'روستای ' . ($village->name ?? 'روستا') . ' چگنی | پایگاه اطلاع‌رسانی روستاهای چگنی')</title>
    @hasSection('seo_description')
        <meta name="description" content="@yield('seo_description')">
    @else
        <meta name="description" content="{{ 'پایگاه اطلاع‌رسانی روستای ' . ($village->name ?? 'روستا') . ' چگنی — اخبار، معرفی روستا، امکانات، پروژه‌ها و خدمات دهیاری در شهرستان چگنی، استان لرستان.' }}">
    @endif
    <meta name="robots" content="@yield('seo_robots', 'index, follow')">
    <meta property="og:site_name" content="دهیاری روستای {{ $village->name ?? 'روستا' }} چگنی">
    <meta property="og:type" content="website">
    @hasSection('og_title')
        <meta property="og:title" content="@yield('og_title')">
    @else
        <meta property="og:title" content="@yield('title', 'روستای ' . ($village->name ?? 'روستا') . ' چگنی | پایگاه اطلاع‌رسانی روستاهای چگنی')">
    @endif
    @hasSection('og_description')
        <meta property="og:description" content="@yield('og_description')">
    @else
        @hasSection('seo_description')
            <meta property="og:description" content="@yield('seo_description')">
        @else
            <meta property="og:description" content="{{ 'پایگاه اطلاع‌رسانی روستای ' . ($village->name ?? 'روستا') . ' چگنی — اخبار، معرفی روستا، امکانات، پروژه‌ها و خدمات دهیاری در شهرستان چگنی، استان لرستان.' }}">
        @endif
    @endif
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <meta name="theme-color" content="#00A872">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    {{-- Tailwind محلی: بدنهٔ صفحات قدیمی روستا بر پایهٔ کلاس‌های کاربردی نوشته شده‌اند --}}
    <script src="{{ asset('vendor/tailwind/tailwind.js') }}"></script>
    @include('partials.tailwind-v3-config')
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=12">
    @yield('head')
    @include('partials.pwa')
    <link rel="canonical" href="{{ url()->current() }}">
</head>
<body class="v3-body">

@include('partials.gov-header', ['headerTitle' => 'روستای ' . ($village->name ?? '')])

<div class="v3-wrap">
    @include('partials.v3-village-nav', [
        'label' => trim($__env->yieldContent('title')) ?: ($village->name ?? ''),
        'heading' => true,
    ])

    @yield('content')
</div>

@include('partials.gov-footer')
@include('partials.back-to-top')

@yield('scripts')
</body>
</html>
