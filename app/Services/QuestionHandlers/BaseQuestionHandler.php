<?php

namespace App\Services\QuestionHandlers;

abstract class BaseQuestionHandler implements QuestionHandlerInterface
{
    public function validate($answer, $question): bool
    {
        return $answer !== null && $answer !== '';
    }

    public function calculateMarks($answer, $question): int
    {
        return $this->validate($answer, $question) && $this->isAnswerCorrect($answer, $question)
            ? (int) $question->marks
            : 0;
    }

    abstract protected function isAnswerCorrect($answer, $question): bool;

    public function prepareData($question): array
    {
        return [
            'question' => $question,
        ];
    }

    public function processAnswer($answer, $question): array
    {
        return [
            'value' => $answer,
            'is_correct' => $this->isAnswerCorrect($answer, $question),
            'marks' => $this->calculateMarks($answer, $question),
        ];
    }
}
