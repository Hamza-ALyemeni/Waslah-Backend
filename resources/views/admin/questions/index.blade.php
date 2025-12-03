@extends('layouts.admin')
@section('title', 'Questions')

@section('content')
<h3>Questions</h3>

<a href="/admin/questions/create" class="btn btn-primary mb-3">Add Question</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Category</th>
        <th>Question</th>
        <th>Level</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>

    @foreach ($questions as $q)
    <tr>
        <td>{{ $q->id }}</td>
        <td>{{ $q->category->name }}</td>
        <td>{{ $q->question_text }}</td>
        <td>{{ $q->level }}</td>
        <td>
            @if($q->image)
            <img src="{{ asset('storage/'.$q->image) }}" width="60">
            @endif
        </td>
        <td>
            <a href="/admin/questions/{{ $q->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

            <form action="/admin/questions/{{ $q->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
