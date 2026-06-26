@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Add Product')

@section('content')
<div class="card">
    <form method="post" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if($product->exists) @method('put') @endif
        <div class="form-row">
            <label>Category</label>
            <select name="category_id" required>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-row"><label>Name</label><input name="name" value="{{ old('name', $product->name) }}" required></div>
        <div class="form-row"><label>Description</label><textarea name="description">{{ old('description', $product->description) }}</textarea></div>
        <div class="grid">
            <div class="form-row"><label>Price</label><input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" required></div>
            <div class="form-row"><label>Stock</label><input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" required></div>
        </div>
        <div class="form-row"><label>Upload Image</label><input type="file" name="image_file" accept="image/*"></div>
        <div class="form-row"><label>Image URL</label><input name="image" value="{{ old('image', $product->image) }}"></div>
        @if($product->image)
            @php
                $productPreview = str_contains($product->image, 'placehold.co')
                    ? 'https://picsum.photos/seed/'.urlencode($product->slug ?: $product->name).'/600/400'
                    : (str_starts_with($product->image, 'http') ? $product->image : asset('storage/'.$product->image));
            @endphp
            <div class="form-row"><label>Current Image</label><div><img src="{{ $productPreview }}" alt="{{ $product->name }}" style="max-width:180px;border-radius:12px"></div></div>
        @endif
        <div class="form-row"><label><input type="checkbox" name="is_active" value="1" style="width:auto" @checked(old('is_active', $product->is_active ?? true))> Active</label></div>
        <button class="btn">Save</button>
        <a class="btn muted" href="{{ route('admin.products.index') }}">Cancel</a>
    </form>
</div>
@endsection
