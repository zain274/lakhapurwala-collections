@extends('admin.layout')
@section('title', 'Orders')
@section('page-title', 'All Orders')

@section('content')

<form method="GET" action="{{ route('admin.orders') }}" class="search-bar">
    <input type="text" name="search" placeholder="Order # ya customer naam search karein..." value="{{ request('search') }}">
    <select name="status" onchange="this.form.submit()">
        <option value="">Sab Status</option>
        <option value="pending"    {{ request('status') == 'pending'    ? 'selected' : '' }}>Pending</option>
        <option value="confirmed"  {{ request('status') == 'confirmed'  ? 'selected' : '' }}>Confirmed</option>
        <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Processing</option>
        <option value="shipped"    {{ request('status') == 'shipped'    ? 'selected' : '' }}>Shipped</option>
        <option value="delivered"  {{ request('status') == 'delivered'  ? 'selected' : '' }}>Delivered</option>
        <option value="cancelled"  {{ request('status') == 'cancelled'  ? 'selected' : '' }}>Cancelled</option>
    </select>
    <button type="submit" class="btn btn-black">Search</button>
    @if(request('search') || request('status'))
        <a href="{{ route('admin.orders') }}" class="btn btn-white">Clear</a>
    @endif
</form>

<div class="table-card">
    <div class="table-header">
        <h2>Orders ({{ $orders->total() }})</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>City</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->customer_phone }}</td>
                <td>{{ $order->shipping_city }}</td>
                <td><strong>PKR {{ number_format($order->total) }}</strong></td>
                <td>{{ ucwords(str_replace('_',' ',$order->payment_method)) }}</td>
                <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                <td style="font-size:0.78rem;color:#888">{{ $order->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-black" style="padding:5px 14px;font-size:0.75rem">
                        View
                    </a>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;padding:60px;color:#888">Koi order nahi mila</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="pagination">{{ $orders->links() }}</div>
</div>

@endsection