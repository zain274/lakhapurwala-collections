@extends('admin.layout')
@section('title', $product ? 'Edit Product' : 'Naya Product')
@section('page-title', $product ? 'Product Edit Karo' : 'Naya Product Add Karo')

@section('content')

<div style="max-width:800px">
    <div class="form-card">
        <form method="POST"
              action="{{ $product ? route('admin.products.update', $product) : route('admin.products.store') }}"
              enctype="multipart/form-data">
            @csrf
            @if($product) @method('PUT') @endif

            <div class="form-grid">

                <div class="form-group full">
                    <label>Product Name *</label>
                    <input type="text" name="name" value="{{ old('name', $product?->name) }}" placeholder="e.g. Classic White Kurta" required>
                    @error('name')<span style="color:#e53935;font-size:0.78rem">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Category *</label>
                    <select name="category" required>
                        <option value="">Select Category</option>
                        @foreach(['Men','Women','Kids','Accessories'] as $cat)
                        <option value="{{ $cat }}" {{ old('category', $product?->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Price (PKR) *</label>
                    <input type="number" name="price" value="{{ old('price', $product?->price) }}" placeholder="1200" min="0" required>
                </div>

                <div class="form-group">
                    <label>Sale Price (PKR) — Optional</label>
                    <input type="number" name="sale_price" value="{{ old('sale_price', $product?->sale_price) }}" placeholder="1000" min="0">
                </div>

                <div class="form-group">
                    <label>Stock *</label>
                    <input type="number" name="stock" value="{{ old('stock', $product?->stock ?? 100) }}" placeholder="100" min="0" required>
                </div>

                <div class="form-group full">
                    <label>Description</label>
                    <textarea name="description" placeholder="Product description...">{{ old('description', $product?->description) }}</textarea>
                </div>

                <div class="form-group full">
                    <label>Product Image</label>
                    @if($product && $product->image)
                        <div style="margin-bottom:10px">
                            <img src="{{ asset('images/products/' . $product->image) }}"
                                 style="width:80px;height:100px;object-fit:cover;border:1px solid #e0e0e0;border-radius:4px">
                            <p style="font-size:0.75rem;color:#888;margin-top:4px">Current image — nai upload karo replace ke liye</p>
                        </div>
                    @endif
                    <input type="file" name="image" accept="image/jpeg,image/png,image/jpg" style="border:none;padding:0">
                </div>

                <div class="form-group full">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product?->is_featured) ? 'checked' : '' }}>
                        Featured product (Home page pe dikhao)
                    </label>
                </div>

            </div>

            <div style="display:flex;gap:12px;margin-top:28px;padding-top:24px;border-top:1px solid #e0e0e0">
                <button type="submit" class="btn btn-black">
                    {{ $product ? 'Update Product' : 'Product Add Karo' }}
                </button>
                <a href="{{ route('admin.products') }}" class="btn btn-white">Cancel</a>
            </div>
        </form>
    </div>
</div>

@endsection
