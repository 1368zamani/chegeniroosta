<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
<meta charset="UTF-8">
<title>درخواست {{ $request->tracking_code }}</title>
<style>
* { box-sizing: border-box; }
body { margin:0; font-family: Tahoma, Arial, sans-serif; background:#fff7e9; color:#2b2119; }
.header { background: linear-gradient(135deg, #c94a2b, #c94a2b); color: white; padding: 20px 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; }
.header h1 { margin: 0; font-size: 20px; }
.header .nav a { color: white; text-decoration: none; padding: 8px 16px; background: rgba(255,255,255,0.15); border-radius: 8px; font-size: 13px; margin-left: 8px; }
.header .nav a:hover { background: rgba(255,255,255,0.25); }
.container { max-width: 900px; margin: auto; padding: 30px 20px; }
.card { background: white; border-radius: 12px; padding: 25px; margin-bottom: 18px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
.card h3 { color: #c94a2b; margin: 0 0 18px; padding-bottom: 12px; border-bottom: 2px solid #fdeee7; font-size: 17px; }
.info-row { display: grid; grid-template-columns: 140px 1fr; gap: 8px 16px; padding: 8px 0; border-bottom: 1px solid #f5efe4; }
.info-row:last-child { border-bottom: none; }
.info-row strong { color: #5a4a3c; font-size: 13px; }
.desc { background: #fffdf9; padding: 14px; border-radius: 8px; line-height: 2; font-size: 14px; white-space: pre-line; margin-top: 10px; }
.badge { padding: 5px 12px; border-radius: 12px; font-size: 12px; font-weight: 600; display: inline-block; }
.btn-cancel { padding: 12px 20px; background: #f5efe4; color: #c94a2b; text-decoration: none; border-radius: 8px; display: inline-block; }
@media (max-width: 600px) { .info-row { grid-template-columns: 1fr; gap: 2px; } }
</style>
<link rel="stylesheet" href="{{ asset('css/persian-fonts.css') }}">
<link rel="stylesheet" href="/css/admin-master.css?v=2">
<link rel="stylesheet" href="{{ asset('css/admin-final-fix.css') }}?v=10">
<link rel="stylesheet" href="/css/admin-header-fix.css?v=1"><link rel="stylesheet" href="{{ asset('css/admin-utils.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/admin-v3.css') }}?v=1">
</head>
<body>

<div class="header">
    <h1>🏘️ درخواست روستا — بخشداری {{ $section->name }}</h1>
    <div class="nav">
        <a href="{{ route('admin.sections.all-requests', $section->id) }}">← بازگشت به لیست</a>
    </div>
</div>

<div class="container">

    @php
        $badges = [
            'submitted'  => ['bg'=>'#e6d8c3','color'=>'#5a4a3c','label'=>'ثبت شده'],
            'reviewing'  => ['bg'=>'#fdeec9','color'=>'#a8730f','label'=>'در حال بررسی'],
            'assigned'   => ['bg'=>'#fdeec9','color'=>'#a8730f','label'=>'ارجاع شده'],
            'processing' => ['bg'=>'#fdeec9','color'=>'#a8730f','label'=>'در حال پیگیری'],
            'resolved'   => ['bg'=>'#fdeee7','color'=>'#8e2f18','label'=>'پاسخ داده شده'],
            'rejected'   => ['bg'=>'#fdeceb','color'=>'#991b1b','label'=>'رد شده'],
        ];
        $b = $badges[$request->status] ?? ['bg'=>'#e6d8c3','color'=>'#5a4a3c','label'=>$request->status];
    @endphp

    <div class="card">
        <h3>📋 اطلاعات درخواست</h3>

        <div class="info-row">
            <strong>کد پیگیری:</strong>
            <span style="font-family:monospace;direction:ltr;color:#c94a2b;font-weight:700;font-size:15px;">{{ $request->tracking_code }}</span>
        </div>
        <div class="info-row">
            <strong>روستا:</strong>
            <span>{{ optional($request->village)->name ?? '—' }}</span>
        </div>
        <div class="info-row">
            <strong>نام درخواست‌کننده:</strong>
            <span>{{ $request->full_name }}</span>
        </div>
        <div class="info-row">
            <strong>شماره تماس:</strong>
            <span style="direction:ltr;"><a href="tel:{{ $request->phone }}" style="color:#c94a2b;">{{ $request->phone }}</a></span>
        </div>
        <div class="info-row">
            <strong>موضوع:</strong>
            <span>{{ $request->subject }}</span>
        </div>
        <div class="info-row">
            <strong>وضعیت:</strong>
            <span><span class="badge" style="background:{{ $b['bg'] }};color:{{ $b['color'] }};">{{ $b['label'] }}</span></span>
        </div>
        <div class="info-row">
            <strong>تاریخ ثبت:</strong>
            <span>{{ jalali($request->created_at, 'Y/m/d H:i') }}</span>
        </div>
        <div class="info-row">
            <strong>IP:</strong>
            <span style="font-family:monospace;font-size:12px;color:#8a7a6a;">{{ $request->ip_address ?? '—' }}</span>
        </div>

        <div style="margin-top:16px;">
            <strong style="color:#5a4a3c;font-size:13px;">متن درخواست:</strong>
            <div class="desc">{{ $request->description }}</div>
        </div>

        @if($request->attachment)
            <div style="margin-top:16px;">
                <strong style="color:#5a4a3c;font-size:13px;">فایل پیوست:</strong><br><br>
                <a href="{{ asset('storage/' . $request->attachment) }}" target="_blank" style="display:inline-block;padding:8px 16px;background:#fff7dc;color:#c94a2b;text-decoration:none;border-radius:8px;border:1px solid #f0a58c;">📎 دانلود فایل</a>
            </div>
        @endif
    </div>

    @if($request->admin_response)
        <div class="card">
            <h3>✍️ پاسخ ثبت‌شده</h3>
            <div class="desc">{{ $request->admin_response }}</div>
        </div>
    @endif

    <div class="card" style="background:#fffdf9;">
        <p style="margin:0;font-size:13px;color:#5a4a3c;line-height:2;">
            ℹ️ پاسخ به درخواست‌های روستایی توسط دهیاری همان روستا ثبت می‌شود.
            برای پیگیری یا ارجاع، با دهیار روستای
            <strong>{{ optional($request->village)->name ?? '—' }}</strong>
            تماس بگیرید.
        </p>
        <div style="margin-top:16px;">
            <a href="{{ route('admin.sections.all-requests', $section->id) }}" class="btn-cancel">← بازگشت به لیست</a>
        </div>
    </div>

    <div class="card" style="border:1px solid #f3c7c7;">
        <h3 style="color:#b3261e;">🗑 حذف درخواست</h3>
        <p style="font-size:13px;color:#7a5a5a;margin-bottom:14px;">این کار درخواست را برای همیشه حذف می‌کند و قابل بازگشت نیست.</p>
        <form method="POST" action="{{ route('admin.sections.all-requests.destroy', [$section->id, $request->id]) }}" onsubmit="return confirm('درخواست «{{ $request->tracking_code }}» حذف شود؟ این عمل قابل بازگشت نیست.');">
            @csrf
            @method('DELETE')
            <button type="submit" style="padding:12px 24px;background:#b3261e;color:white;border:none;border-radius:8px;cursor:pointer;font-family:inherit;font-weight:600;">🗑 حذف این درخواست</button>
        </form>
    </div>

</div>

</body>
</html>
