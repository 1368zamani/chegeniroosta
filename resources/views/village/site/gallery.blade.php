@extends('village.site._layout')
@section('title', 'گالری تصاویر روستای ' . $village->name . ' چگنی')
@section('seo_description', 'گالری تصاویر روستای ' . $village->name . ' چگنی؛ تصاویری از طبیعت، مناظر، مراسم‌ها و زندگی مردم روستا در شهرستان چگنی، استان لرستان.')
@section('seo_robots', $images->isEmpty() ? 'noindex, follow' : 'index, follow')

@section('content')
<div class="container mx-auto px-4 py-8">
    

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        @forelse($images as $image)
        @php $path = $image->path ?? $image->image ?? ''; @endphp
        @if($path)
        <a href="{{ asset('storage/' . $path) }}"
           data-lightbox="village-gallery"
           class="block rounded-lg overflow-hidden shadow hover:shadow-lg transition">
            <img src="{{ asset('storage/' . $path) }}"
                 alt="{{ $image->caption ?? $village->name }}"
                 class="w-full h-40 object-cover hover:scale-105 transition duration-300"
                 loading="lazy">
        </a>
        @endif
        @empty
        <div class="col-span-4 bg-green-50 border border-green-200 rounded p-4 text-green-800">
            تصویری برای این روستا ثبت نشده است.
        </div>
        @endforelse
    </div>
</div>
@endsection
