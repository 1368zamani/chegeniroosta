@php
    $__sName = $village->name;
    $__sSection = $village->section_id ? \App\Models\Section::find($village->section_id) : null;
    $__sRawSection = $village->section ?: ($__sSection->name ?? null);
    $__sSectionName = $__sRawSection ? preg_replace('/^بخش\s+/u', '', $__sRawSection) : null;
    $__sBase = config('app.base_domain', 'chegeniroosta.ir');
    $__sScheme = request()->getScheme() . '://';
    $__sHome = $__sScheme . $__sBase . '/';
    $__sSectionUrl = $__sScheme . (($__sSection->subdomain ?? null) ?: 'visian') . '.' . $__sBase;
    $__sDesc = \Illuminate\Support\Str::limit(strip_tags($village->description ?: ($__villageAutoText ?? '')), 300);

    $__sImage = null;
    foreach (['hero_image', 'cover_image'] as $__sField) {
        if (!empty($village->{$__sField}) && \Illuminate\Support\Facades\Storage::disk('public')->exists($village->{$__sField})) {
            $__sImage = asset('storage/' . $village->{$__sField});
            break;
        }
    }

    $__place = [
        '@context' => 'https://schema.org',
        '@type' => 'Place',
        'name' => $__sName,
        'url' => url()->current(),
    ];
    if ($__sDesc !== '') {
        $__place['description'] = $__sDesc;
    }
    if ($__sImage) {
        $__place['image'] = $__sImage;
    }
    if (!empty($village->latitude) && !empty($village->longitude)) {
        $__place['geo'] = [
            '@type' => 'GeoCoordinates',
            'latitude' => (float) $village->latitude,
            'longitude' => (float) $village->longitude,
        ];
    }
    $__place['address'] = array_filter([
        '@type' => 'PostalAddress',
        'addressLocality' => $village->district ?: $__sSectionName,
        'addressRegion' => $village->province ?: 'لرستان',
        'addressCountry' => 'IR',
    ]);
    $__place['containedInPlace'] = [
        '@type' => 'AdministrativeArea',
        'name' => 'شهرستان ' . ($village->county ?: 'چگنی'),
    ];

    $__crumbs = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => []];
    $__crumbs['itemListElement'][] = [
        '@type' => 'ListItem', 'position' => 1, 'name' => 'پرتال چگنی', 'item' => $__sHome,
    ];
    if ($__sSectionName) {
        $__crumbs['itemListElement'][] = [
            '@type' => 'ListItem', 'position' => 2, 'name' => 'بخش ' . $__sSectionName, 'item' => $__sSectionUrl,
        ];
    }
    $__crumbs['itemListElement'][] = [
        '@type' => 'ListItem',
        'position' => count($__crumbs['itemListElement']) + 1,
        'name' => 'روستای ' . $__sName,
        'item' => url()->current(),
    ];
@endphp
<script type="application/ld+json">
{!! json_encode([$__place, $__crumbs], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}
</script>
