<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Option;
use Illuminate\Http\Request;

class OptionController extends Controller
{
    public function store(Request $request, Question $question)
    {
        $validated = $request->validate([
            'option_text' => 'nullable|string',
            'option_image' => 'nullable|image|max:5120',
            'is_correct' => 'boolean',
        ]);

        if (!$request->filled('option_text') && !$request->hasFile('option_image')) {
            return back()->withErrors(['option_text' => 'Provide option text, an image, or both.'])->withInput();
        }

        $order = $question->options()->max('order') + 1;
        $validated['order'] = $order;
        $validated['question_id'] = $question->id;
        $validated['is_correct'] = $request->boolean('is_correct');

        // Handle image upload
        if ($request->hasFile('option_image')) {
            $path = $request->file('option_image')->store('options', 'public');
            $validated['option_image'] = $path;
        }

        if ($validated['is_correct'] && $question->type !== 'multiple_choice') {
            $question->options()->update(['is_correct' => false]);
        }

        Option::create($validated);

        return redirect()->route('questions.edit', [$question->quiz, $question])->with('success', 'Option added successfully');
    }

    public function update(Request $request, Question $question, Option $option)
    {
        abort_unless($option->question_id === $question->id, 404);

        $validated = $request->validate([
            'option_text' => 'nullable|string',
            'option_image' => 'nullable|image|max:5120',
            'is_correct' => 'boolean',
        ]);

        if (!$request->filled('option_text') && !$request->hasFile('option_image') && !$option->option_image) {
            return back()->withErrors(['option_text' => 'Provide option text, an image, or both.'])->withInput();
        }

        $validated['is_correct'] = $request->boolean('is_correct');

        // Handle image upload
        if ($request->hasFile('option_image')) {
            $path = $request->file('option_image')->store('options', 'public');
            $validated['option_image'] = $path;
        }

        if ($validated['is_correct'] && $question->type !== 'multiple_choice') {
            $question->options()->whereKeyNot($option->id)->update(['is_correct' => false]);
        }

        $option->update($validated);

        return redirect()->route('questions.edit', [$question->quiz, $question])->with('success', 'Option updated successfully');
    }

    public function destroy(Question $question, Option $option)
    {
        abort_unless($option->question_id === $question->id, 404);

        $option->delete();
        return redirect()->route('questions.edit', [$question->quiz, $question])->with('success', 'Option deleted successfully');
    }
}
