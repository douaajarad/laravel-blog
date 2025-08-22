@extends('layouts.root')

@section('content')
<h1>Add New Tag</h1>

<form action="{{ route('admin.tags.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Tag Name</label>
        <input type="text" name="name" class="form-control" id="name" required>
    </div>
    <button type="submit" class="btn btn-success">Create</button>
    <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection