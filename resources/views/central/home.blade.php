<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>روستاهای چگنی | پایگاه اطلاع‌رسانی شهرستان چگنی لرستان</title>
    <meta name="description" content="پایگاه اطلاع‌رسانی روستاهای چگنی و بخش‌های شهرستان چگنی لرستان؛ اخبار چگنی، معرفی روستاها، بخشداری ویسیان، دهیاری‌ها و خدمات روستایی.">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#00A872">

    <meta property="og:site_name" content="وزارت کشور - استانداری لرستان">
    <meta property="og:type" content="website">
    <meta property="og:title" content="روستاهای چگنی | پایگاه اطلاع‌رسانی شهرستان چگنی لرستان">
    <meta property="og:description" content="پایگاه اطلاع‌رسانی روستاهای چگنی و بخش‌های شهرستان چگنی لرستان؛ اخبار چگنی، معرفی روستاها و خدمات روستایی.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/logo-gov-lorestan.svg') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:image" content="{{ asset('images/logo-gov-lorestan.svg') }}">

    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="preload" href="{{ asset('fonts/lalezar-arabic.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/mikhak-regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/mikhak-bold.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=12">
    @include('partials.pwa')
    @include('partials.org-jsonld')
</head>
<body class="v3-body">

@include('partials.gov-header')

<main>
    <div class="v3-wrap">

        {{-- ══════════ هیرو ══════════ --}}
        <section class="hero">
            <div class="hero-copy reveal">
                <span class="eyebrow"><i></i> سامانهٔ رسمی اطلاع‌رسانی · استان لرستان</span>
                <h1>به پایگاه اطلاع‌رسانی <em>روستاهای چگنی</em> خوش آمدید</h1>
                <p class="lede">چگنی روستا یک پایگاه واحد برای <a href="/all-news">اخبار</a>، خدمات و معرفی روستاهاست. از <a href="/#sections">فهرست بخش‌های شهرستان</a> وارد صفحهٔ بخش موردنظر شوید؛ هر روستا نشانی دائمی دارد.</p>

                <form class="search" role="search" action="{{ route('search.index') }}" method="GET">
                    <svg><use href="#i-search"/></svg>
                    <input type="search" name="q" placeholder="جستجو در روستاها، اخبار و خدمات…" aria-label="جستجو">
                    <button class="btn btn-primary" type="submit">جستجو</button>
                </form>

                <div class="hero-tags">
                    <span class="tag"><svg><use href="#i-gov"/></svg> {{ \App\Support\Number::fa(number_format($sections->count())) }} بخش</span>
                    <span class="tag"><svg><use href="#i-homes"/></svg>
                        {{ \App\Support\Number::fa(number_format($sections->sum(fn($s) => $s->villages()->count()))) }} روستا
                    </span>
                    <span class="tag gold"><svg><use href="#i-news"/></svg>
                        {{ \App\Support\Number::fa(number_format($newsTotal ?? ($news->count() ?? 0))) }} خبر
                    </span>
                </div>
            </div>

            @php
                $__portalPhoto = null;
                $__heroSetting = \App\Models\SiteSetting::get('hero_image', null);
                if ($__heroSetting) {
                    if (\Illuminate\Support\Facades\Storage::disk('public')->exists($__heroSetting)) {
                        $__portalPhoto = asset('storage/' . $__heroSetting);
                    }
                }
                if (!$__portalPhoto) {
                    foreach ($sections as $__s) {
                        if ($__s->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($__s->cover_image)) {
                            $__portalPhoto = asset('storage/' . $__s->cover_image);
                            break;
                        }
                    }
                }
            @endphp
            @include('partials.hero-art', [
                'order' => ['photo', 'symbol'],
                'photo' => $__portalPhoto,
                'alt' => 'شهرستان چگنی',
                'pin' => 'شهرستان چگنی · لرستان',
                'kicker' => 'پایگاه اطلاع‌رسانی',
                'title' => 'چگنی',
                'subtitle' => 'شهرستان چگنی · استان لرستان',
                'stats' => [
                    \App\Support\Number::fa(number_format($sections->count())) . ' بخش',
                    \App\Support\Number::fa(number_format($sections->sum(fn($s) => $s->villages()->count()))) . ' روستا',
                    \App\Support\Number::fa(number_format($newsTotal ?? ($news->count() ?? 0))) . ' خبر',
                ],
                'initial' => 'چ',
            ])
        </section>

            {{-- ══════════ آخرین اخبار (کادر بزرگ چرخان) ══════════ --}}
        @if(isset($news) && $news->count() > 0)
            @php
                if (!isset($__newsUrl)) {
                    $__newsUrl = function ($item) {
                        $sec = $item->section;
                        if ($sec && $sec->subdomain) {
                            return request()->getScheme() . '://' . $sec->subdomain . '.' . config('app.base_domain') . '/news/' . $item->id . '/' . $item->shortSlug();
                        }
                        return null;
                    };
                }
            @endphp
            <section class="block" id="latest" aria-labelledby="latestTitle">
                <header class="block-head reveal">
                    <div>
                        <span class="kicker-line">تازه‌ترین‌ها</span>
                        <h2 id="latestTitle">آخرین اخبار شهرستان</h2>
                        <p>پنج خبر آخر از همهٔ بخش‌ها</p>
                    </div>
                    <a class="link-more" href="/all-news">همهٔ اخبار <svg><use href="#i-arrow"/></svg></a>
                </header>

                <div class="feat-big reveal" data-autoplay="3000">
                    @foreach($news->take(5) as $fi => $fnews)
                        @php $__furl = $__newsUrl($fnews); @endphp
                        <a class="feat-slide {{ $fi === 0 ? 'active' : '' }}" data-feat-idx="{{ $fi }}" href="{{ $__furl ?: '#' }}" @if($__furl) aria-label="{{ $fnews->title }}" @endif>
                            @if($fnews->image)
                                <img class="feat-bg" src="{{ asset('storage/' . $fnews->image) }}" alt="{{ $fnews->title }}" width="1600" height="900" loading="{{ $fi === 0 ? 'eager' : 'lazy' }}" decoding="async"{!! $fi === 0 ? ' fetchpriority="high"' : '' !!}>
                            @endif
                            <div class="feat-cap">
                                <span class="chip"><svg><use href="#i-news"/></svg> {{ $fnews->section->name ?? 'بخش' }}</span>
                                <h3>{{ $fnews->title }}</h3>
                                @if($fnews->excerpt)
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($fnews->excerpt), 160) }}</p>
                                @endif
                                <div class="meta">
                                    @if($fnews->published_at)
                                        <span><svg><use href="#i-calendar"/></svg> {{ \App\Support\Number::fa(\Morilog\Jalali\Jalalian::fromCarbon($fnews->published_at)->format('Y/m/d')) }}</span>
                                    @endif
                                    @if(($fnews->stat_views ?? 0) > 0)
                                        <span><svg><use href="#i-eye"/></svg> {{ \App\Support\Number::fa(number_format($fnews->stat_views)) }} بازدید</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                    <div class="feat-dots">
                        @foreach($news->take(5) as $fi => $fnews)
                            <button type="button" class="feat-dot {{ $fi === 0 ? 'active' : '' }}" data-feat-idx="{{ $fi }}" aria-label="خبر {{ $fi + 1 }}"></button>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

            @php
                if (!isset($__newsUrl)) {
                    $__newsUrl = function ($item) {
                        $sec = $item->section;
                        if ($sec && $sec->subdomain) {
                            return request()->getScheme() . '://' . $sec->subdomain . '.' . config('app.base_domain') . '/news/' . $item->id . '/' . $item->shortSlug();
                        }
                        return null;
                    };
                }
            @endphp

            @php $__allNews = $news ?? collect(); @endphp
            @if($__allNews->count() > 0)
                <style>
                    .news-list-vertical{display:flex;flex-direction:column;gap:16px;margin-top:18px}
                    .news-rect{display:flex;flex-direction:row;background:#fff;border:1px solid #eadfce;border-radius:16px;overflow:hidden;text-decoration:none;color:inherit;box-shadow:0 6px 18px rgba(90,52,24,.05);transition:transform .18s ease,box-shadow .18s ease}
                    .news-rect:hover{transform:translateY(-2px);box-shadow:0 10px 24px rgba(90,52,24,.1)}
                    .news-rect-img{flex:0 0 280px;max-width:280px;min-height:180px;background:#f6efe4;position:relative}
                    .news-rect-img img{width:100%;height:100%;object-fit:cover;display:block;position:absolute;inset:0}
                    .news-rect-fallback{display:flex;align-items:center;justify-content:center;width:100%;height:100%;min-height:180px;color:#c8a97a;background:linear-gradient(135deg,#fbf3e8,#f1e4d2)}
                    .news-rect-fallback svg{width:48px;height:48px;fill:currentColor}
                    .news-rect-body{flex:1;min-width:0;padding:18px 20px;display:flex;flex-direction:column;justify-content:center;gap:8px}
                    .news-rect-top{display:flex;align-items:center;gap:10px;flex-wrap:wrap;font-size:12px;color:#7a6a58}
                    .news-rect-date{display:inline-flex;align-items:center;gap:5px}
                    .news-rect-date svg,.news-rect-meta svg,.news-rect-top .chip svg{width:14px;height:14px;fill:currentColor;flex:0 0 auto}
                    .news-rect-top .chip{display:inline-flex;align-items:center;gap:5px;background:#fff7ea;border:1px solid #f0dfc7;color:#8a5a2b;padding:4px 10px;border-radius:999px;font-size:12px;font-weight:700}
                    .news-rect-title{margin:0;font-size:20px;line-height:1.7;color:#2f241a;font-weight:800}
                    .news-rect-excerpt{margin:0;font-size:14px;line-height:1.9;color:#5f5346}
                    .news-rect-meta{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-top:4px;font-size:12px;color:#7a6a58}
                    .news-rect-meta span{display:inline-flex;align-items:center;gap:5px}
                    .news-rect-more{margin-inline-start:auto;color:#b8682a;font-weight:700}
                    .news-rect-more svg{width:15px;height:15px;fill:currentColor}
                    @media (max-width: 800px){
                        .news-rect{flex-direction:column}
                        .news-rect-img{flex:none;max-width:none;width:100%;min-height:210px;height:210px}
                        .news-rect-img img{position:relative;height:210px}
                        .news-rect-title{font-size:18px}
                    }
                </style>
                <div class="news-list-vertical reveal" aria-label="????? ?????">
                    @foreach($__allNews as $i => $item)
                        @php $__tone = ['tone-a', 'tone-b', 'tone-c'][$i % 3]; @endphp
                        <a class="news-rect {{ $__tone }}" href="{{ $__newsUrl($item) ?: '#' }}">
                            <div class="news-rect-img">
                                @if($item->image)
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" width="480" height="300" loading="lazy" decoding="async">
                                @else
                                    <span class="news-rect-fallback">
                                        <svg><use href="#i-news"/></svg>
                                    </span>
                                @endif
                            </div>
                            <div class="news-rect-body">
                                <div class="news-rect-top">
                                    @if($item->section)
                                        <span class="chip"><svg><use href="#i-news"/></svg> {{ $item->section->name }}</span>
                                    @endif
                                    @if($item->published_at)
                                        <span class="news-rect-date"><svg><use href="#i-calendar"/></svg> {{ \App\Support\Number::fa(\Morilog\Jalali\Jalalian::fromCarbon($item->published_at)->format('Y/m/d')) }}</span>
                                    @endif
                                </div>
                                <h3 class="news-rect-title">{{ $item->title }}</h3>
                                @if($item->excerpt)
                                    <p class="news-rect-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt), 170) }}</p>
                                @endif
                                <div class="news-rect-meta">
                                    @if(($item->stat_views ?? 0) > 0)
                                        <span><svg><use href="#i-eye"/></svg> {{ \App\Support\Number::fa(number_format($item->stat_views)) }} ??????</span>
                                    @endif
                                    <span class="news-rect-more">?????? ??? <svg><use href="#i-arrow"/></svg></span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-note reveal">???? ???? ????? ???? ???.</div>
            @endif

        {{-- ══════════ بخش‌ها ══════════ --}}
        <section class="block" id="sections" aria-labelledby="sectionsTitle">
            <header class="block-head reveal">
                <div>
                    <span class="kicker-line">نقشهٔ شهرستان</span>
                    <h2 id="sectionsTitle">بخش‌های شهرستان چگنی</h2>
                    <p>برای ورود به پایگاه اطلاع‌رسانی هر بخش، روی آن بزنید</p>
                </div>
            </header>

            @if($sections->count() > 0)
                <div class="section-cards">
                    @foreach($sections as $i => $sec)
                        @php
                            $__sub = $sec->subdomain;
                            $__secUrl = $__sub
                                ? request()->getScheme() . '://' . $__sub . '.' . config('app.base_domain')
                                : '/#sections';
                            $__tone = ['', 'tone-b', 'tone-c'][$i % 3];
                        @endphp
                        <a class="s-card {{ $__tone }} reveal" href="{{ $__secUrl }}" style="--d:{{ ($i % 3) * 110 }}ms">
                            <span class="arc"></span>
                            <div class="head">
                                <span class="badge-icon"><svg><use href="#i-gov"/></svg></span>
                                <div>
                                    <h3>{{ $sec->name }}</h3>
                                    <span class="sub">
                                        @if($sec->county) شهرستان {{ $sec->county }}@endif
                                        @if($sec->province) — {{ $sec->province }}@endif
                                    </span>
                                </div>
                            </div>
                            <p class="desc">
                                {{ $sec->description
                                    ? \Illuminate\Support\Str::limit($sec->description, 120)
                                    : 'اطلاعات و اخبار این بخش را مشاهده کنید.' }}
                            </p>
                            <div class="foot">
                                <span class="pill"><svg width="13" height="13"><use href="#i-homes"/></svg> {{ \App\Support\Number::fa(number_format($sec->villages()->count())) }} روستا</span>
                                <span class="enter">ورود به سایت بخش <svg><use href="#i-arrow"/></svg></span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-note reveal">هنوز بخشی ثبت نشده است.</div>
            @endif
        </section>

        {{-- ══════════ مسئولین ══════════ --}}
        <section class="block" id="officials" aria-labelledby="offTitle">
            <header class="block-head reveal">
                <div>
                    <span class="kicker-line">مسئولین</span>
                    <h2 id="offTitle">مسئولین شهرستان</h2>
                    <p>فرماندار، معاونین و بخشداران</p>
                </div>
            </header>
            <div class="people">
                <a class="person reveal" href="/officials/governor"><span class="av"><svg><use href="#i-star"/></svg></span><span><b>فرماندار چگنی</b><small>معرفی و سوابق</small></span></a>
                <a class="person reveal" style="--d:60ms" href="/officials/deputies"><span class="av"><svg><use href="#i-users"/></svg></span><span><b>معاونین فرماندار</b><small>فهرست معاونین</small></span></a>
                <a class="person reveal" style="--d:120ms" href="/officials/bakhshdars"><span class="av"><svg><use href="#i-gov"/></svg></span><span><b>بخشداران</b><small>بخش‌های شهرستان</small></span></a>
            </div>
        </section>

    </div>
</main>

@include('partials.gov-footer')
@include('partials.back-to-top')
@include('partials.analytics')

<script>
    (function () {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: .1, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });
        var toTop = document.getElementById('backToTop') || document.querySelector('.to-top');
        if (toTop) {
            window.addEventListener('scroll', function () {
                toTop.classList.toggle('show', window.scrollY > 520);
            }, { passive: true });
        }
    })();
</script>
@include('partials.news-slider')
</body>
</html>
