<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $questions = Question::with('category')->get();
        return view('admin.questions.index', compact('questions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.questions.create', compact('categories'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required',
            'question_text' => 'required',
            'answer' => 'required',
            'letters_count' => 'required|integer',
            'level' => 'required|integer',
            'image' => 'nullable|image'
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('questions', 'public');
        }

        Question::create([
            'category_id' => $request->category_id,
            'question_text' => $request->question_text,
            'hint' => $request->hint,
            'image' => $imagePath,
            'answer' => strtoupper($request->answer),
            'letters_count' => $request->letters_count,
            'level' => $request->level,
        ]);

        return redirect('/admin/questions')->with('success', 'Question created');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Question $question)
    {
        $categories = Category::all();
        return view('admin.questions.edit', compact('question', 'categories'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Question $question)
    {
        $request->validate([
            'category_id' => 'required',
            'question_text' => 'required',
            'answer' => 'required',
            'letters_count' => 'required|integer',
            'level' => 'required|integer',
            'image' => 'nullable|image'
        ]);

        $imagePath = $question->image;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('questions', 'public');
        }

        $question->update([
            'category_id' => $request->category_id,
            'question_text' => $request->question_text,
            'hint' => $request->hint,
            'image' => $imagePath,
            'answer' => strtoupper($request->answer),
            'letters_count' => $request->letters_count,
            'level' => $request->level,
        ]);

        return redirect('/admin/questions')->with('success', 'Question updated');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Question $question)
    {
        $question->delete();
        return redirect('/admin/questions')->with('success', 'Question deleted');
    }

}
