<?php

namespace App\Services\QuestionHandlers;

class NumberInputQuestionHandler extends BaseQuestionHandler
{
    public function getView(): string
    {
        return 'questions.types.number-input';
    }

    public function getEditorView(): string
    {
        return 'questions.types.number-input';
    }

    public function validate($answer, $question): bool
    {
        return is_numeric($answer) || (is_string($answer) && is_numeric(trim($answer)));
    }

    protected function isAnswerCorrect($answer, $question): bool
    {
        // Number input uses the first option's text as the correct answer
        $correctOption = $question->options()
            ->where('is_correct', true)
            ->first();

        if (!$correctOption) {
            return false;
        }

        $correctValue = (float) $correctOption->option_text;
        $userValue = (float) $answer;

        // Allow small tolerance for floating point comparison
        return abs($userValue - $correctValue) < 0.0001;
    }
}
