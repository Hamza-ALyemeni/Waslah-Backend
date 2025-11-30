@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
<h3>Categories</h3>

<a class="btn btn-primary mb-3" href="/admin/categories/create">Add Category</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    @foreach ($categories as $cat)
    <tr>
        <td>{{ $cat->id }}</td>
        <td>{{ $cat->name }}</td>
        <td>
            <a href="/admin/categories/{{ $cat->id }}/edit" class="btn btn-warning btn-sm">Edit</a>
            
            <form method="POST" action="/admin/categories/{{ $cat->id }}" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
