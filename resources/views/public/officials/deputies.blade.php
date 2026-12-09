<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>معاونین فرماندار چگنی</title>
<meta name="description" content="معرفی معاونین فرماندار شهرستان چگنی، سمتها و پروفایل کامل آنها در پرتال چگنی.">
<meta name="robots" content="index, follow">
<meta property="og:site_name" content="پرتال چگنی">
<meta property="og:type" content="website">
<meta property="og:title" content="معاونین فرماندار چگنی">
<meta property="og:description" content="معرفی معاونین فرماندار شهرستان چگنی، سمتها و پروفایل کامل آنها در پرتال چگنی.">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary">
<link rel="canonical" href="{{ url()->current() }}">
<style>
* { box-sizing: border-box; }
body { margin: 0; font-family: 'Vazirmatn', Tahoma, Arial, sans-serif; background: #F0FFF7; color: #0E2A1F; }
.wrap { max-width: 1100px; margin: 40px auto; padding: 0 15px; }
.page-title { font-size: 26px; color: #008F61; margin: 0 0 25px; padding-bottom: 15px; border-bottom: 3px solid #FFD23F; }
.grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 20px; }
.card { background: white; border-radius: 14px; padding: 25px 20px; text-align: center; box-shadow: 0 4px 18px rgba(0,0,0,.06); transition: transform .25s, box-shadow .25s; text-decoration: none; color: inherit; border-top: 4px solid #00A872; }
.card:hover { transform: translateY(-5px); box-shadow: 0 14px 35px rgba(0,168,114,.15); }
.card .photo { width: 110px; height: 110px; border-radius: 50%; object-fit: cover; border: 4px solid #E9FFF7; margin: 0 auto 15px; display: block; }
.card .photo-ph { width: 110px; height: 110px; border-radius: 50%; background: linear-gradient(135deg, #E9FFF7, #DFFEF3); display: flex; align-items: center; justify-content: center; font-size: 50px; color: #8CA396; margin: 0 auto 15px; border: 4px solid #E9FFF7; }
.card .position { display: inline-block; padding: 4px 14px; background: #FFD23F; color: #007854; border-radius: 20px; font-size: 11.5px; font-weight: 800; margin-bottom: 10px; }
.card h4 { margin: 0 0 6px; color: #008F61; font-size: 17px; font-weight: 800; }
.card .btn { display: inline-block; margin-top: 12px; padding: 8px 20px; background: #00A872; color: white; border-radius: 6px; font-size: 13px; font-weight: 600; }
.empty-box { background: white; padding: 60px 20px; text-align: center; border-radius: 14px; color: #8CA396; }
@media (max-width: 700px) { .grid { grid-template-columns: 1fr; } }
</style>
<link rel="stylesheet" href="{{ asset('css/persian-fonts.css') }}?v=11">
    <link rel="stylesheet" href="{{ asset('css/ui-v3.css') }}?v=11">
</head>
<body class="v3-body">

@include('partials.gov-header', ['headerTitle' => 'معاونین فرماندار شهرستان چگنی'])
@include('partials.v3-crumbs', ['crumbs' => [
    ['label' => 'پرتال چگنی', 'url' => url('/')],
    ['label' => 'مسئولان شهرستان', 'url' => url('/officials/governor')],
    ['label' => 'معاونان فرماندار'],
]])

<div class="wrap">
    <h1 class="page-title">معاونین فرماندار چگنی</h1>

    @if($deputies->count() > 0)
        <div class="grid">
            @foreach($deputies as $d)
                <a href="{{ route('officials.deputy', $d->id) }}" class="card">
                    @if($d->photo)
                        <img src="{{ asset('storage/' . $d->photo) }}" alt="{{ $d->name }}" class="photo">
                    @else
                        <div class="photo-ph">👤</div>
                    @endif
                    <div class="position">{{ $d->position }}</div>
                    <h4>{{ $d->name }}</h4>
                    <span class="btn">مشاهده پروفایل ←</span>
                </a>
            @endforeach
        </div>
    @else
        <div class="empty-box">
            <div style="font-size:50px;margin-bottom:12px;">👥</div>
            <p>هنوز معاونی ثبت نشده است.</p>
        </div>
    @endif

    <div style="text-align:center;margin-top:30px;">
        <a href="/" style="display:inline-block;background:#00A872;color:white;padding:12px 30px;border-radius:8px;text-decoration:none;font-weight:600;">→ بازگشت به صفحه اصلی</a>
    </div>
</div>

@include('partials.gov-footer')
</body>
</html>
