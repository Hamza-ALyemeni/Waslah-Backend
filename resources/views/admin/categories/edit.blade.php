@extends('layouts.admin')
@section('title', 'Edit Category')

@section('content')
<h3>Edit Category</h3>

<form method="POST" action="/admin/categories/{{ $category->id }}">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" value="{{ $category->name }}">
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
