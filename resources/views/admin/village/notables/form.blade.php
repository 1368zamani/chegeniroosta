@extends('admin.village.layout')

@section('title', isset($notable) ? 'ویرایش شخصیت' : 'شخصیت جدید')
@section('content')

<div class="page-title">
    <h2>{{ isset($notable) ? '✏️ ویرایش شخصیت' : '➕ شخصیت جدید' }}</h2>
</div>

<form method="POST" action="{{ isset($notable) ? route('admin.village.notables.update', [$village->id, $notable->id]) : route('admin.village.notables.store', $village->id) }}" enctype="multipart/form-data">
    @csrf
    @if(isset($notable)) @method('PUT') @endif

    <div class="card">
        <h3>🌟 اطلاعات شخصیت</h3>

        <div class="row-2">
            <div class="field">
                <label>نام و نام خانوادگی *</label>
                <input type="text" name="name" value="{{ old('name', $notable->name ?? '') }}" required placeholder="مثلاً: شهید محمد محمدی">
            </div>
            <div class="field">
                <label>نقش / عنوان</label>
                <input type="text" name="role" list="notable-roles" value="{{ old('role', $notable->role ?? '') }}" placeholder="شهید، روحانی، خیر، نخبه، ورزشکار، هنرمند ...">
                <datalist id="notable-roles">
                    <option value="شهید والامقام"></option>
                    <option value="روحانی و عالم"></option>
                    <option value="خیر و نیکوکار"></option>
                    <option value="نخبهٔ علمی"></option>
                    <option value="ورزشکار و پهلوان"></option>
                    <option value="هنرمند و صنعتگر"></option>
                    <option value="ریش‌سفید و بزرگ روستا"></option>
                </datalist>
            </div>
        </div>

        <div class="field">
            <label>معرفی کوتاه</label>
            <textarea name="bio" rows="5" placeholder="چند جمله دربارهٔ این شخص و خدمات او؛ نقش او (شهید، روحانی، خیر و ...) را در همین متن هم ذکر کنید.">{{ old('bio', $notable->bio ?? '') }}</textarea>
        </div>

        <div class="row-2">
            <div class="field">
                <label>عکس</label>
                <input type="file" name="photo" accept="image/*">
                @if(isset($notable) && $notable->photo)
                    <img src="{{ asset('storage/' . $notable->photo) }}" style="max-width:90px; margin-top:10px; border-radius:50%;">
                @endif
            </div>
            <div class="field">
                <label>ترتیب نمایش</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $notable->sort_order ?? 0) }}">
            </div>
        </div>

        <label class="checkbox-field">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $notable->is_active ?? true) ? 'checked' : '' }}>
            <span>✅ نمایش در سایت</span>
        </label>
    </div>

    <div style="display:flex; gap:12px;">
        <button type="submit" class="btn btn-success">💾 ذخیره</button>
        <a href="{{ route('admin.village.notables.index', $village->id) }}" class="btn btn-secondary">انصراف</a>
    </div>
</form>

@endsection
