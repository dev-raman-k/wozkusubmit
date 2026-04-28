<?php

namespace App\Services\QuestionHandlers;

class TextInputQuestionHandler extends BaseQuestionHandler
{
    public function getView(): string
    {
        return 'questions.types.text-input';
    }

    public function getEditorView(): string
    {
        return 'questions.types.text-input';
    }

    protected function isAnswerCorrect($answer, $question): bool
    {
        // Text input uses the first option's text as the correct answer (case-insensitive)
        $correctOption = $question->options()
            ->where('is_correct', true)
            ->first();

        if (!$correctOption) {
            return false;
        }

        return strtolower(trim($answer)) === strtolower(trim($correctOption->option_text));
    }
}
