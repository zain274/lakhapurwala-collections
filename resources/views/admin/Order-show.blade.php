@extends('admin.layout')
@section('title', 'Order ' . $order->order_number)
@section('page-title', 'Order Details')

@section('content')

<div style="display:flex;gap:20px;align-items:start">

    <!-- LEFT: ORDER INFO -->
    <div style="flex:1">

        <!-- ORDER HEADER -->
        <div class="form-card" style="margin-bottom:20px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid #e0e0e0">
                <div>
                    <p style="font-size:0.72rem;color:#888;letter-spacing:2px;text-transform:uppercase;margin-bottom:4px">Order Number</p>
                    <h2 style="font-size:1.3rem;font-weight:800">{{ $order->order_number }}</h2>
                </div>
                <span class="badge badge-{{ $order->status }}" style="font-size:0.85rem;padding:8px 20px">{{ ucfirst($order->status) }}</span>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:20px">
                <div>
                    <p style="font-size:0.72rem;color:#888;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Date</p>
                    <p style="font-weight:600">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                </div>
                <div>
                    <p style="font-size:0.72rem;color:#888;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Payment</p>
                    <p style="font-weight:600">{{ ucwords(str_replace('_',' ',$order->payment_method)) }}</p>
                </div>
                <div>
                    <p style="font-size:0.72rem;color:#888;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px">Total</p>
                    <p style="font-weight:800;font-size:1.1rem">PKR {{ number_format($order->total) }}</p>
                </div>
            </div>
        </div>

        <!-- CUSTOMER INFO -->
        <div class="form-card" style="margin-bottom:20px">
            <h3 style="font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;padding-bottom:12px;border-bottom:2px solid #0a0a0a">Customer Info</h3>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                <div>
                    <p style="font-size:0.72rem;color:#888;margin-bottom:3px">Naam</p>
                    <p style="font-weight:600">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p style="font-size:0.72rem;color:#888;margin-bottom:3px">Phone</p>
                    <p style="font-weight:600">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p style="font-size:0.72rem;color:#888;margin-bottom:3px">Email</p>
                    <p style="font-weight:600">{{ $order->customer_email }}</p>
                </div>
                <div>
                    <p style="font-size:0.72rem;color:#888;margin-bottom:3px">City</p>
                    <p style="font-weight:600">{{ $order->shipping_city }}, {{ $order->shipping_state }}</p>
                </div>
                <div style="grid-column:1/-1">
                    <p style="font-size:0.72rem;color:#888;margin-bottom:3px">Address</p>
                    <p style="font-weight:600">{{ $order->shipping_address }}, {{ $order->shipping_zip }}</p>
                </div>
                @if($order->notes)
                <div style="grid-column:1/-1">
                    <p style="font-size:0.72rem;color:#888;margin-bottom:3px">Notes</p>
                    <p style="font-weight:600">{{ $order->notes }}</p>
                </div>
                @endif
            </div>
        </div>

        <!-- ITEMS -->
        <div class="table-card">
            <div class="table-header"><h2>Items ({{ $order->items->count() }})</h2></div>
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Size</th>
                        <th>Color</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div style="display:flex;align-items:center;gap:12px">
                                <img src="{{ asset('images/products/' . $item->product_image) }}" style="width:48px;height:60px;object-fit:cover;border:1px solid #e0e0e0">
                                <span style="font-weight:600;font-size:0.875rem">{{ $item->product_name }}</span>
                            </div>
                        </td>
                        <td>{{ $item->size ?? '-' }}</td>
                        <td>{{ $item->color ?? '-' }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td>PKR {{ number_format($item->price) }}</td>
                        <td><strong>PKR {{ number_format($item->subtotal) }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <!-- TOTALS -->
            <div style="padding:20px 24px;border-top:1px solid #e0e0e0;text-align:right">
                <div style="display:inline-block;min-width:240px;text-align:left">
                    <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.875rem">
                        <span style="color:#888">Subtotal</span>
                        <span>PKR {{ number_format($order->subtotal) }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:6px 0;font-size:0.875rem">
                        <span style="color:#888">Shipping</span>
                        <span>{{ $order->shipping_fee == 0 ? 'FREE' : 'PKR '.number_format($order->shipping_fee) }}</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;padding:10px 0;font-size:1.1rem;font-weight:800;border-top:2px solid #0a0a0a;margin-top:6px">
                        <span>Total</span>
                        <span>PKR {{ number_format($order->total) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RIGHT: STATUS UPDATE -->
    <div style="width:280px;flex-shrink:0">
        <div class="form-card">
            <h3 style="font-size:0.72rem;letter-spacing:2px;text-transform:uppercase;margin-bottom:16px;padding-bottom:12px;border-bottom:2px solid #0a0a0a">Status Update Karo</h3>
            <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                @csrf
                @method('PUT')
                <div class="form-group" style="margin-bottom:16px">
                    <label>New Status</label>
                    <select name="status" style="width:100%">
                        @foreach(['pending','confirmed','processing','shipped','delivered','cancelled'] as $status)
                        <option value="{{ $status }}" {{ $order->status == $status ? 'selected' : '' }}>
                            {{ ucfirst($status) }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-black" style="width:100%;justify-content:center">
                    Update Status
                </button>
            </form>

            <!-- STATUS GUIDE -->
            <div style="margin-top:20px;padding-top:16px;border-top:1px solid #e0e0e0">
                <p style="font-size:0.72rem;color:#888;letter-spacing:1px;text-transform:uppercase;margin-bottom:10px">Status Guide</p>
                <div style="display:flex;flex-direction:column;gap:6px">
                    <span class="badge badge-pending">Pending — Naya order</span>
                    <span class="badge badge-confirmed">Confirmed — Pakka</span>
                    <span class="badge badge-processing">Processing — Pack ho raha</span>
                    <span class="badge badge-shipped">Shipped — Courier ko diya</span>
                    <span class="badge badge-delivered">Delivered — Pahunch gaya</span>
                    <span class="badge badge-cancelled">Cancelled — Cancel</span>
                </div>
            </div>
        </div>

        <a href="{{ route('admin.orders') }}" class="btn btn-white" style="margin-top:12px;width:100%;justify-content:center">
            ← Wapas Orders
        </a>
    </div>

</div>
@endsection