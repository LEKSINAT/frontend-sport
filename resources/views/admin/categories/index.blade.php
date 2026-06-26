@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="card">
    <a class="btn" href="{{ route('admin.categories.create') }}">Add Category</a>
</div>
<div class="card">
    <table>
        <thead><tr><th>Name</th><th>Products</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->products()->count() }}</td>
                <td>{{ $category->is_active ? 'Active' : 'Hidden' }}</td>
                <td>
                    <a class="btn muted" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                    <form method="post" action="{{ route('admin.categories.destroy', $category) }}" style="display:inline">
                        @csrf @method('delete')
                        <button class="btn danger" onclick="return confirm('Delete this category?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
    {{ $categories->links() }}
</div>
@endsection
