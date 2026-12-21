@props([
    'product' => [],
    'layout' => 'stacked', // 'stacked' | 'responsive'
])

@php
    $name = data_get($product, 'name', 'Product');
    $price = data_get($product, 'price', 0);
    $description = data_get($product, 'description');
    $category = data_get($product, 'category', data_get($product, 'category_name'));
    $image = data_get($product, 'image_url', data_get($product, 'image', 'https://placehold.co/600x400?text=600+%C3%97+400'));
    $categoryName = is_array($category) ? ($category['name'] ?? '') : $category;
    $isResponsive = $layout === 'responsive';
@endphp

<article {{ $attributes->merge(['class' => $isResponsive
    ? 'flex flex-row items-center gap-4 rounded-xl border border-beige/80 bg-white/80 p-3 shadow-sm md:flex-col md:items-stretch md:gap-0 md:p-0 md:overflow-hidden'
    : 'flex flex-col overflow-hidden rounded-xl border border-beige/80 bg-white/80 shadow-sm']) }}>
    {{-- Image: left on Small, top on Medium/Large --}}
    <div class="{{ $isResponsive
        ? 'h-24 w-28 shrink-0 overflow-hidden rounded-lg bg-beige/40 md:aspect-[3/2] md:h-auto md:w-full md:rounded-none'
        : 'aspect-[3/2] w-full overflow-hidden bg-beige/40' }}">
        <img
            src="{{ $image }}"
            alt="{{ $name }}"
            class="h-full w-full object-cover"
        >
    </div>

    {{-- Details --}}
    <div class="{{ $isResponsive ? 'min-w-0 flex-1 md:p-4' : 'min-w-0 flex-1 p-4' }}">
        <div class="flex items-baseline justify-between gap-3">
            <h3 class="truncate text-sm font-semibold text-brown sm:text-base">
                {{ $name }}
            </h3>
            <span class="shrink-0 text-sm font-semibold text-brown sm:text-base">
                ${{ number_format((float) $price, (float) $price == (int) $price ? 0 : 2) }}
            </span>
        </div>

        @if(!empty($description))
            <p class="mt-1 line-clamp-2 text-xs text-brown/75">
                {{ $description }}
            </p>
        @endif

        @if(!empty($categoryName))
            <p class="mt-1 text-xs text-sage">
                {{ $categoryName }}
            </p>
        @endif
    </div>
</article>
