@extends('admin.layout')
@section('title', 'Products')
@section('page-title', 'Products')

@section('content')

<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px">
    <form method="GET" action="{{ route('admin.products') }}" class="search-bar" style="margin:0;flex:1;margin-right:16px">
        <input type="text" name="search" placeholder="Product naam search karein..." value="{{ request('search') }}">
        <select name="category" onchange="this.form.submit()">
            <option value="">Sab Categories</option>
            @foreach($categories as $cat)
            <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-black">Search</button>
        @if(request('search') || request('category'))
            <a href="{{ route('admin.products') }}" class="btn btn-white">Clear</a>
        @endif
    </form>
    <a href="{{ route('admin.products.create') }}" class="btn btn-black">
        <svg viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Naya Product
    </a>
</div>

<div class="table-card">
    <div class="table-header">
        <h2>Products ({{ $products->total() }})</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Sale Price</th>
                <th>Stock</th>
                <th>Featured</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <img src="{{ asset('images/products/' . $product->image) }}"
                         style="width:50px;height:62px;object-fit:cover;border:1px solid #e0e0e0;border-radius:4px">
                </td>
                <td><strong>{{ $product->name }}</strong></td>
                <td><span class="badge badge-confirmed">{{ $product->category }}</span></td>
                <td>PKR {{ number_format($product->price) }}</td>
                <td>{{ $product->sale_price ? 'PKR '.number_format($product->sale_price) : '-' }}</td>
                <td>
                    <span style="color:{{ $product->stock < 10 ? '#e53935' : '#43a047' }};font-weight:700">
                        {{ $product->stock }}
                    </span>
                </td>
                <td>
                    @if($product->is_featured)
                        <span class="badge badge-delivered">Yes</span>
                    @else
                        <span style="color:#ccc;font-size:0.8rem">No</span>
                    @endif
                </td>
                <td>
                    <div style="display:flex;gap:8px">
                        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-white" style="padding:5px 12px;font-size:0.75rem">Edit</a>
                        <form method="POST" action="{{ route('admin.products.delete', $product) }}" onsubmit="return confirm('Delete karein?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-red" style="padding:5px 12px;font-size:0.75rem">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:60px;color:#888">Koi product nahi mila</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $products->links() }}</div>
</div>

@endsection
