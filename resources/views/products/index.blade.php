@extends('layouts.app')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.18em] text-sage">Our collection</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-brown">All products</h1>
            <p class="mt-2 text-sm text-brown/65">Browse our skincare range and find what works for you.</p>
        </div>
        <a href="{{ route('products.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brown px-5 py-2.5 text-sm font-medium text-cream transition hover:bg-brown/90">
            Add new product
        </a>
    </div>

    @if (!empty($apiError))
        <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-4 text-sm text-amber-800">
            <p class="font-medium">We couldn't load products.</p>
            <p class="mt-1 text-amber-700">{{ $apiError }} Please try again in a moment.</p>
        </div>
    @elseif ($products->isEmpty())
        <div class="rounded-xl border border-beige bg-white px-6 py-10 text-center">
            <p class="text-base font-medium text-brown">No products found.</p>
            <p class="mt-2 text-sm text-brown/65">Products you add will appear here.</p>
        </div>
    @else
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            @foreach ($products as $product)
                <x-product-card :product="$product" layout="responsive" />
            @endforeach
        </div>

        @if ($paginator && $paginator->hasPages())
            <div class="mt-10">
                {{ $paginator->onEachSide(1)->links() }}
            </div>
        @endif
    @endif
@endsection
