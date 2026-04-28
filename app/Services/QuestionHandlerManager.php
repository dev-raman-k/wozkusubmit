<?php

namespace App\Services;

use App\Services\QuestionHandlers\QuestionHandlerInterface;
use App\Services\QuestionHandlers\BinaryQuestionHandler;
use App\Services\QuestionHandlers\SingleChoiceQuestionHandler;
use App\Services\QuestionHandlers\MultipleChoiceQuestionHandler;
use App\Services\QuestionHandlers\NumberInputQuestionHandler;
use App\Services\QuestionHandlers\TextInputQuestionHandler;

class QuestionHandlerManager
{
    protected $handlers = [];

    public function __construct()
    {
        $this->registerDefaultHandlers();
    }

    protected function registerDefaultHandlers()
    {
        $this->register('binary', BinaryQuestionHandler::class);
        $this->register('single_choice', SingleChoiceQuestionHandler::class);
        $this->register('multiple_choice', MultipleChoiceQuestionHandler::class);
        $this->register('number_input', NumberInputQuestionHandler::class);
        $this->register('text_input', TextInputQuestionHandler::class);
    }

    public function register($type, $handlerClass)
    {
        if (!class_exists($handlerClass)) {
            throw new \Exception("Handler class {$handlerClass} does not exist");
        }
        $this->handlers[$type] = $handlerClass;
    }

    public function getHandler($type): QuestionHandlerInterface
    {
        if (!isset($this->handlers[$type])) {
            throw new \Exception("No handler registered for question type: {$type}");
        }

        $handlerClass = $this->handlers[$type];
        return app($handlerClass);
    }

    public function getHandlers()
    {
        return $this->handlers;
    }

    public function getSupportedTypes()
    {
        return array_keys($this->handlers);
    }
}
