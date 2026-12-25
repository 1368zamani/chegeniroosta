<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اخبار و اطلاعیه‌های روستای {{ $village->name }} چگنی | پایگاه اطلاع‌رسانی چگنی</title>
    <meta name="description" content="آخرین اخبار، اطلاعیه‌ها و اعلامیه‌های دهیاری روستای {{ $village->name }} چگنی در شهرستان چگنی، استان لرستان.">
    <meta name="robots" content="{{ $news->count() > 0 ? 'index, follow' : 'noindex, follow' }}">
    <meta property="og:site_name" content="دهیاری روستای {{ $village->name }} چگنی">
    <meta property="og:type" content="website">
    <meta property="og:title" content="اخبار و اطلاعیه‌های روستای {{ $village->name }} چگنی">
    <meta property="og:description" content="آخرین اخبار، اطلاعیه‌ها و اعلامیه‌های دهیاری روستای {{ $village->name }} چگنی در شهرستان چگنی، استان لرستان.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Vazirmatn', Tahoma, Arial, sans-serif; background: #F0FFF7; color: #0E2A1F; }
        .wrap { width: min(1100px, 94%); margin: 30px auto; padding: 0 10px; }
        .page-title { font-size: 26px; color: #0E2A1F; margin: 0 0 25px; padding-bottom: 15px; border-bottom: 3px solid #FFD23F; }
        .page-title span { color: #00A872; }
        .news-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
        .news-card {
            background: white; border-radius: 14px; overflow: hidden;
            box-shadow: 0 4px 18px rgba(0,0,0,.06);
            transition: transform .25s ease, box-shadow .25s ease;
            display: flex; flex-direction: column;
        }
        .news-card:hover { transform: translateY(-5px); box-shadow: 0 14px 35px rgba(14,42,31,.15); }
        .news-thumb { width: 100%; height: 200px; object-fit: cover; display: block; background: #E9FFF7; }
        .news-thumb-placeholder {
            width: 100%; height: 200px; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #E9FFF7, #DFFEF3); font-size: 60px; color: #8CA396;
        }
        .news-body { padding: 20px; display: flex; flex-direction: column; flex: 1; }
        .news-meta { font-size: 12px; color: #5A7166; margin-bottom: 8px; display: flex; gap: 12px; flex-wrap: wrap; }
        .news-meta .pinned { background: #FFD23F; color: #0E2A1F; padding: 2px 8px; border-radius: 12px; font-weight: 700; }
        .news-body h3 { margin: 0 0 10px; font-size: 17px; color: #0E2A1F; line-height: 1.6; }
        .news-body h3 a { color: inherit; text-decoration: none; }
        .news-body h3 a:hover { color: #00A872; }
        .news-excerpt { color: #4F6A5E; font-size: 13.5px; line-height: 1.9; margin: 0 0 15px; flex: 1; }
        .news-btn {
            display: inline-block; padding: 9px 18px; background: #0E2A1F; color: #fff;
            text-decoration: none; border-radius: 8px; font-size: 13px; font-weight: 600;
            align-self: flex-start; transition: background .2s;
        }
        .news-btn:hover { background: #FFD23F; color: #0E2A1F; }
        .pagination { margin-top: 30px; display: flex; justify-content: center; }
        .pagination a, .pagination span {
            display: inline-block; padding: 8px 14px; margin: 0 4px; border-radius: 6px;
            background: white; color: #0E2A1F; text-decoration: none; font-size: 13px;
            box-shadow: 0 2px 6px rgba(0,0,0,.06);
        }
        .pagination .active { background: #0E2A1F; color: #fff; }
        .empty-box {
            background: white; padding: 60px 20px; text-align: center;
            border-radius: 14px; color: #8CA396; font-size: 15px;
        }
        .empty-box .icon { font-size: 60px; margin-bottom: 15px; }
        @media (max-width: 700px) {
            .page-title { font-size: 20px; }
            .news-grid { grid-template-columns: 1fr; }
        }
    </style>
<link rel="stylesheet" href="{{ asset('css/persian-fonts.css') }}?v=11">
@include('partials.site-animations')
@include('partials.pwa')
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=12">
</head>
<body class="v3-body">
@include('partials.gov-header', ['headerTitle' => 'اخبار روستای ' . $village->name])
@include('partials.v3-village-nav', ['label' => 'اخبار و اطلاعیه‌ها'])
<div class="wrap">
    <h1 class="page-title">اخبار و اطلاعیه‌های <span>{{ $village->name }}</span></h1>

    @if($news->count() > 0)
        <div class="news-grid">
            @foreach($news as $item)
                <div class="news-card">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="news-thumb" loading="lazy">
                    @else
                        <div class="news-thumb-placeholder">📰</div>
                    @endif
                    <div class="news-body">
                        <div class="news-meta">
                            @if($item->is_pinned)<span class="pinned">📌 سنجاق شده</span>@endif
                            <span>📅 {{ $item->published_at ? jalali($item->published_at) : jalali($item->created_at) }}</span>
                            <span title="تعداد بازدید">👁 {{ \App\Support\Number::fa(number_format($item->stat_views)) }} بازدید</span>
                        </div>
                        <h3><a href="{{ route('village.site.news.show', [$village->slug, $item->id, $item->shortSlug()]) }}">{{ $item->title }}</a></h3>
                        @if($item->excerpt)
                            <p class="news-excerpt">{{ \Illuminate\Support\Str::limit($item->excerpt, 140) }}</p>
                        @else
                            <p class="news-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($item->body), 140) }}</p>
                        @endif
                        <a href="{{ route('village.site.news.show', [$village->slug, $item->id, $item->shortSlug()]) }}" class="news-btn">ادامه مطلب →</a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination">{{ $news->links() }}</div>
    @else
        <div class="empty-box">
            <div class="icon">📰</div>
            <p>هنوز خبری برای این روستا ثبت نشده است.</p>
        </div>
    @endif
</div>

@include('partials.gov-footer')
</body>
</html>

<style>
    /* Fix Invisible News Text & Cards */
    .news-card {
        background-color: #ffffff !important;
        border: 1px solid #DFF7EC !important;
        border-radius: 8px !important;
        margin-bottom: 15px !important;
        display: flex !important;
        gap: 15px !important;
        padding: 15px !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05) !important;
    }
    .news-card .news-body {
        color: #0E2A1F !important;
        width: 100% !important;
    }
    .news-card .news-body h3 a {
        color: #14302A !important;
        font-weight: bold !important;
        text-decoration: none !important;
        font-size: 18px !important;
    }
    .news-card .news-body h3 a:hover {
        color: #008F61 !important;
    }
    .news-card .news-body .news-excerpt {
        color: #455E52 !important;
        font-size: 14px !important;
        line-height: 1.6 !important;
        margin: 10px 0 !important;
    }
    .news-card .news-meta {
        color: #5A7166 !important;
        font-size: 13px !important;
        display: flex !important;
        gap: 15px !important;
        margin-bottom: 10px !important;
    }
    .news-card .news-btn {
        display: inline-block !important;
        background-color: #00A872 !important;
        color: white !important;
        padding: 8px 18px !important;
        border-radius: 6px !important;
        text-decoration: none !important;
        font-size: 14px !important;
        margin-top: 10px !important;
        transition: 0.3s !important;
    }
    .news-card .news-btn:hover {
        background-color: #008F61 !important;
    }
    .news-thumb {
        width: 150px !important;
        height: 150px !important;
        object-fit: cover !important;
        border-radius: 8px !important;
    }

    /* Fix Pagination Style */
    .pagination {
        margin-top: 30px !important;
        display: flex !important;
        justify-content: center !important;
        width: 100% !important;
    }
    .pagination nav {
        width: 100% !important;
    }
    .pagination nav > div:first-child {
        text-align: center !important;
        margin-bottom: 15px !important;
        color: #455E52 !important;
        font-size: 14px !important;
    }
    .pagination ul {
        display: flex !important;
        justify-content: center !important;
        gap: 8px !important;
        padding: 0 !important;
        list-style: none !important;
        flex-wrap: wrap !important;
    }
    .pagination li a, .pagination li span {
        display: inline-block !important;
        padding: 8px 14px !important;
        background: #EFFAF4 !important;
        border: 1px solid #C5E8D9 !important;
        border-radius: 6px !important;
        color: #27423A !important;
        text-decoration: none !important;
        font-size: 14px !important;
    }
    .pagination li a:hover {
        background: #00A872 !important;
        color: white !important;
        border-color: #00A872 !important;
    }
    .pagination li.active span, .pagination li[aria-current="page"] span {
        background: #00A872 !important;
        color: white !important;
        border-color: #00A872 !important;
        font-weight: bold !important;
    }
    .pagination svg {
        width: 16px !important;
        height: 16px !important;
        display: inline-block !important;
    }
    @media (max-width: 768px) {
        .news-card { flex-direction: column !important; }
        .news-thumb { width: 100% !important; height: 200px !important; }
    }
</style>
