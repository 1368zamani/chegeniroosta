<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>مصوبات شورای اسلامی روستای {{ $village->name }} چگنی</title>
<meta name="description" content="مصوبات و صورت‌جلسات شورای اسلامی روستای {{ $village->name }} چگنی در شهرستان چگنی، استان لرستان.">
<meta name="robots" content="{{ $resolutions->count() > 0 ? 'index, follow' : 'noindex, follow' }}">
<meta property="og:site_name" content="دهیاری روستای {{ $village->name }} چگنی">
<meta property="og:type" content="website">
<meta property="og:title" content="مصوبات شورای اسلامی روستای {{ $village->name }} چگنی">
<meta property="og:description" content="مصوبات و صورت‌جلسات شورای اسلامی روستای {{ $village->name }} چگنی در شهرستان چگنی، استان لرستان.">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary">
<link rel="canonical" href="{{ url()->current() }}">
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: 'Vazirmatn', Tahoma, Arial, sans-serif; background: #F0FFF7; color: #0E2A1F; }
.wrap { max-width: 1000px; margin: 30px auto; padding: 0 15px; }
.page-title { font-size: 26px; color: #00A872; margin: 0 0 25px; padding-bottom: 15px; border-bottom: 3px solid #FFD23F; }
.page-title span { color: #007854; }

.res-stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: 12px; margin-bottom: 25px; }
.res-stat { background: white; border-radius: 12px; padding: 16px; text-align: center; box-shadow: 0 3px 12px rgba(0,0,0,.06); border-top: 4px solid #00A872; }
.res-stat .num { font-size: 22px; font-weight: 800; color: #00A872; display: block; }
.res-stat .lbl { font-size: 12px; color: #5A7166; margin-top: 4px; }

.res-card {
    background: white;
    border-radius: 14px;
    padding: 22px 24px;
    margin-bottom: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,.06);
    border-right: 5px solid #00A872;
    transition: transform .2s, box-shadow .2s;
}
.res-card:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(0,168,114,.12); }

.res-card.status-approved { border-right-color: #4F6A5E; }
.res-card.status-in_progress { border-right-color: #F0BC1F; }
.res-card.status-completed { border-right-color: #00A872; }
.res-card.status-suspended { border-right-color: #5A7166; }
.res-card.status-rejected { border-right-color: #008F61; }

.res-header { display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 12px; margin-bottom: 14px; }
.res-title { margin: 0; font-size: 18px; color: #007854; line-height: 1.5; flex: 1; min-width: 250px; }
.res-badge { display: inline-block; padding: 5px 14px; border-radius: 20px; font-size: 12px; font-weight: 700; white-space: nowrap; }

.res-meta { display: flex; flex-wrap: wrap; gap: 16px; color: #5A7166; font-size: 12.5px; margin-bottom: 14px; }
.res-meta span { display: inline-flex; align-items: center; gap: 5px; }

.res-description { color: #4F6A5E; line-height: 2; font-size: 14px; margin-bottom: 18px; white-space: pre-line; }

.res-progress { margin-top: 15px; }
.res-progress-label { display: flex; justify-content: space-between; font-size: 12px; color: #4F6A5E; margin-bottom: 6px; }
.res-progress-bar { background: #E0F7EE; border-radius: 10px; height: 12px; overflow: hidden; }
.res-progress-fill { height: 100%; border-radius: 10px; transition: width .5s ease; }

.res-note { background: #FFFFFF; border-right: 3px solid #00A872; padding: 12px 16px; border-radius: 8px; margin-top: 14px; font-size: 13px; color: #4F6A5E; line-height: 1.9; }
.res-note strong { color: #007854; display: block; margin-bottom: 6px; }

.res-attachment { display: inline-block; margin-top: 12px; padding: 7px 16px; background: #F0FFF8; color: #00A872; text-decoration: none; border-radius: 8px; font-size: 13px; border: 1px solid #A5FFDF; }

.empty-box { background: white; padding: 60px 20px; text-align: center; border-radius: 14px; color: #8CA396; }
.empty-box .icon { font-size: 60px; margin-bottom: 14px; }

@media (max-width: 700px) {
    .page-title { font-size: 20px; }
    .res-card { padding: 18px; }
    .res-title { font-size: 15.5px; }
}
</style>
<link rel="stylesheet" href="{{ asset('css/persian-fonts.css') }}?v=11">
@include('partials.site-animations')
@include('partials.pwa')
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=12">
</head>
<body class="v3-body">

@include('partials.gov-header', ['headerTitle' => 'مصوبات شورای اسلامی ' . $village->name])
@include('partials.v3-village-nav', ['label' => 'مصوبات شورای اسلامی'])
<div class="wrap">

    <h1 class="page-title">مصوبات شورای اسلامی <span>{{ $village->name }}</span></h1>

    @if($resolutions->count() > 0)

        {{-- آمار --}}
        @php
            $total = $resolutions->count();
            $completed = $resolutions->where('status', 'completed')->count();
            $inProgress = $resolutions->where('status', 'in_progress')->count();
            $avgProgress = $resolutions->avg('progress_percent') ?: 0;
        @endphp
        <div class="res-stats">
            <div class="res-stat"><span class="num">{{ $total }}</span><span class="lbl">کل مصوبات</span></div>
            <div class="res-stat"><span class="num">{{ $inProgress }}</span><span class="lbl">در حال اجرا</span></div>
            <div class="res-stat"><span class="num">{{ $completed }}</span><span class="lbl">اجرا شده</span></div>
            <div class="res-stat"><span class="num">{{ round($avgProgress) }}%</span><span class="lbl">میانگین پیشرفت</span></div>
        </div>

        {{-- لیست مصوبات --}}
        @foreach($resolutions as $res)
            <div class="res-card status-{{ $res->status }}">
                <div class="res-header">
                    <h3 class="res-title">{{ $res->title }}</h3>
                    <span class="res-badge" style="background:{{ $res->status_bg }};color:{{ $res->status_color }};">
                        {{ $res->status_label }}
                    </span>
                </div>

                <div class="res-meta">
                    @if($res->session_number)
                        <span>📌 جلسه شماره {{ $res->session_number }}</span>
                    @endif
                    @if($res->session_date)
                        <span>📅 {{ jalali($res->session_date) }}</span>
                    @endif
                    @if($res->budget)
                        <span>💰 {{ number_format($res->budget) }} ریال</span>
                    @endif
                    @if($res->deadline)
                        <span>⏰ مهلت: {{ jalali($res->deadline) }}</span>
                    @endif
                </div>

                @if($res->description)
                    <div class="res-description">{{ $res->description }}</div>
                @endif

                {{-- نوار پیشرفت --}}
                <div class="res-progress">
                    <div class="res-progress-label">
                        <span>📊 میزان پیشرفت</span>
                        <span style="color:{{ $res->status_color }};font-weight:700;">{{ $res->progress_percent }}%</span>
                    </div>
                    <div class="res-progress-bar">
                        <div class="res-progress-fill" style="width:{{ $res->progress_percent }}%;background:{{ $res->status_color }};"></div>
                    </div>
                </div>

                @if($res->admin_note)
                    <div class="res-note">
                        <strong>📝 توضیحات پیگیری:</strong>
                        {{ $res->admin_note }}
                    </div>
                @endif

                @if($res->attachment)
                    {{-- دانلود از مسیر شمارش‌دار (تعداد دانلود ثبت می‌شود) --}}
                    <a href="{{ route('download.file', ['resolution', $res->id]) }}" class="res-attachment">
                        📎 دانلود فایل پیوست
                        @if($res->stat_downloads > 0)
                            <span style="color:#4F6A5E;font-size:12px;">({{ \App\Support\Number::fa(number_format($res->stat_downloads)) }} دانلود)</span>
                        @endif
                    </a>
                @endif
            </div>
        @endforeach

    @else
        <div class="empty-box">
            <div class="icon">📋</div>
            <p>هنوز مصوبه‌ای برای این روستا ثبت نشده است.</p>
        </div>
    @endif

</div>

@include('partials.gov-footer')
@include('partials.back-to-top')

</body>
</html>
