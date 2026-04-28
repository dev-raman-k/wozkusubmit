<?php

namespace App\Services\QuestionHandlers;

class BinaryQuestionHandler extends BaseQuestionHandler
{
    public function getView(): string
    {
        return 'questions.types.binary';
    }

    public function getEditorView(): string
    {
        return 'questions.types.binary';
    }

    protected function isAnswerCorrect($answer, $question): bool
    {
        $correctOption = $question->options()->where('is_correct', true)->first();
        if (!$correctOption) {
            return false;
        }
        return $answer === (string) $correctOption->id;
    }
}
