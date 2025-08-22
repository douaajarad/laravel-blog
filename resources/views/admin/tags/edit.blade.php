@extends('layouts.root')

@section('content')
<h1>Edit Tag</h1>

<form action="{{ route('admin.tags.update', $tag->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Tag Name</label>
        <input type="text" name="name" class="form-control" id="name" value="{{ $tag->name }}" required>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('admin.tags.index') }}" class="btn btn-secondary">Back</a>
</form>
@endsection