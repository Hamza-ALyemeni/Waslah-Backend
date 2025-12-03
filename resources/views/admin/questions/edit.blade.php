@extends('layouts.admin')
@section('title', 'Edit Question')

@section('content')
<h3>Edit Question</h3>

<form method="POST" action="/admin/questions/{{ $question->id }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control">
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}" {{ $question->category_id == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Question Text</label>
        <input type="text" name="question_text" value="{{ $question->question_text }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Hint</label>
        <input type="text" name="hint" value="{{ $question->hint }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Image (optional)</label>
        <input type="file" name="image" class="form-control">
        
        @if($question->image)
            <img src="{{ asset('storage/'.$question->image) }}" width="80" class="mt-2">
        @endif
    </div>

    <div class="mb-3">
        <label>Answer</label>
        <input type="text" name="answer" value="{{ $question->answer }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Letters Count</label>
        <input type="number" name="letters_count" value="{{ $question->letters_count }}" class="form-control">
    </div>

    <div class="mb-3">
        <label>Level</label>
        <input type="number" name="level" value="{{ $question->level }}" class="form-control">
    </div>

    <button class="btn btn-primary">Update</button>
</form>
@endsection
