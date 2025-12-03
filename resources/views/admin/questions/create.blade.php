@extends('layouts.admin')
@section('title', 'Add Question')

@section('content')
<h3>Add Question</h3>

<form method="POST" action="/admin/questions" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Category</label>
        <select name="category_id" class="form-control">
            @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Question Text</label>
        <input type="text" name="question_text" class="form-control">
    </div>

    <div class="mb-3">
        <label>Hint</label>
        <input type="text" name="hint" class="form-control">
    </div>

    <div class="mb-3">
        <label>Image (optional)</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="mb-3">
        <label>Answer</label>
        <input type="text" name="answer" class="form-control">
    </div>

    <div class="mb-3">
        <label>Letters Count</label>
        <input type="number" name="letters_count" class="form-control">
    </div>

    <div class="mb-3">
        <label>Level</label>
        <input type="number" name="level" class="form-control" value="1">
    </div>

    <button class="btn btn-success">Save</button>
</form>
@endsection
