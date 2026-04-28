<?php

namespace App\Services\QuestionHandlers;

interface QuestionHandlerInterface
{
    /**
     * Validate the answer
     */
    public function validate($answer, $question): bool;

    /**
     * Calculate marks for the answer
     */
    public function calculateMarks($answer, $question): int;

    /**
     * Get the view for the question
     */
    public function getView(): string;

    /**
     * Get the editor view for the question
     */
    public function getEditorView(): string;

    /**
     * Prepare data for view
     */
    public function prepareData($question): array;

    /**
     * Process the submitted answer
     */
    public function processAnswer($answer, $question): array;
}
