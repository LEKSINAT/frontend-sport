@extends('layouts.admin')

@section('title', 'Order #'.$order->id)

@section('content')
<div class="grid">
    <div class="card">
        <h2>Customer</h2>
        <p>{{ $order->shipping_name }}</p>
        <p>{{ $order->shipping_email }}</p>
        <p>{{ $order->shipping_phone }}</p>
        <p>{{ $order->shipping_address }}</p>
    </div>
    <div class="card">
        <h2>Status</h2>
        <form method="post" action="{{ route('admin.orders.update', $order) }}">
            @csrf @method('put')
            <select name="status">
                @foreach(['pending','processing','completed','cancelled'] as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <br><br><button class="btn">Update</button>
        </form>
    </div>
</div>
<div class="card">
    <h2>Items</h2>
    <table>
        <thead><tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr></thead>
        <tbody>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->product_name }}</td>
                <td>${{ number_format($item->price, 2) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>${{ number_format($item->price * $item->quantity, 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <h3>Total: ${{ number_format($order->total_amount, 2) }}</h3>
</div>
@endsection
