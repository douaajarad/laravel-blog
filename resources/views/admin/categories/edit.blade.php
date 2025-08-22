@extends('layouts.root')

@section('content')
<h1>Edit Category</h1>

<form action="{{ route('admin.categories.update', $category->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input type="text" name="name" class="form-control" id="name" value="{{ $category->name }}" required>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Category Image</label>
        <input type="file" name="image" class="form-control" id="image">
        <img src="{{ asset('storage/'.$category->image) }}" width="80" alt="{{ $category->name }}" class="mt-2">
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection