@extends('admin.village.layout')

@section('title', 'مفاخر و شخصیت‌ها')
@section('content')

<div class="page-title">
    <h2>🌟 مفاخر و شخصیت‌های {{ $village->name }}</h2>
    <a href="{{ route('admin.village.notables.create', $village->id) }}" class="btn btn-primary">➕ شخصیت جدید</a>
</div>

<p style="margin: 0 0 16px; color: #7a6a5c; font-size: 13px; line-height: 2;">
    هر شخصی که اینجا اضافه کنید، در بخش «مفاخر و شخصیت‌های آن روستا» در صفحهٔ اصلی روستا نمایش داده می‌شود.
    اگر هیچ شخصی ثبت نشود، این بخش در سایت دیده نمی‌شود.
</p>

@if($notables->count() > 0)
<table>
    <thead>
        <tr>
            <th>عکس</th>
            <th>نام</th>
            <th>نقش</th>
            <th>معرفی</th>
            <th>وضعیت</th>
            <th>عملیات</th>
        </tr>
    </thead>
    <tbody>
        @foreach($notables as $n)
        <tr>
            <td>
                @if($n->photo)
                    <img src="{{ asset('storage/' . $n->photo) }}" class="thumb-sm">
                @else
                    <div class="thumb-empty">{{ mb_substr($n->name, 0, 1) }}</div>
                @endif
            </td>
            <td><strong>{{ $n->name }}</strong></td>
            <td>{{ $n->role ?: '—' }}</td>
            <td style="max-width: 320px; font-size: 12px; line-height: 1.9; color: #7a6a5c;">
                {{ \Illuminate\Support\Str::limit($n->bio, 90) ?: '—' }}
            </td>
            <td>
                @if($n->is_active)
                    <span class="badge badge-active">فعال</span>
                @else
                    <span class="badge badge-inactive">غیرفعال</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.village.notables.edit', [$village->id, $n->id]) }}" class="btn btn-primary btn-sm">ویرایش</a>
                @include('partials.admin.toggle', ['type' => 'village-notable', 'model' => $n])
                <form method="POST" action="{{ route('admin.village.notables.destroy', [$village->id, $n->id]) }}" style="display:inline;" onsubmit="return confirm('حذف شود؟');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">حذف</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<div class="empty-box">
    <span class="icon">🌟</span>
    هنوز شخصیتی ثبت نشده است.
    <div style="margin-top:16px;">
        <a href="{{ route('admin.village.notables.create', $village->id) }}" class="btn btn-primary">➕ افزودن اولین شخصیت</a>
    </div>
</div>
@endif

@endsection
