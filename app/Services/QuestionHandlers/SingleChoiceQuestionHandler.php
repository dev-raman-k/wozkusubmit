<?php

namespace App\Services\QuestionHandlers;

class SingleChoiceQuestionHandler extends BaseQuestionHandler
{
    public function getView(): string
    {
        return 'questions.types.single-choice';
    }

    public function getEditorView(): string
    {
        return 'questions.types.single-choice';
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
