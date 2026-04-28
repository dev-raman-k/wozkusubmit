<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\Attempt;
use App\Models\Answer;
use Illuminate\Http\Request;

class AttemptController extends Controller
{
    public function start(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'user_identifier' => 'required|string|max:255',
        ]);

        $attempt = Attempt::create([
            'quiz_id' => $quiz->id,
            'user_identifier' => $validated['user_identifier'],
            'started_at' => now(),
        ]);

        return redirect()->route('attempts.show', $attempt);
    }

    public function show(Attempt $attempt)
    {
        $attempt->load('quiz.questions.options', 'answers');
        return view('attempts.show', compact('attempt'));
    }

    public function saveAnswer(Request $request, Attempt $attempt)
    {
        if ($attempt->is_submitted) {
            return response()->json(['error' => 'Quiz already submitted'], 400);
        }

        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer' => 'nullable',
        ]);

        $question = $attempt->quiz->questions()->findOrFail($validated['question_id']);
        $handler = $question->getQuestionHandler();

        if (!$handler->validate($validated['answer'], $question)) {
            return response()->json(['error' => 'Invalid answer'], 400);
        }

        $answerData = $handler->processAnswer($validated['answer'], $question);

        Answer::updateOrCreate(
            ['attempt_id' => $attempt->id, 'question_id' => $question->id],
            [
                'answer_value' => $answerData['value'],
                'is_correct' => $answerData['is_correct'],
                'marks_obtained' => $answerData['marks'],
            ]
        );

        return response()->json(['success' => true]);
    }

    public function submit(Request $request, Attempt $attempt)
    {
        if ($attempt->is_submitted) {
            return response()->json(['error' => 'Quiz already submitted'], 400);
        }

        $attempt->load('quiz.questions.options');
        $submittedAnswers = $request->input('answers', []);

        foreach ($attempt->quiz->questions as $question) {
            $answer = $submittedAnswers[$question->id] ?? null;
            $isEmpty = $answer === null || $answer === '' || (is_array($answer) && count($answer) === 0);

            if ($question->is_required && $isEmpty) {
                return back()
                    ->withErrors(['answers' => 'Please answer all required questions before submitting.'])
                    ->withInput();
            }

            if ($isEmpty) {
                continue;
            }

            $handler = $question->getQuestionHandler();

            if (!$handler->validate($answer, $question)) {
                return back()
                    ->withErrors(['answers' => 'One or more answers are invalid. Please review the quiz.'])
                    ->withInput();
            }

            $answerData = $handler->processAnswer($answer, $question);

            Answer::updateOrCreate(
                ['attempt_id' => $attempt->id, 'question_id' => $question->id],
                [
                    'answer_value' => $answerData['value'],
                    'is_correct' => $answerData['is_correct'],
                    'marks_obtained' => $answerData['marks'],
                ]
            );
        }

        $attempt->update([
            'is_submitted' => true,
            'submitted_at' => now(),
        ]);

        $attempt->calculateScore();

        return redirect()->route('attempts.result', $attempt);
    }

    public function result(Attempt $attempt)
    {
        $attempt->load('quiz.questions.options', 'answers.question');
        return view('attempts.result', compact('attempt'));
    }

    public function list(Quiz $quiz)
    {
        $attempts = $quiz->submittedAttempts()->orderBy('submitted_at', 'desc')->get();
        return view('attempts.list', compact('quiz', 'attempts'));
    }
}
