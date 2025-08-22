@extends('layouts.root')

@section('content')
<h1>Add New Category</h1>

<form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Category Name</label>
        <input type="text" name="name" class="form-control" id="name" required>
    </div>
    <div class="mb-3">
        <label for="image" class="form-label">Category Image</label>
        <input type="file" name="image" class="form-control" id="image" required>
    </div>
    <button type="submit" class="btn btn-success">Create</button>
    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection