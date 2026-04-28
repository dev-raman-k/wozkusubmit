<?php

namespace App\Services\QuestionHandlers;

class MultipleChoiceQuestionHandler extends BaseQuestionHandler
{
    public function getView(): string
    {
        return 'questions.types.multiple-choice';
    }

    public function getEditorView(): string
    {
        return 'questions.types.multiple-choice';
    }

    public function validate($answer, $question): bool
    {
        if (!is_array($answer)) {
            return false;
        }
        return count($answer) > 0;
    }

    protected function isAnswerCorrect($answer, $question): bool
    {
        if (!is_array($answer)) {
            return false;
        }

        $correctOptions = $question->options()
            ->where('is_correct', true)
            ->pluck('id')
            ->map(fn($id) => (string) $id)
            ->sort()
            ->values()
            ->toArray();

        $userAnswer = collect($answer)->map(fn($id) => (string) $id)->sort()->values()->toArray();

        return $userAnswer === $correctOptions;
    }

    public function processAnswer($answer, $question): array
    {
        return [
            'value' => json_encode($answer),
            'is_correct' => $this->isAnswerCorrect($answer, $question),
            'marks' => $this->calculateMarks($answer, $question),
        ];
    }
}
