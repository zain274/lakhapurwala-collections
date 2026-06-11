@extends('admin.layout')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<!-- STATS -->
<div class="stat-grid">
    <div class="stat-card black">
        <p class="label">Total Sales</p>
        <p class="value">PKR {{ number_format($totalSales) }}</p>
        <p class="sub">Cancelled orders minus</p>
    </div>
    <div class="stat-card">
        <p class="label">Total Orders</p>
        <p class="value">{{ $totalOrders }}</p>
        <p class="sub">Sab orders</p>
    </div>
    <div class="stat-card">
        <p class="label">Aaj ke Orders</p>
        <p class="value">{{ $todayOrders }}</p>
        <p class="sub">Aaj aye</p>
    </div>
    <div class="stat-card">
        <p class="label">Pending Orders</p>
        <p class="value" style="color:#e53935">{{ $pendingOrders }}</p>
        <p class="sub">Abhi process hone hain</p>
    </div>
</div>

<!-- STATUS BREAKDOWN -->
<div class="status-grid">
    @foreach($salesByStatus as $status => $count)
    <div class="status-item">
        <div>
            <p class="name">{{ $status }}</p>
        </div>
        <span class="badge badge-{{ $status }}">{{ $count }}</span>
    </div>
    @endforeach
</div>

<!-- RECENT ORDERS -->
<div class="table-card">
    <div class="table-header">
        <h2>Recent Orders</h2>
        <a href="{{ route('admin.orders') }}" class="btn btn-white">Sab Dekho →</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Order #</th>
                <th>Customer</th>
                <th>Phone</th>
                <th>Amount</th>
                <th>Payment</th>
                <th>Status</th>
                <th>Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
            <tr>
                <td><strong>{{ $order->order_number }}</strong></td>
                <td>{{ $order->customer_name }}</td>
                <td>{{ $order->customer_phone }}</td>
                <td><strong>PKR {{ number_format($order->total) }}</strong></td>
                <td>{{ ucwords(str_replace('_',' ',$order->payment_method)) }}</td>
                <td><span class="badge badge-{{ $order->status }}">{{ ucfirst($order->status) }}</span></td>
                <td style="color:#888;font-size:0.78rem">{{ $order->created_at->format('d M Y') }}</td>
                <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-white" style="padding:5px 12px;font-size:0.75rem">View</a></td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;padding:40px;color:#888">Koi order nahi abhi tak</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection