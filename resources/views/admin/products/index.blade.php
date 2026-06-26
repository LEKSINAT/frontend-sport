@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="card">
    <a class="btn" href="{{ route('admin.products.create') }}">Add Product</a>
</div>
<div class="card">
    <table>
        <thead><tr><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($products as $product)
            <tr>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category->name }}</td>
                <td>${{ number_format($product->price, 2) }}</td>
                <td>{{ $product->stock }}</td>
                <td>{{ $product->is_active ? 'Active' : 'Hidden' }}</td>
                <td>
                    <a class="btn muted" href="{{ route('admin.products.edit', $product) }}">Edit</a>
                    <form method="post" action="{{ route('admin.products.destroy', $product) }}" style="display:inline">
                        @csrf @method('delete')
                        <button class="btn danger" onclick="return confirm('Delete this product?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
</div>
@endsection
