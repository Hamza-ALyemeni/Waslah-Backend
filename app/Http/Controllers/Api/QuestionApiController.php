<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Question;

class QuestionApiController extends Controller
{
    // Get all questions
    public function all()
    {
        $questions = Question::select('id', 'question_text', 'hint', 'image', 'letters_count', 'level')
            ->orderBy('level')
            ->get();

        return response()->json([
            'status' => true,
            'count' => $questions->count(),
            'data' => $questions
        ]);
    }

    // Get questions by level
    public function byLevel($level)
    {
        $questions = Question::where('level', $level)
            ->select('id', 'question_text', 'hint', 'image', 'letters_count', 'level')
            ->get();

        return response()->json([
            'status' => true,
            'count' => $questions->count(),
            'data' => $questions
        ]);
    }

    // Get single question
    public function show($id)
    {
        $q = Question::select(
                'id',
                'question_text',
                'hint',
                'image',
                'answer',
                'letters_count',
                'level'
            )
            ->findOrFail($id);

        // Make image URL absolute
        if ($q->image) {
            $q->image = asset('storage/' . $q->image);
        }

        // Return letters separated
        $letters = mb_str_split($q->answer);

        return response()->json([
            'status' => true,
            'data' => $q,
            'letters' => $letters
        ]);
    }
}
