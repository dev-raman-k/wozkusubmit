<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use Illuminate\Http\Request;

class QuizController extends Controller
{
    public function index()
    {
        $quizzes = Quiz::all();
        return view('quizzes.index', compact('quizzes'));
    }

    public function create()
    {
        return view('quizzes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz = Quiz::create($validated);

        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Quiz created successfully');
    }

    public function edit(Quiz $quiz)
    {
        $quiz->load('questions.options');
        return view('quizzes.edit', compact('quiz'));
    }

    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $quiz->update($validated);

        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Quiz updated successfully');
    }

    public function show(Quiz $quiz)
    {
        $quiz->load('questions.options');
        return view('quizzes.show', compact('quiz'));
    }

    public function publish(Quiz $quiz)
    {
        $quiz->update(['is_published' => true]);
        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Quiz published successfully');
    }

    public function results(Quiz $quiz)
    {
        $attempts = $quiz->submittedAttempts()->with('answers.question')->get();
        return view('quizzes.results', compact('quiz', 'attempts'));
    }

    public function destroy(Quiz $quiz)
    {
        $quiz->delete();
        return redirect()->route('quizzes.index')->with('success', 'Quiz deleted successfully');
    }
}
