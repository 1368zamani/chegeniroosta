@extends('village.site._layout')
@section('title', 'جاذبه‌های گردشگری روستای ' . $village->name . ' چگنی')
@section('seo_description', 'جاذبه‌های گردشگری و دیدنی‌های روستای ' . $village->name . ' چگنی در شهرستان چگنی، استان لرستان؛ طبیعت، آثار تاریخی و نقاط دیدنی روستا.')
@section('seo_robots', $attractions->isEmpty() ? 'noindex, follow' : 'index, follow')

@section('content')
<div class="container mx-auto px-4 py-8">
    

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($attractions as $attr)
        <div class="bg-white rounded-lg shadow overflow-hidden">
            @if(!empty($attr->image))
            <img src="{{ asset('storage/' . $attr->image) }}"
                 alt="{{ $attr->name ?? '' }}"
                 class="w-full h-48 object-cover">
            @endif
            <div class="p-4">
                {{-- ستون این جدول «name» است، نه «title» — قبلاً نام جاذبه «-» نمایش داده می‌شد --}}
                <h3 class="font-bold mb-2">{{ $attr->name ?? '-' }}</h3>
                @if(!empty($attr->description))
                <p class="text-sm text-gray-700 leading-relaxed">
                    {{ \Illuminate\Support\Str::limit($attr->description, 150) }}
                </p>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-3 bg-green-50 border border-green-200 rounded p-4 text-green-800">
            جاذبه‌ای برای این روستا ثبت نشده است.
        </div>
        @endforelse
    </div>
</div>
@endsection
