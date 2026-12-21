@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-8">
            <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-brown/70 transition hover:text-brown">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.56l2.72 2.72a.75.75 0 1 1-1.06 1.06l-4-4a.75.75 0 0 1 0-1.06l4-4a.75.75 0 1 1 1.06 1.06L5.56 9.25h10.69A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                </svg>
                Back to products
            </a>
            <p class="mt-4 text-sm font-medium uppercase tracking-[0.18em] text-sage">Product management</p>
            <h1 class="mt-2 text-3xl font-semibold tracking-tight text-brown">Add new product</h1>
            <p class="mt-2 text-sm text-brown/65">Fill in the details below to add a new skincare product.</p>
        </div>

        <div class="rounded-2xl border border-beige/80 bg-white p-6 shadow-sm sm:p-8">
            <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-brown">Product name <span class="text-red-500">*</span></label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        maxlength="255"
                        class="block w-full rounded-lg border @error('name') border-red-300 @else border-beige @enderror bg-cream/30 px-4 py-3 text-sm text-brown placeholder:text-brown/35 focus:border-sage focus:outline-none focus:ring-2 focus:ring-sage/20"
                        placeholder="e.g. Face Wash"
                    >
                    @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    <div>
                        <label for="price" class="mb-2 block text-sm font-medium text-brown">Price (USD) <span class="text-red-500">*</span></label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price') }}"
                            required
                            min="0"
                            step="0.01"
                            class="block w-full rounded-lg border @error('price') border-red-300 @else border-beige @enderror bg-cream/30 px-4 py-3 text-sm text-brown placeholder:text-brown/35 focus:border-sage focus:outline-none focus:ring-2 focus:ring-sage/20"
                            placeholder="0.00"
                        >
                        @error('price')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category" class="mb-2 block text-sm font-medium text-brown">Category <span class="text-red-500">*</span></label>
                        <input
                            type="text"
                            id="category"
                            name="category"
                            value="{{ old('category') }}"
                            required
                            maxlength="255"
                            class="block w-full rounded-lg border @error('category') border-red-300 @else border-beige @enderror bg-cream/30 px-4 py-3 text-sm text-brown placeholder:text-brown/35 focus:border-sage focus:outline-none focus:ring-2 focus:ring-sage/20"
                            placeholder="e.g. Cleanser"
                        >
                        @error('category')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-brown">Image URL</label>
                    <input
                        type="url"
                        id="image"
                        name="image"
                        value="{{ old('image') }}"
                        maxlength="2048"
                        class="block w-full rounded-lg border @error('image') border-red-300 @else border-beige @enderror bg-cream/30 px-4 py-3 text-sm text-brown placeholder:text-brown/35 focus:border-sage focus:outline-none focus:ring-2 focus:ring-sage/20"
                        placeholder="https://example.com/image.jpg"
                    >
                    <p class="mt-2 text-xs text-brown/55">Optional. Provide a direct URL to the product image.</p>
                    @error('image')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-brown">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        maxlength="2000"
                        class="block w-full rounded-lg border @error('description') border-red-300 @else border-beige @enderror bg-cream/30 px-4 py-3 text-sm text-brown placeholder:text-brown/35 focus:border-sage focus:outline-none focus:ring-2 focus:ring-sage/20"
                        placeholder="Write a short product description..."
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3 border-t border-beige/70 pt-6">
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-brown px-6 py-3 text-sm font-medium text-cream transition hover:bg-brown/90 focus:outline-none focus:ring-2 focus:ring-sage/30"
                    >
                        Save product
                    </button>
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center rounded-lg border border-beige bg-white px-6 py-3 text-sm font-medium text-brown transition hover:bg-cream">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
