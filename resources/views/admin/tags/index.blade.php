@extends('layouts.root')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Tags</h1>
    <a href="{{ route('admin.tags.create') }}" class="btn btn-primary">Add Tag</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tags as $tag)
        <tr>
            <td>{{ $tag->id }}</td>
            <td>{{ $tag->name }}</td>
            <td>
                <a href="{{ route('admin.tags.edit',$tag->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('admin.tags.destroy',$tag->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection