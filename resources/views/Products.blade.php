@extends('layouts.app')

@section('title', 'All Products - MyStore')

@push('styles')
<style>
    .page-header {
        background: var(--black);
        color: var(--white);
        padding: 60px 40px;
        text-align: center;
    }
    .page-header h1 { font-family: var(--font-display); font-size: 3rem; margin-bottom: 8px; }
    .page-header p { color: #666; font-size: 0.9rem; letter-spacing: 2px; text-transform: uppercase; }

    .shop-layout {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 40px;
        padding: 60px 40px;
        max-width: 1380px;
        margin: 0 auto;
    }

    /* SIDEBAR FILTERS */
    .sidebar { position: sticky; top: 90px; height: fit-content; }
    .filter-block {
        border: 1px solid var(--border);
        margin-bottom: 20px;
        overflow: hidden;
    }
    .filter-block-title {
        background: var(--black);
        color: var(--white);
        padding: 14px 20px;
        font-size: 0.75rem;
        letter-spacing: 2px;
        text-transform: uppercase;
        font-weight: 600;
    }
    .filter-block-body { padding: 20px; }
    .filter-search {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--border);
        font-family: var(--font-body);
        font-size: 0.875rem;
        outline: none;
        background: var(--white);
    }
    .filter-search:focus { border-color: var(--gold); }
    .filter-cat-list { list-style: none; }
    .filter-cat-list li { margin-bottom: 8px; }
    .filter-cat-list a {
        text-decoration: none;
        color: var(--charcoal);
        font-size: 0.875rem;
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        border-bottom: 1px solid transparent;
        transition: color 0.2s;
    }
    .filter-cat-list a:hover, .filter-cat-list a.active { color: var(--gold); }
    .price-inputs { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
    .price-inputs input {
        padding: 8px 10px;
        border: 1px solid var(--border);
        font-family: var(--font-body);
        font-size: 0.8rem;
        width: 100%;
        outline: none;
    }
    .price-inputs input:focus { border-color: var(--gold); }

    /* PRODUCTS AREA */
    .products-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid var(--border);
    }
    .products-count { font-size: 0.875rem; color: var(--mid); }
    .sort-select {
        padding: 8px 14px;
        border: 1px solid var(--border);
        font-family: var(--font-body);
        font-size: 0.8rem;
        outline: none;
        cursor: pointer;
    }
    .products-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
        margin-bottom: 40px;
    }
    .product-card {
        background: var(--white);
        border: 1px solid var(--border);
        overflow: hidden;
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .product-card:hover { transform: translateY(-4px); box-shadow: 0 16px 40px rgba(0,0,0,0.1); }
    .product-img-wrap {
        position: relative;
        overflow: hidden;
        aspect-ratio: 3/4;
        background: #f0ece4;
    }
    .product-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
    .product-card:hover .product-img-wrap img { transform: scale(1.06); }
    .badge { position: absolute; top: 12px; left: 12px; padding: 4px 10px; font-size: 0.7rem; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; }
    .badge-sale { background: var(--red); color: #fff; }
    .badge-new  { background: var(--gold); color: #000; }
    .product-overlay { position: absolute; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.3s; }
    .product-card:hover .product-overlay { opacity: 1; }
    .product-info { padding: 16px; }
    .product-cat { font-size: 0.7rem; color: var(--mid); letter-spacing: 1px; text-transform: uppercase; margin-bottom: 6px; }
    .product-name { font-family: var(--font-display); font-size: 1rem; font-weight: 600; margin-bottom: 10px; line-height: 1.3; }
    .product-name a { text-decoration: none; color: inherit; }
    .product-price { display: flex; align-items: center; gap: 10px; }
    .price-current { font-size: 1rem; font-weight: 700; }
    .price-original { font-size: 0.85rem; color: var(--mid); text-decoration: line-through; }

    /* PAGINATION */
    .pagination { display: flex; gap: 8px; justify-content: center; }
    .pagination a, .pagination span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 40px;
        height: 40px;
        padding: 0 12px;
        border: 1px solid var(--border);
        text-decoration: none;
        font-size: 0.85rem;
        color: var(--black);
        transition: all 0.2s;
    }
    .pagination a:hover { background: var(--black); color: var(--white); border-color: var(--black); }
    .pagination .active { background: var(--gold); color: var(--black); border-color: var(--gold); }

    @media (max-width: 1024px) {
        .shop-layout { grid-template-columns: 1fr; }
        .products-grid { grid-template-columns: repeat(2, 1fr); }
        .sidebar { position: static; }
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h1>Our Collection</h1>
    <p>{{ $products->total() }} Products</p>
</div>

<div class="shop-layout">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <form method="GET" action="{{ route('products') }}" id="filter-form">
            <div class="filter-block">
                <div class="filter-block-title">Search</div>
                <div class="filter-block-body">
                    <input type="text" name="search" class="filter-search" placeholder="Search products..." value="{{ request('search') }}" onchange="this.form.submit()">
                </div>
            </div>
            <div class="filter-block">
                <div class="filter-block-title">Categories</div>
                <div class="filter-block-body">
                    <ul class="filter-cat-list">
                        <li><a href="{{ route('products') }}" class="{{ !request('category') ? 'active' : '' }}">All <span>{{ $products->total() }}</span></a></li>
                        @foreach($categories as $cat)
                        <li>
                            <a href="{{ route('products') }}?category={{ $cat }}{{ request('sort') ? '&sort='.request('sort') : '' }}"
                               class="{{ request('category') == $cat ? 'active' : '' }}">
                                {{ $cat }}
                            </a>
                        </li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <div class="filter-block">
                <div class="filter-block-title">Price Range (PKR)</div>
                <div class="filter-block-body">
                    <div class="price-inputs">
                        <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}">
                        <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}">
                    </div>
                    <button type="submit" class="btn btn-black btn-sm" style="margin-top:12px;width:100%;">Apply Filter</button>
                </div>
            </div>
            <input type="hidden" name="sort" value="{{ request('sort') }}">
        </form>
    </aside>

    <!-- PRODUCTS -->
    <main>
        <div class="products-toolbar">
            <span class="products-count">Showing {{ $products->firstItem() }}–{{ $products->lastItem() }} of {{ $products->total() }} products</span>
            <select class="sort-select" onchange="window.location='{{ route('products') }}?sort='+this.value+'{{ request('category') ? '&category='.request('category') : '' }}'">
                <option value="latest"     {{ request('sort') == 'latest'     ? 'selected' : '' }}>Latest</option>
                <option value="price_asc"  {{ request('sort') == 'price_asc'  ? 'selected' : '' }}>Price: Low → High</option>
                <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
                <option value="name"       {{ request('sort') == 'name'       ? 'selected' : '' }}>Name A–Z</option>
            </select>
        </div>

        <div class="products-grid">
            @forelse($products as $product)
            <div class="product-card">
                <div class="product-img-wrap">
                    @if($product->on_sale)
                        <span class="badge badge-sale">-{{ $product->discount_percent }}%</span>
                    @else
                        <span class="badge badge-new">New</span>
                    @endif
                    <img src="{{ asset('images/products/' . $product->image) }}" alt="{{ $product->name }}" loading="lazy">
                    <div class="product-overlay">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-gold btn-sm">Quick View</a>
                    </div>
                </div>
                <div class="product-info">
                    <p class="product-cat">{{ $product->category }}</p>
                    <h3 class="product-name">
                        <a href="{{ route('products.show', $product) }}">{{ $product->name }}</a>
                    </h3>
                    <div class="product-price">
                        <span class="price-current">PKR {{ number_format($product->effective_price) }}</span>
                        @if($product->on_sale)
                            <span class="price-original">PKR {{ number_format($product->price) }}</span>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div style="grid-column:1/-1;text-align:center;padding:80px;color:var(--mid)">
                <p style="font-size:3rem;margin-bottom:16px">🔍</p>
                <p>No products found. Try adjusting your filters.</p>
                <a href="{{ route('products') }}" class="btn btn-gold" style="margin-top:24px">Clear Filters</a>
            </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="pagination">
            {{ $products->links() }}
        </div>
    </main>
</div>
@endsection