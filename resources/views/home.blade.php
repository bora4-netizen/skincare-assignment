@extends('layouts.app')

@section('content')
    <section class="mb-10 rounded-3xl border border-beige/80 bg-gradient-to-br from-white via-cream to-beige/40 px-6 py-10 sm:px-10">
        <div class="max-w-2xl">
            <p class="mb-3 inline-flex items-center rounded-full bg-white/80 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-sage ring-1 ring-beige">
                Skincare essentials
            </p>
            <h1 class="text-3xl font-semibold tracking-tight text-brown sm:text-4xl">
                Care for your skin, simply.
            </h1>
            <p class="mt-4 max-w-xl text-base leading-7 text-brown/70">
                Discover gentle, effective products chosen to support a healthy glow every day.
            </p>
            <div class="mt-6 flex flex-wrap gap-3">
                <a href="{{ route('products.index') }}" class="inline-flex items-center rounded-lg bg-brown px-5 py-2.5 text-sm font-medium text-cream transition hover:bg-brown/90">
                    Browse all products
                </a>
                <a href="{{ route('products.create') }}" class="inline-flex items-center rounded-lg border border-beige bg-white px-5 py-2.5 text-sm font-medium text-brown transition hover:bg-cream">
                    Add a product
                </a>
            </div>
        </div>
    </section>

    <section>
        <div class="mb-6 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.18em] text-sage">Handpicked for you</p>
                <h2 class="mt-2 text-2xl font-semibold tracking-tight text-brown">Featured products</h2>
                <p class="mt-2 text-sm text-brown/65">Our top picks to start your skincare routine.</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden text-sm font-medium text-brown underline decoration-beige underline-offset-4 transition hover:text-sage sm:inline-flex">
                View all
            </a>
        </div>

        @if (!empty($apiError))
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-800">
                <p class="font-medium">We couldn't load featured products.</p>
                <p class="mt-1 text-amber-700">{{ $apiError }} Please try again in a moment.</p>
            </div>
        @elseif (count($featuredProducts) === 0)
            <div class="rounded-xl border border-beige bg-white px-6 py-10 text-center">
                <p class="text-base font-medium text-brown">No products available yet.</p>
                <p class="mt-2 text-sm text-brown/65">Check back soon, or add a new product to get started.</p>
                <a href="{{ route('products.create') }}" class="mt-4 inline-flex items-center rounded-lg bg-brown px-4 py-2 text-sm font-medium text-cream hover:bg-brown/90">
                    Add a product
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-4">
                @foreach ($featuredProducts as $product)
                    <x-product-card :product="$product" layout="stacked" />
                @endforeach
            </div>
        @endif
    </section>
@endsection
