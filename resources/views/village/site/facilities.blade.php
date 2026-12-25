@extends('village.site._layout')
@section('title', 'امکانات و زیرساخت‌های روستای ' . $village->name . ' چگنی')
@section('seo_description', 'امکانات، خدمات و زیرساخت‌های روستای ' . $village->name . ' چگنی؛ آموزش، بهداشت، آب، برق، گاز، راه و ارتباطات روستا در شهرستان چگنی.')
@section('seo_robots', $facilities->isEmpty() ? 'noindex, follow' : 'index, follow')

@section('content')
<div class="container mx-auto px-4 py-8">
    

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
        @forelse($facilities as $facility)
        <div class="bg-white rounded-lg shadow p-5 border-r-4 border-green-500">
            <h3 class="font-bold mb-2">{{ $facility->name }}</h3>
            @if($facility->type)
            <p class="text-sm text-gray-600 mb-1">نوع: {{ $facility->type }}</p>
            @endif
            @if($facility->description)
            <p class="text-sm text-gray-700 leading-relaxed">{{ $facility->description }}</p>
            @endif
        </div>
        @empty
        <div class="col-span-3 bg-green-50 border border-green-200 rounded p-4 text-green-800">
            امکاناتی برای این روستا ثبت نشده است.
        </div>
        @endforelse
    </div>
</div>
@endsection
