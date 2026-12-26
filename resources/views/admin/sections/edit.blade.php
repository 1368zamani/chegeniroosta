<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>ویرایش {{ $section->name }}</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Tahoma, Arial, sans-serif; background: #fff7e9; color: #2b2119; }
        .header { background: #c94a2b; color: white; padding: 20px; }
        .header h1 { margin: 0; font-size: 20px; }
        .container { max-width: 900px; margin: 30px auto; padding: 0 20px; }
        .success { background: #fbdcd0; color: #c94a2b; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; }
        .error { background: #f6d5d2; color: #b3261e; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px; }
        .card { background: white; border-radius: 12px; padding: 28px; margin-bottom: 20px; box-shadow: 0 6px 20px rgba(0,0,0,0.06); }
        .card h2 { margin: 0 0 20px; font-size: 17px; color: #c94a2b; border-bottom: 2px solid #fdeee7; padding-bottom: 12px; }
        .field { margin-bottom: 18px; }
        .field label { display: block; margin-bottom: 8px; font-size: 13px; color: #5a4a3c; font-weight: 600; }
        .field input[type="text"],
        .field input[type="email"],
        .field textarea { width: 100%; padding: 12px 14px; border: 1px solid #e6d8c3; border-radius: 8px; font-family: inherit; font-size: 14px; outline: none; }
        .field input:focus, .field textarea:focus { border-color: #c94a2b; }
        .field textarea { resize: vertical; min-height: 90px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
        .checkbox { display: flex; align-items: center; gap: 10px; }
        .checkbox input { width: 20px; height: 20px; }
        .actions { display: flex; gap: 12px; margin-top: 24px; }
        .btn { padding: 12px 24px; border: none; border-radius: 8px; font-family: inherit; font-size: 14px; cursor: pointer; text-decoration: none; display: inline-block; }
        .btn-primary { background: #c94a2b; color: white; }
        .btn-primary:hover { background: #8e2f18; }
        .btn-secondary { background: #e6d8c3; color: #2b2119; }
        .btn-secondary:hover { background: #e6d8c3; }
        .btn-danger { background: #b3261e; color: white; }
        .btn-danger:hover { background: #b3261e; }
        .photo-preview { display: flex; align-items: center; gap: 20px; }
        .photo-preview img { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 4px solid #fdeee7; }
        .photo-preview .empty { width: 130px; height: 130px; border-radius: 50%; background: #e6d8c3; display: flex; align-items: center; justify-content: center; font-size: 44px; color: #8a7a6a; }
        .photo-actions { display: flex; flex-direction: column; gap: 10px; }
        .file-input { font-size: 13px; }
        .hint { font-size: 12px; color: #8a7a6a; margin-top: 6px; }
        .nav-links { margin-bottom: 20px; }
        .nav-links a { display: inline-block; padding: 10px 18px; background: white; color: #c94a2b; text-decoration: none; border-radius: 8px; margin-right: 10px; font-size: 14px; box-shadow: 0 3px 10px rgba(0,0,0,0.05); }
        .nav-links a:hover { background: #c94a2b; color: white; }
        @media (max-width: 700px) {
            .row { grid-template-columns: 1fr; }
            .photo-preview { flex-direction: column; align-items: flex-start; }
        }
    </style>
<link rel="stylesheet" href="{{ asset('css/persian-fonts.css') }}">
<link rel="stylesheet" href="/css/admin-master.css?v=2">
<link rel="stylesheet" href="{{ asset('css/admin-final-fix.css') }}?v=10">
<link rel="stylesheet" href="/css/admin-header-fix.css?v=1"><link rel="stylesheet" href="{{ asset('css/admin-utils.css') }}?v=1">
<link rel="stylesheet" href="{{ asset('css/admin-v3.css') }}?v=1">
</head>
<body>

<div class="header">
    <h1>ویرایش بخش: {{ $section->name }}</h1>
</div>

<div class="container">

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $err)
                <div>{{ $err }}</div>
            @endforeach
        </div>
    @endif

    <div class="nav-links">
        <a href="{{ route('admin.sections.index') }}">← لیست بخش‌ها</a>
        <a href="/">مشاهده سایت</a>
    </div>

    {{-- فرم اطلاعات بخش --}}
    <form method="POST" action="{{ route('admin.sections.update', $section->id) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <h2>📌 اطلاعات بخش</h2>

            <div class="row">
                <div class="field">
                    <label>نام بخش</label>
                    <input type="text" name="name" value="{{ old('name', $section->name) }}" required>
                </div>
                <div class="field">
                    <label>Subdomain</label>
                    <input type="text" name="subdomain" value="{{ old('subdomain', $section->subdomain) }}">
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label>شهرستان</label>
                    <input type="text" name="county" value="{{ old('county', $section->county) }}">
                </div>
                <div class="field">
                    <label>استان</label>
                    <input type="text" name="province" value="{{ old('province', $section->province) }}">
                </div>
            </div>

            <div class="field">
                <label>توضیحات</label>
                <textarea name="description">{{ old('description', $section->description) }}</textarea>
            </div>

            <div class="row">
                <div class="field">
                    <label>تعداد جمعیت (فقط عدد)</label>
                    <input type="number" name="population_count" value="{{ old('population_count', $section->population_count) }}" dir="ltr">
                </div>
                <div class="field">
                    <label>امکانات بخش (هر مورد در یک خط)</label>
                    <textarea name="facilities" rows="4">{{ old('facilities', $section->facilities) }}</textarea>
                </div>
            </div>
            <div class="field">
                <label>مکان‌های تاریخی و زیارتی (هر مورد در یک خط)</label>
                <textarea name="historical_sites" rows="4">{{ old('historical_sites', $section->historical_sites) }}</textarea>
            </div>


            <div class="row">
                <div class="field">
                    <label>آدرس</label>
                    <input type="text" name="address" value="{{ old('address', $section->address) }}">
                </div>
                <div class="field">
                    <label>تلفن بخشداری</label>
                    <input type="text" name="phone" value="{{ old('phone', $section->phone) }}">
                </div>
            </div>

            <div class="field">
                <label>ایمیل بخشداری</label>
                <input type="email" name="email" value="{{ old('email', $section->email) }}">
            </div>

            <div class="field checkbox">
                <input type="checkbox" name="is_active" value="1" id="is_active" {{ old('is_active', $section->is_active) ? 'checked' : '' }}>
                <label for="is_active" style="margin:0; cursor:pointer;">بخش فعال است</label>
            </div>

            <div class="field checkbox">
                <input type="hidden" name="show_tariffs" value="0">
                <input type="checkbox" name="show_tariffs" value="1" id="show_tariffs" {{ old('show_tariffs', $section->show_tariffs ?? true) ? 'checked' : '' }}>
                <label for="show_tariffs" style="margin:0; cursor:pointer;">????? ??? ?????? ???????? ?? ???? ??? ???</label>
            </div>
            <div class="hint" style="margin-top:-8px; margin-bottom:10px;">?? ???? ??????? ????? ???? ? ???? ????? ???? ??? ??? ????? ???? ???????.</div>
        </div>

        <div class="card">
            <h2>👤 اطلاعات بخشدار</h2>

            <div class="field">
                <label>نام و نام خانوادگی بخشدار</label>
                <input type="text" name="bakhshdar_name" value="{{ old('bakhshdar_name', $section->bakhshdar_name) }}">
            </div>

            <div class="field">
                <label>بیوگرافی</label>
                <textarea name="bakhshdar_bio" placeholder="توضیح کوتاه درباره بخشدار...">{{ old('bakhshdar_bio', $section->bakhshdar_bio) }}</textarea>
            </div>

                <div class="field">
                    <label>تحصیلات</label>
                    <textarea name="bakhshdar_education" rows="3" placeholder="مثال: کارشناسی ارشد مدیریت دولتی از دانشگاه تهران">{{ old('bakhshdar_education', $section->bakhshdar_education) }}</textarea>
                </div>

                <div class="field">
                    <label>سوابق شغلی</label>
                    <textarea name="bakhshdar_experience" rows="4" placeholder="مثال: بخشدار ... — ۱۳۹۸ تا ۱۴۰۲">{{ old('bakhshdar_experience', $section->bakhshdar_experience) }}</textarea>
                </div>

            <div class="row">
                <div class="field">
                    <label>تلفن دفتر بخشدار</label>
                    <input type="text" name="bakhshdar_phone" value="{{ old('bakhshdar_phone', $section->bakhshdar_phone) }}">
                </div>
                <div class="field">
                    <label>ایمیل بخشدار</label>
                    <input type="email" name="bakhshdar_email" value="{{ old('bakhshdar_email', $section->bakhshdar_email) }}">
                </div>
            </div>

            <div class="field">
                <label>لینک اینستاگرام بخشدار</label>
                <input type="text" name="bakhshdar_instagram" value="{{ old('bakhshdar_instagram', $section->bakhshdar_instagram) }}" dir="ltr" placeholder="مثال: bakhshdari_visian یا https://instagram.com/...">
                <div class="hint">بدون @ — فقط نام کاربری یا آدرس کامل اینستاگرام</div>
            </div>

            <div class="actions">
                <button type="submit" class="btn btn-primary">💾 ذخیره تغییرات</button>
                <a href="{{ route('admin.sections.index') }}" class="btn btn-secondary">انصراف</a>
            </div>
        </div>
    </form>

    {{-- فرم آپلود عکس (جدا) --}}
    <div class="card">
        <h2>🖼 عکس بخشدار</h2>

        <div class="photo-preview">
            @if($section->bakhshdar_photo)
                <img src="{{ asset('storage/' . $section->bakhshdar_photo) }}" alt="">
            @else
                <div class="empty">👤</div>
            @endif

            <div class="photo-actions">
                <form method="POST" action="{{ route('admin.sections.uploadPhoto', $section->id) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="photo" accept="image/*" class="file-input" required>
                    <div class="hint">فرمت JPG یا PNG — حداکثر ۵ مگابایت</div>
                    <button type="submit" class="btn btn-primary" style="margin-top:10px;">📤 آپلود عکس</button>
                </form>

                @if($section->bakhshdar_photo)
                    <form method="POST" action="{{ route('admin.sections.deletePhoto', $section->id) }}" onsubmit="return confirm('حذف عکس بخشدار؟');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">🗑 حذف عکس</button>
                    </form>
                @endif
            </div>
        </div>
    </div>


    {{-- فرم آپلود عکس هدر --}}
    <div class="card">
        <h2>🖼 عکس هدر سایت</h2>
        <div class="photo-preview" style="flex-direction: column; align-items: flex-start;">
            @if($section->cover_image)
                <img src="{{ asset('storage/' . $section->cover_image) }}" alt="" style="width: 100%; max-width: 600px; height: auto; border-radius: 10px; object-fit: cover;">
            @else
                <div style="width: 100%; max-width: 600px; height: 200px; background: #e6d8c3; display: flex; align-items: center; justify-content: center; font-size: 20px; color: #8a7a6a; border-radius: 10px;">بدون عکس</div>
            @endif
            <div class="photo-actions" style="margin-top: 15px;">
                <form method="POST" action="{{ route('admin.sections.uploadCover', $section->id) }}" enctype="multipart/form-data">
                    @csrf
                    <input type="file" name="cover_image" accept="image/*" class="file-input" required>
                    <div class="hint">فرمت JPG یا PNG — حداکثر ۵ مگابایت</div>
                    <button type="submit" class="btn btn-primary" style="margin-top:10px;">📤 آپلود عکس هدر</button>
                </form>
                @if($section->cover_image)
                    <form method="POST" action="{{ route('admin.sections.deleteCover', $section->id) }}" onsubmit="return confirm('حذف عکس هدر؟');" style="margin-top:10px;">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger">🗑 حذف عکس هدر</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- دکمه مدیریت همکاران --}}
    <div class="card" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h2 style="margin:0; border:none; padding:0;">👥 کارکنان بخشداری</h2>
            <p style="color:#8a7a6a; font-size:13px; margin:5px 0 0;">مدیریت لیست همکاران، سمت‌ها و شماره تماس‌ها</p>
        </div>
        <a href="{{ route('admin.sections.staff.index', $section->id) }}" class="btn btn-primary">مدیریت همکاران ←</a>
    </div>

</div>

</body>
</html>
