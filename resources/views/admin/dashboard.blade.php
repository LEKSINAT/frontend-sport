@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="grid">
    <div class="stat"><strong>{{ $categoryCount }}</strong><br>Categories</div>
    <div class="stat"><strong>{{ $productCount }}</strong><br>Products</div>
    <div class="stat"><strong>{{ $orderCount }}</strong><br>Orders</div>
    <div class="stat"><strong>{{ $userCount }}</strong><br>Customers</div>
    <div class="stat"><strong>${{ number_format($revenue, 2) }}</strong><br>Total Revenue</div>
</div>
<div class="card">
    <h2>Recent Orders</h2>
    <table>
        <thead><tr><th>ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
        @forelse($recentOrders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->user->name }}</td>
                <td>${{ number_format($order->total_amount, 2) }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->created_at->format('d M Y') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">No orders yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
