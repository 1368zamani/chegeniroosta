<!DOCTYPE html>
<html lang="fa-IR" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بخش {{ $section->name }} چگنی | پایگاه اطلاع‌رسانی روستاهای بخش {{ $section->name }}</title>
    <meta name="description" content="{{ $section->description ? \Illuminate\Support\Str::limit(strip_tags($section->description), 155) : 'پایگاه اطلاع‌رسانی بخش ' . $section->name . ' شهرستان چگنی؛ اخبار بخش، معرفی روستاهای بخش ' . $section->name . '، دهیاری‌ها و خدمات روستایی در استان لرستان.' }}">
    <meta name="robots" content="index, follow">
    <meta name="theme-color" content="#00A872">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=12">
    @include('partials.pwa')
    {{-- Open Graph --}}
    <meta property="og:site_name" content="وزارت کشور - استانداری لرستان">
    <meta property="og:type" content="website">
    <meta property="og:title" content="بخش {{ $section->name }} چگنی | پایگاه اطلاع‌رسانی روستاهای بخش {{ $section->name }}">
    <meta property="og:description" content="{{ $section->description ? \Illuminate\Support\Str::limit(strip_tags($section->description), 160) : 'پایگاه اطلاع‌رسانی بخش ' . $section->name . ' شهرستان چگنی؛ اخبار بخش و معرفی روستاهای بخش ' . $section->name . '، دهیاری‌ها و خدمات روستایی.' }}">
    <meta property="og:image" content="{{ asset('images/logo-gov-lorestan.svg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="بخش {{ $section->name }} چگنی | پایگاه اطلاع‌رسانی روستاهای بخش {{ $section->name }}">
    <meta name="twitter:description" content="{{ $section->description ? \Illuminate\Support\Str::limit(strip_tags($section->description), 160) : 'پایگاه اطلاع‌رسانی بخش ' . $section->name . ' شهرستان چگنی؛ اخبار بخش و معرفی روستاهای بخش ' . $section->name . '، دهیاری‌ها و خدمات روستایی.' }}">
    <meta name="twitter:image" content="{{ asset('images/logo-gov-lorestan.svg') }}">
</head>
<body class="v3-body">

@include('partials.gov-header')

@php
    $__fa = function ($n) {
        return \App\Support\Number::fa(number_format((int) $n));
    };
    $__vCount = isset($villages) ? $villages->count() : 0;
    $__nCount = $newsTotal ?? (isset($news) ? $news->count() : 0);
@endphp

{{-- ══════════ نوار خبری ══════════ --}}
@if(isset($news) && $news->count() > 0)
    <div class="sh-ticker">
        <span class="sh-ticker-label"><svg><use href="#i-news"/></svg> تازه‌ترین‌ها</span>
        <div class="sh-ticker-track">
            <div class="sh-ticker-move">
                @foreach([0, 1] as $__dup)
                    @foreach($news->take(6) as $__t)
                        <a href="{{ route('section.news.show', [$__t->id, $__t->shortSlug()]) }}">{{ $__t->title }}</a>
                    @endforeach
                @endforeach
            </div>
        </div>
        <a class="sh-ticker-more" href="/news">همه <svg><use href="#i-arrow"/></svg></a>
    </div>
@endif

<main>
    <div class="v3-wrap">

        <div class="crumbs">
            <a href="{{ request()->getScheme() }}://{{ config('app.base_domain') }}">پرتال چگنی</a>
            <span>/</span>
            <a href="{{ request()->getScheme() }}://{{ config('app.base_domain') }}/#sections">بخش‌ها</a>
            <span>/</span>
            <b>{{ $section->name }}</b>
        </div>

        {{-- ══════════ هیرو ══════════ --}}
        <section class="hero">
            <div class="hero-copy reveal">
                <span class="eyebrow"><i></i> بخش {{ $section->name }} · شهرستان {{ $section->county ?: 'چگنی' }}</span>
                <h1>پایگاه اطلاع‌رسانی بخشداری <em>{{ $section->name }}</em></h1>
                <p class="lede">
                    {{ $__fa($__vCount) }} روستا، یک بخشداری و یک پایگاه واحد. اخبار، اطلاعیه‌ها و خدمات بخش {{ $section->name }} را از همین‌جا دنبال کنید.
                </p>
                @if($section->population_count > 0)
                    <div class="hero-tags" style="margin: 6px 0 14px;">
                        <span class="tag gold"><svg><use href="#i-users"/></svg> جمعیت بخش: {{ $__fa($section->population_count) }} نفر</span>
                    </div>
                @endif

                <form class="search" role="search" action="{{ route('search.index') }}" method="GET">
                    <svg><use href="#i-search"/></svg>
                    <input type="search" name="q" placeholder="جستجو در اخبار و روستاهای {{ $section->name }}…" aria-label="جستجو">
                    <button class="btn btn-primary" type="submit">جستجو</button>
                </form>

                <div class="hero-tags">
                    <span class="tag"><svg><use href="#i-homes"/></svg> {{ $__fa($__vCount) }} روستا</span>
                    <span class="tag"><svg><use href="#i-news"/></svg> {{ $__fa($__nCount) }} خبر</span>
                </div>
            </div>

            @php
                $__secPhoto = ($section->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($section->cover_image))
                    ? asset('storage/' . $section->cover_image)
                    : null;
            @endphp
            @include('partials.hero-art', [
                'order' => ['photo', 'symbol'],
                'photo' => $__secPhoto,
                'alt' => 'بخش ' . $section->name,
                'pin' => 'بخش ' . $section->name,
                'kicker' => 'پایگاه اطلاع‌رسانی بخشداری',
                'title' => $section->name,
                'subtitle' => 'شهرستان ' . ($section->county ?: 'چگنی') . ' · ' . ($section->province ?: 'لرستان'),
                'stats' => [
                    $__fa($__vCount) . ' روستا',
                    $__fa($__nCount) . ' خبر',
                ],
                'initial' => mb_substr($section->name, 0, 1),
            ])
        </section>

        @if($section->cover_image && !$__secPhoto && \Illuminate\Support\Facades\Storage::disk('public')->exists($section->cover_image))
            <div class="sh-cover reveal">
                <img src="{{ asset('storage/' . $section->cover_image) }}" alt="{{ $section->name }}" loading="lazy">
            </div>
        @endif

        {{-- ══════════ آخرین اخبار (کادر بزرگ چرخان) ══════════ --}}
        @if(isset($news) && $news->count() > 0)
            <section class="block" id="latest" aria-labelledby="latestTitle">
                <header class="block-head reveal">
                    <div>
                        <span class="kicker-line">تازه‌ترین‌ها</span>
                        <h2 id="latestTitle">آخرین اخبار</h2>
                        <p>سه خبر آخر بخش {{ $section->name }}</p>
                    </div>
                </header>

                <div class="feat-big reveal" data-autoplay="3000">
                    @foreach($news->take(3) as $fi => $fnews)
                        <a class="feat-slide {{ $fi === 0 ? 'active' : '' }}" data-feat-idx="{{ $fi }}" href="{{ route('section.news.show', [$fnews->id, $fnews->shortSlug()]) }}" aria-label="{{ $fnews->title }}" style="text-decoration:none;color:inherit;">
                            @if($fnews->image)
                                <img class="feat-bg" src="{{ asset('storage/' . $fnews->image) }}" alt="{{ $fnews->title }}">
                            @endif
                            <div class="feat-cap">
                                <span class="chip"><svg><use href="#i-news"/></svg> {{ $fnews->section->name ?? $section->name }}</span>
                                <h3>{{ $fnews->title }}</h3>
                                @if($fnews->excerpt)
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags($fnews->excerpt), 160) }}</p>
                                @endif
                                <div class="meta">
                                    @if($fnews->published_at)
                                        <span><svg><use href="#i-calendar"/></svg> {{ $fnews->published_at ? jalali($fnews->published_at) : jalali($fnews->created_at) }}</span>
                                    @endif
                                    @if(($fnews->stat_views ?? 0) > 0)
                                        <span><svg><use href="#i-eye"/></svg> {{ $__fa($fnews->stat_views) }} بازدید</span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @endforeach
                    <div class="feat-dots">
                        @foreach($news->take(3) as $fi => $fnews)
                            <button type="button" class="feat-dot {{ $fi === 0 ? 'active' : '' }}" data-feat-idx="{{ $fi }}" aria-label="خبر {{ $fi + 1 }}"></button>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- ══════════ اخبار ══════════ --}}
        <section class="block" id="news" aria-labelledby="newsTitle">
            <header class="block-head reveal">
                <div>
                    <span class="kicker-line">تازه‌ترین‌ها</span>
                    <h2 id="newsTitle">اخبار بخش {{ $section->name }}</h2>
                    <p>به ترتیب تاریخ انتشار — همهٔ روستاهای بخش</p>
                </div>
                <a class="link-more" href="/news">همهٔ اخبار <svg><use href="#i-arrow"/></svg></a>
            </header>

            @if(isset($news) && $news->count() > 0)
                <div class="cols">
                    <div class="news-col">
                        <div class="vnx-list reveal">
                            @foreach($news->slice(3)->take(10) as $i => $item)
                                @php
                                    $__tone = ['tone-a', 'tone-b', 'tone-c'][$i % 3];
                                    $__glyph = ['i-sprout', 'i-chart', 'i-pin', 'i-news'][$i % 4];
                                @endphp
                                <a class="vnx {{ $__tone }}" href="{{ route('section.news.show', [$item->id, $item->shortSlug()]) }}">
                                    <span class="vnx-thumb">
                                        @if($item->image)
                                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy">
                                        @else
                                            <span class="art"><span class="glyph"><svg><use href="#{{ $__glyph }}"/></svg></span></span>
                                        @endif
                                        @if($item->is_pinned)
                                            <span class="vnx-pin">مهم</span>
                                        @endif
                                    </span>
                                    <span class="vnx-body">
                                        <h3>{{ $item->title }}</h3>
                                        <span class="vnx-exc">{{ \Illuminate\Support\Str::limit($item->excerpt ?: strip_tags($item->content), 190) }}</span>
                                        <span class="vnx-meta">
                                            <span><svg><use href="#i-calendar"/></svg> {{ $item->published_at ? jalali($item->published_at) : jalali($item->created_at) }}</span>
                                            @if(($item->stat_views ?? 0) > 0)
                                                <span><svg><use href="#i-eye"/></svg> {{ $__fa($item->stat_views) }} بازدید</span>
                                            @endif
                                        </span>
                                    </span>
                                </a>
                            @endforeach
                        </div>

                        @if($__nCount > $news->count())
                            <a class="vnx-more" href="/news">مشاهدهٔ همهٔ {{ $__fa($__nCount) }} خبر <svg><use href="#i-arrow"/></svg></a>
                        @endif
                    </div>

                    <aside>
                        <div class="panel reveal">
                            <h3>بخش {{ $section->name }}</h3>
                            <div class="sh-prose">
                                @if($section->description)
                                    {!! nl2br(e($section->description)) !!}
                                @else
                                    <span class="sh-muted">توضیحات این بخش در حال تکمیل است.</span>
                                @endif
                            </div>
                        </div>

                        @if($section->bakhshdar_name)
                            <div class="panel reveal sh-bakhshdar" style="margin-top:16px">
                                @if($section->bakhshdar_photo)
                                    <img class="sh-avatar" src="{{ asset('storage/' . $section->bakhshdar_photo) }}" alt="{{ $section->bakhshdar_name }}" loading="lazy">
                                @else
                                    <span class="sh-avatar sh-avatar-ph">{{ mb_substr($section->bakhshdar_name, 0, 1) }}</span>
                                @endif
                                <span class="sh-role">بخشدار {{ $section->name }}</span>
                                <h3>{{ $section->bakhshdar_name }}</h3>
                                @if($section->bakhshdar_phone)
                                    <div class="kv"><span>تماس</span><b dir="ltr">{{ $section->bakhshdar_phone }}</b></div>
                                @endif
                                <a class="link-more" style="margin-top:10px" href="/bakhshdar">مشاهدهٔ پروفایل <svg><use href="#i-arrow"/></svg></a>
                            </div>
                        @endif

                        <div class="panel reveal" style="margin-top:16px">
                            <h3>تماس با بخشداری</h3>
                            @if($section->phone)
                                <div class="kv"><span>تلفن</span><b dir="ltr">{{ $section->phone }}</b></div>
                            @else
                                <div class="kv"><span>تلفن</span><b dir="ltr">۰۶۶-۳۳۱۳۳۲۲۵</b></div>
                            @endif
                            <div class="kv"><span>نشانی</span><b>{{ $section->address ?: 'بخشداری ' . $section->name }}</b></div>
                            @if($section->email)
                                <div class="kv"><span>رایانامه</span><b dir="ltr">{{ $section->email }}</b></div>
                            @endif
                            <div class="kv"><span>تعداد روستا</span><b>{{ $__fa($__vCount) }} روستا</b></div>
                            @if($section->population_count > 0)
                                <div class="kv"><span>جمعیت بخش</span><b>{{ $__fa($section->population_count) }} نفر</b></div>
                            @endif
                        </div>

                        @if($section->facilities || $section->historical_sites)
                            <div class="panel reveal" style="margin-top:16px">
                                <h3><span class="sh-ico"><svg><use href="#i-gov"/></svg></span> امکانات و خدمات</h3>
                                <div class="sh-prose">
                                    @if($section->facilities)
                                        {!! nl2br(e($section->facilities)) !!}
                                    @else
                                        <span class="sh-muted">در حال تکمیل…</span>
                                    @endif
                                </div>
                            </div>
                            <div class="panel reveal" style="margin-top:16px">
                                <h3><span class="sh-ico gold"><svg><use href="#i-star"/></svg></span> جاذبه‌های تاریخی و زیارتی</h3>
                                <div class="sh-prose">
                                    @if($section->historical_sites)
                                        {!! nl2br(e($section->historical_sites)) !!}
                                    @else
                                        <span class="sh-muted">در حال تکمیل…</span>
                                    @endif
                                </div>
                            </div>
                        @endif

                        @if(isset($news) && $news->where('is_pinned', true)->count() > 0)
                            <div class="panel reveal" style="margin-top:16px">
                                <h3>اطلاعیه‌های مهم</h3>
                                @foreach($news->where('is_pinned', true)->take(4) as $pin)
                                    <a class="notice hot" href="{{ route('section.news.show', [$pin->id, $pin->shortSlug()]) }}"><span class="dot"></span><div><b>{{ \Illuminate\Support\Str::limit($pin->title, 70) }}</b><small>{{ $pin->published_at ? jalali($pin->published_at) : jalali($pin->created_at) }}</small></div></a>
                                @endforeach
                            </div>
                        @endif

                    </aside>
                </div>
            @else
                <div class="empty-note reveal">هنوز خبری منتشر نشده است.</div>
            @endif
        </section>

        {{-- ══════════ روستاها ══════════ --}}
        <section class="block" id="villages" aria-labelledby="villTitle">
            <div class="sh-vhead reveal">
                <div>
                    <span class="sh-vkick">فهرست روستاها</span>
                    <h2 id="villTitle">روستاهای بخش {{ $section->name }}</h2>
                    <p>برای دیدن صفحهٔ هر روستا روی نام آن بزنید</p>
                </div>
                @if($__vCount > 0)
                    <span class="sh-vcount"><svg><use href="#i-homes"/></svg> {{ $__fa($__vCount) }} روستا</span>
                @endif
            </div>

            @if($__vCount > 0)
                <div class="sh-vgrid">
                    @foreach($villages as $i => $village)
                        <a class="sh-vcard reveal" href="{{ route('public.village.show', $village->slug) }}" style="--d:{{ ($i % 4) * 60 }}ms">
                            <span class="sh-vmono">روستا</span>
                            <span class="sh-vname">{{ $village->name }}</span>
                            <span class="sh-varrow"><svg><use href="#i-arrow"/></svg></span>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="empty-note reveal">هنوز روستایی ثبت نشده است.</div>
            @endif
        </section>

        {{-- ══════════ گالری ══════════ --}}
        @if(isset($gallery) && count($gallery) > 0)
            <section class="block" id="gallery" aria-labelledby="galTitle">
                <header class="block-head reveal">
                    <div>
                        <span class="kicker-line">تصاویر</span>
                        <h2 id="galTitle">گالری تصاویر {{ $section->name }}</h2>
                        <p>رویدادها، طرح‌های عمرانی و روستاهای بخش</p>
                    </div>
                </header>
                <div class="gallery">
                    @foreach($gallery as $i => $img)
                        @php $__tone = ['a', 'b', 'c', 'd'][$i % 4]; @endphp
                        <a class="gph {{ $__tone }} reveal" href="{{ asset('storage/' . $img->image_path) }}" target="_blank" rel="noopener"
                           style="--d:{{ ($i % 4) * 60 }}ms;background-image:url('{{ asset('storage/' . $img->image_path) }}');background-size:cover;background-position:center"
                           aria-label="{{ $img->caption ?: 'تصویر ' . ($i + 1) }}"></a>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- ══════════ معرفی بخش (انتقال‌یافته به کنار اخبار) ══════════ --}}

        {{-- ══════════ کارکنان ══════════ --}}
        @if($section->staffs && $section->staffs->count() > 0)
            <section class="block" id="staff" aria-labelledby="staffTitle">
                <header class="block-head reveal">
                    <div>
                        <span class="kicker-line">همکاران</span>
                        <h2 id="staffTitle">کارکنان بخشداری {{ $section->name }}</h2>
                        <p>مسئولان و کارشناسان بخشداری</p>
                    </div>
                </header>

                <div class="sh-staff">
                    @foreach($section->staffs as $i => $staff)
                        <div class="sh-staff-card reveal" style="--d:{{ ($i % 3) * 60 }}ms">
                            @if($staff->photo)
                                <img class="sh-staff-photo" src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->name }}" loading="lazy">
                            @else
                                <span class="sh-staff-photo sh-staff-ph">{{ mb_substr($staff->name, 0, 1) }}</span>
                            @endif
                            <b>{{ $staff->name }}</b>
                            <small>{{ $staff->position }}</small>
                            @if($staff->phone)
                                <a class="sh-staff-tel" href="tel:{{ $staff->phone }}"><svg><use href="#i-phone"/></svg> <span dir="ltr">{{ $staff->phone }}</span></a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        @if($section->show_tariffs ?? true)
        {{-- ══════════ ورود کارشناسان ══════════ --}}
        <section class="block reveal">
            <div class="sh-expert">
                <div class="sh-expert-txt">
                    <b><svg><use href="#i-user"/></svg> کارشناسان فنی و مالی دهیاری‌ها</b>
                    <p>برای ثبت، ویرایش و مدیریت تعرفهٔ عوارض روستاهای این بخش وارد شوید.</p>
                </div>
                <a class="sh-expert-btn" href="{{ route('expert.login') }}">ورود کارشناسان <svg><use href="#i-arrow"/></svg></a>
            </div>
        </section>
        @endif

    </div>
</main>

@include('partials.gov-footer')
@include('partials.back-to-top')
@include('partials.analytics')

<style>
    /* ═══ استایل‌های اختصاصی صفحهٔ بخش — پیشوند sh ═══ */
    .sh-ticker {
        display: flex; align-items: stretch; gap: 0;
        min-height: 40px;
        background: #FFFDF6;
        border-block: 1px solid #FFF2D2;
        font-family: 'Mikhak', Tahoma, sans-serif;
        margin-top: 6px;
    }
    .sh-ticker-label {
        display: inline-flex; align-items: center; gap: 7px; flex: none;
        background: #00A872; color: #F0FFF7;
        padding: 0 16px; font-size: 12.5px; font-weight: 700;
        clip-path: polygon(0 0, 100% 0, calc(100% - 12px) 100%, 0 100%);
        padding-inline-end: 26px;
    }
    .sh-ticker-label svg { width: 14px; height: 14px; }
    .sh-ticker-track { flex: 1; overflow: hidden; display: flex; align-items: center; }
    .sh-ticker-move { display: inline-flex; align-items: center; gap: 36px; white-space: nowrap; animation-name: sh-scroll; animation-duration: 55s; animation-timing-function: linear; animation-iteration-count: infinite; animation-play-state: running; animation-direction: reverse; }
    .sh-ticker-move a {
        font-size: 12.5px; color: #0E2A1F; text-decoration: none;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .sh-ticker-move a::before { content: ""; width: 6px; height: 6px; border-radius: 50%; background: #FFD23F; flex: none; }
    .sh-ticker-move a:hover { color: #00A872; }
    @keyframes sh-scroll { from { transform: translateX(0); } to { transform: translateX(-50%); } }
    .sh-ticker-more {
        display: inline-flex; align-items: center; gap: 5px; flex: none;
        padding: 0 16px; font-family: 'Tanha', Tahoma, sans-serif; font-size: 11.5px; font-weight: 700;
        color: #00A872; text-decoration: none; border-inline-start: 1px solid #FFF2D2;
    }
    .sh-ticker-more svg { width: 12px; height: 12px; }

    .sh-cover { margin-top: 22px; border-radius: 26px; overflow: hidden; box-shadow: 0 24px 50px -34px rgba(14,42,31,.5); }
    .sh-cover img { display: block; width: 100%; max-height: 400px; object-fit: cover; }

    .sh-bakhshdar { text-align: center; }
    .sh-bakhshdar .sh-avatar {
        width: 96px; height: 96px; border-radius: 50%; object-fit: cover;
        display: grid; place-items: center; margin: 0 auto 12px;
        background: #E9FFF7; color: #00A872;
        font-family: 'Lalezar', Tahoma, sans-serif; font-size: 40px;
        box-shadow: inset 0 0 0 3px #fff, 0 10px 24px -16px rgba(0,168,114,.7);
    }
    .sh-bakhshdar .sh-role { font-family: 'Tanha', Tahoma, sans-serif; font-size: 11.5px; color: #5A7166; }
    .sh-bakhshdar h3 { margin: 4px 0 10px; font-size: 19px; }
    .sh-bakhshdar .kv { justify-content: center; border: 0; }

    .panel a.notice { text-decoration: none; color: inherit; }
    .panel a.notice:hover b { color: #00A872; }

    .sh-prose { font-size: 13.5px; line-height: 2.1; color: #3A5449; text-align: justify; }
    .sh-muted { color: #5A7166; font-style: italic; }
    .sh-two { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
    .sh-ico {
        display: inline-grid; place-items: center; width: 30px; height: 30px; border-radius: 10px;
        background: #E9FFF7; color: #00A872; vertical-align: -8px; margin-inline-end: 8px;
    }
    .sh-ico.gold { background: #FFFDF6; color: #C79A14; }
    .sh-ico svg { width: 16px; height: 16px; }

    .sh-stat {
        margin-top: 18px; display: flex; align-items: center; justify-content: center; gap: 12px;
        background: linear-gradient(150deg, #FFFDF6, #E4FFF8);
        border-radius: 24px; padding: 22px; box-shadow: inset 0 0 0 1px #FFF2D2;
        flex-wrap: wrap;
    }
    .sh-stat-label { display: inline-flex; align-items: center; gap: 7px; font-size: 13px; color: #876707; font-weight: 700; }
    .sh-stat-label svg { width: 16px; height: 16px; }
    .sh-stat-num { font-family: 'Lalezar', Tahoma, sans-serif; font-size: 46px; line-height: 1; color: #0E2A1F; }
    .sh-stat-unit { font-family: 'Tanha', Tahoma, sans-serif; font-size: 13px; color: #5A7166; }

    .sh-staff { display: grid; grid-template-columns: repeat(auto-fill, minmax(190px, 1fr)); gap: 16px; }
    .sh-staff-card {
        background: #FFFFFF; border-radius: 22px; padding: 20px 16px; text-align: center;
        box-shadow: 0 12px 30px -26px rgba(14,42,31,.5);
    }
    .sh-staff-photo {
        width: 88px; height: 88px; border-radius: 50%; object-fit: cover; display: grid; place-items: center;
        margin: 0 auto 12px; background: #E9FFF7; color: #00A872;
        font-family: 'Lalezar', Tahoma, sans-serif; font-size: 36px;
    }
    .sh-staff-card b { display: block; font-size: 14px; color: #0E2A1F; margin-bottom: 4px; }
    .sh-staff-card small { display: block; font-family: 'Tanha', Tahoma, sans-serif; font-size: 11.5px; color: #5A7166; }
    .sh-staff-tel {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        margin-top: 12px; width: 100%; padding: 8px 12px; border-radius: 999px;
        background: #E9FFF7; color: #00A872; text-decoration: none;
        font-family: 'Tanha', Tahoma, sans-serif; font-size: 12px; font-weight: 700;
    }
    .sh-staff-tel svg { width: 13px; height: 13px; }
    .sh-staff-tel:hover { background: #C9FFE7; }

    .sh-expert {
        display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;
        background: linear-gradient(150deg, #E9FFF7, #C9FFE7);
        border-radius: 26px; padding: 24px 26px;
        box-shadow: inset 0 0 0 1px rgba(0,168,114,.16);
    }
    .sh-expert b { display: inline-flex; align-items: center; gap: 8px; font-size: 15px; color: #0E2A1F; }
    .sh-expert b svg { width: 17px; height: 17px; color: #00A872; }
    .sh-expert p { margin: 6px 0 0; font-size: 13px; line-height: 2; color: #55705F; }
    .sh-expert-btn {
        display: inline-flex; align-items: center; gap: 8px; flex: none;
        background: linear-gradient(150deg, #00D18F, #00A872); color: #F0FFF7;
        text-decoration: none; padding: 12px 22px; border-radius: 999px;
        font-size: 13px; font-weight: 700; white-space: nowrap;
        box-shadow: 0 14px 26px -18px rgba(0,168,114,.9);
    }
    .sh-expert-btn svg { width: 14px; height: 14px; }
    .sh-expert-btn:hover { filter: brightness(1.05); }

    @media (max-width: 900px) { .sh-two { grid-template-columns: 1fr; } }
    @media (prefers-reduced-motion: reduce) {
        .sh-ticker-move { animation: sh-scroll 55s linear infinite reverse !important; }
    }
    @media (max-width: 720px) {
        .sh-ticker-label { font-size: 11.5px; padding-inline-end: 22px; }
        .sh-ticker-more { display: none; }
        .sh-expert { padding: 20px; }
        .sh-expert-btn { width: 100%; justify-content: center; }
    }

    /* ═══ فهرست مستطیلی اخبار (VNX) ═══ */
    .vnx-list { display: grid; gap: 14px; }
    .vnx {
        display: grid; grid-template-columns: 190px 1fr;
        background: var(--paper); border: 1px solid var(--line);
        border-radius: 20px; overflow: hidden; text-decoration: none; color: inherit;
        box-shadow: var(--shadow-sm);
        transition: transform .25s cubic-bezier(.2, .7, .2, 1), box-shadow .25s, border-color .25s;
    }
    .vnx:hover { transform: translateY(-3px); box-shadow: var(--shadow); border-color: var(--teal-300); }
    .vnx-thumb { position: relative; min-height: 136px; overflow: hidden; background: var(--teal-50); }
    .vnx-thumb img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }
    .vnx-thumb .art { position: absolute; inset: 0; }
    .vnx-thumb .glyph { position: absolute; inset: 0; display: grid; place-items: center; color: rgba(255, 255, 255, .38); }
    .vnx-thumb .glyph svg { width: 46px; height: 46px; }
    .vnx-pin {
        position: absolute; top: 10px; inset-inline-start: 10px; z-index: 2;
        background: var(--saffron-500); color: #0E2A1F;
        font-family: 'Tanha', Tahoma, sans-serif; font-size: 10.5px; font-weight: 700;
        padding: 3px 10px; border-radius: 999px;
    }
    .vnx-body { display: flex; flex-direction: column; gap: 7px; padding: 14px 18px; min-width: 0; }
    .vnx-body h3 {
        margin: 0; font-size: 15.5px; line-height: 1.75; color: var(--ink);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .vnx:hover h3 { color: var(--teal-700); }
    .vnx-exc {
        font-size: 12.5px; line-height: 1.95; color: var(--ink-2);
        display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    }
    .vnx-meta {
        margin-top: auto; padding-top: 4px; display: flex; align-items: center; gap: 14px; flex-wrap: wrap;
        font-family: 'Tanha', Tahoma, sans-serif; font-size: 11.5px; color: var(--muted);
    }
    .vnx-meta span { display: inline-flex; align-items: center; gap: 5px; }
    .vnx-meta svg { width: 13px; height: 13px; }
    .vnx-more {
        display: inline-flex; align-items: center; gap: 7px; margin-top: 14px;
        color: var(--teal-700); font-size: 13px; font-weight: 700; text-decoration: none;
    }
    .vnx-more svg { width: 14px; height: 14px; }
    .vnx-more:hover { color: var(--clay); }

    /* ═══ فهرست روستاها (VHEAD/VGRID) ═══ */
    .sh-vhead { display: flex; align-items: flex-end; justify-content: space-between; gap: 18px; flex-wrap: wrap; margin-bottom: 20px; }
    .sh-vkick {
        display: inline-flex; align-items: center; gap: 9px;
        font-family: 'Tanha', Tahoma, sans-serif; font-size: 11.5px; font-weight: 700;
        letter-spacing: .5px; color: #AB7F0C;
    }
    .sh-vkick::before { content: ""; width: 26px; height: 2px; border-radius: 2px; background: linear-gradient(90deg, #FFD23F, #00A872); }
    .sh-vhead h2 { margin: 5px 0 5px; font-size: 27px; color: var(--ink); letter-spacing: -.2px; }
    .sh-vhead p { margin: 0; color: var(--muted); font-size: 12.5px; }
    .sh-vcount {
        display: inline-flex; align-items: center; gap: 7px;
        background: var(--card); border: 1px solid var(--line); border-radius: 999px;
        padding: 8px 16px; font-family: 'Tanha', Tahoma, sans-serif; font-size: 12px; font-weight: 700;
        color: var(--night); box-shadow: 0 10px 22px -20px rgba(14,42,31, .5);
    }
    .sh-vcount svg { width: 14px; height: 14px; color: var(--teal-700); }

    .sh-vgrid { display: grid; grid-template-columns: repeat(auto-fill, minmax(206px, 1fr)); gap: 14px; }
    .sh-vcard {
        position: relative; display: flex; align-items: center; gap: 14px;
        height: 94px; padding: 0 18px; overflow: hidden;
        background: linear-gradient(160deg, #FFFFFF, #F6FFFC);
        border: 1px solid #E4F9F1; border-radius: 18px;
        text-decoration: none; color: inherit;
        transition: transform .28s, box-shadow .28s, border-color .28s;
    }
    .sh-vcard::after {
        content: ""; position: absolute; inset-inline-start: 0; bottom: 0;
        width: 0; height: 3px; border-radius: 3px;
        background: linear-gradient(90deg, var(--teal-500), var(--saffron-500));
        transition: width .32s ease;
    }
    .sh-vcard:hover { transform: translateY(-3px); border-color: #D2F0E5; box-shadow: 0 20px 36px -30px rgba(14,42,31, .6); }
    .sh-vcard:hover::after { width: 100%; }
    .sh-vmono {
        flex: none; display: grid; place-items: center;
        min-width: 58px; height: 40px; padding: 0 10px; border-radius: 12px;
        background: linear-gradient(150deg, #F4FFFB, #E7FFF9);
        color: var(--teal-700); box-shadow: inset 0 0 0 1px #FFF2D2;
        font-family: 'Tanha', Tahoma, sans-serif; font-size: 10.5px; font-weight: 700; letter-spacing: .3px;
        transition: background .25s, color .25s, box-shadow .25s;
    }
    .sh-vcard:hover .sh-vmono { background: linear-gradient(150deg, var(--teal-500), var(--teal-700)); color: var(--cream); box-shadow: none; }
    .sh-vname { font-size: 15.5px; font-weight: 700; color: var(--ink); line-height: 1.45; }
    .sh-varrow { margin-inline-start: auto; color: var(--teal-700); opacity: 0; transform: translateX(5px); transition: opacity .25s, transform .25s; }
    .sh-varrow svg { width: 15px; height: 15px; }
    .sh-vcard:hover .sh-varrow { opacity: 1; transform: none; }

    @media (max-width: 720px) {
        .sh-vhead h2 { font-size: 22px; }
        .sh-vgrid { grid-template-columns: 1fr 1fr; gap: 10px; }
        .sh-vcard { height: 82px; padding: 0 13px; gap: 10px; border-radius: 14px; }
        .sh-vmono { min-width: 48px; height: 34px; font-size: 9.5px; padding: 0 7px; border-radius: 10px; }
        .sh-vname { font-size: 13.5px; }
        .sh-varrow { display: none; }
    }

    @media (max-width: 720px) {
        .vnx { grid-template-columns: 112px 1fr; border-radius: 16px; }
        .vnx-thumb { min-height: 116px; }
        .vnx-body { padding: 11px 13px; gap: 5px; }
        .vnx-body h3 { font-size: 13.5px; -webkit-line-clamp: 3; }
        .vnx-exc { display: none; }
    }
</style>

<script>
    (function () {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
            });
        }, { threshold: .1, rootMargin: '0px 0px -40px 0px' });
        document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });

        var counter = document.querySelector('.counter-value');
        if (counter) {
            var target = +counter.getAttribute('data-target');
            if (target > 0) {
                var started = false;
                var obs = new IntersectionObserver(function (entries) {
                    if (!entries[0].isIntersecting || started) return;
                    started = true;
                    obs.disconnect();
                    var duration = 1600, start = null;
                    function step(ts) {
                        if (!start) start = ts;
                        var p = Math.min((ts - start) / duration, 1);
                        var val = Math.floor(target * p);
                        counter.textContent = val.toLocaleString('fa-IR');
                        if (p < 1) requestAnimationFrame(step);
                        else counter.textContent = target.toLocaleString('fa-IR');
                    }
                    requestAnimationFrame(step);
                }, { threshold: .5 });
                obs.observe(counter);
            }
        }
    })();
</script>
@include('partials.news-slider')
</body>
</html>
