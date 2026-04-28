<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function create(Quiz $quiz)
    {
        $questionTypes = app('QuestionHandler')->getSupportedTypes();
        return view('questions.create', compact('quiz', 'questionTypes'));
    }

    public function store(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'type' => 'required|in:binary,single_choice,multiple_choice,number_input,text_input',
            'question_text' => 'required|string',
            'question_image' => 'nullable|image|max:5120',
            'video_url' => 'nullable|url',
            'marks' => 'required|integer|min:1',
            'is_required' => 'boolean',
        ]);

        $order = $quiz->questions()->max('order') + 1;
        $validated['order'] = $order;
        $validated['quiz_id'] = $quiz->id;
        $validated['is_required'] = $request->boolean('is_required');

        // Handle image upload
        if ($request->hasFile('question_image')) {
            $path = $request->file('question_image')->store('questions', 'public');
            $validated['question_image'] = $path;
        }

        $question = Question::create($validated);

        return redirect()->route('questions.edit', [$quiz, $question])->with('success', 'Question created successfully');
    }

    public function edit(Quiz $quiz, Question $question)
    {
        abort_unless($question->quiz_id === $quiz->id, 404);

        $questionTypes = app('QuestionHandler')->getSupportedTypes();
        return view('questions.edit', compact('question', 'quiz', 'questionTypes'));
    }

    public function update(Request $request, Quiz $quiz, Question $question)
    {
        abort_unless($question->quiz_id === $quiz->id, 404);

        $validated = $request->validate([
            'question_text' => 'required|string',
            'question_image' => 'nullable|image|max:5120',
            'video_url' => 'nullable|url',
            'marks' => 'required|integer|min:1',
            'is_required' => 'boolean',
        ]);

        $validated['is_required'] = $request->boolean('is_required');

        // Handle image upload
        if ($request->hasFile('question_image')) {
            $path = $request->file('question_image')->store('questions', 'public');
            $validated['question_image'] = $path;
        }

        $question->update($validated);

        return redirect()->route('questions.edit', [$quiz, $question])->with('success', 'Question updated successfully');
    }

    public function destroy(Quiz $quiz, Question $question)
    {
        abort_unless($question->quiz_id === $quiz->id, 404);

        $question->delete();
        return redirect()->route('quizzes.edit', $quiz)->with('success', 'Question deleted successfully');
    }

    public function reorder(Request $request, Quiz $quiz)
    {
        $order = $request->input('order', []);

        foreach ($order as $index => $questionId) {
            Question::where('id', $questionId)->where('quiz_id', $quiz->id)->update(['order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
