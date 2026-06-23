@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')

@section('content')
<div class="card">
    <form method="post" enctype="multipart/form-data" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if($category->exists) @method('put') @endif
        <div class="form-row"><label>Name</label><input name="name" value="{{ old('name', $category->name) }}" required></div>
        <div class="form-row"><label>Description</label><textarea name="description">{{ old('description', $category->description) }}</textarea></div>
        <div class="form-row"><label>Upload Image</label><input type="file" name="image_file" accept="image/*"></div>
        <div class="form-row"><label>Image URL</label><input name="image" value="{{ old('image', $category->image) }}"></div>
        @if($category->image)
            @php
                $categoryPreview = str_contains($category->image, 'placehold.co')
                    ? 'https://picsum.photos/seed/'.urlencode($category->slug ?: $category->name).'/600/400'
                    : (str_starts_with($category->image, 'http') ? $category->image : asset('storage/'.$category->image));
            @endphp
            <div class="form-row"><label>Current Image</label><div><img src="{{ $categoryPreview }}" alt="{{ $category->name }}" style="max-width:180px;border-radius:12px"></div></div>
        @endif
        <div class="form-row"><label><input type="checkbox" name="is_active" value="1" style="width:auto" @checked(old('is_active', $category->is_active ?? true))> Active</label></div>
        <button class="btn">Save</button>
        <a class="btn muted" href="{{ route('admin.categories.index') }}">Cancel</a>
    </form>
</div>
@endsection
