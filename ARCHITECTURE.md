# Quiz System - Architecture Documentation

## Overview

The Quiz System is designed with extensibility, maintainability, and clarity as core principles. It uses a **Strategy Pattern** for question type handling, allowing new question types to be added without modifying existing code.

## Design Principles

### 1. Separation of Concerns
- **Models**: Data representation and relationships
- **Controllers**: Request handling and routing
- **Services**: Business logic (question type handling)
- **Views**: Presentation layer

### 2. DRY (Don't Repeat Yourself)
- Centralized question evaluation logic through QuestionHandlerManager
- Base handler class for common functionality
- Reusable view components

### 3. Extensibility
- New question types can be added without modifying existing code
- Service provider pattern for dependency injection
- Interface-based design for question handlers

### 4. Clarity
- Descriptive naming conventions
- Well-organized directory structure
- Clear relationship definitions in models

## Core Architecture

### 1. Question Type System (Strategy Pattern)

The question type system is the heart of the extensible architecture:

```
┌─────────────────────────────────────────┐
│    QuestionHandlerInterface             │
│  ┌─────────────────────────────────┐   │
│  │ + validate()                    │   │
│  │ + calculateMarks()              │   │
│  │ + getView()                     │   │
│  │ + getEditorView()               │   │
│  │ + prepareData()                 │   │
│  │ + processAnswer()               │   │
│  └─────────────────────────────────┘   │
└─────────────────────────────────────────┘
         ▲
         │ implements
         │
    ┌────┴─────────────────────┐
    │  BaseQuestionHandler      │
    │ (abstract base)           │
    └────┬─────────────────────┘
         ▲
         │ extends
         │
    ┌────┴────────────────────────────────┐
    │                                     │
┌───┴──────────┐  ┌──────────────┐  etc  │
│Binary        │  │SingleChoice  │       │
│Handler       │  │Handler       │       │
└──────────────┘  └──────────────┘       │
    ...                                  │
```

**Benefits:**
- Each handler is self-contained
- Encapsulates evaluation logic for its type
- Easy to test individual handlers
- New types can be added by extending BaseQuestionHandler

### 2. Database Schema

```
┌──────────────────────┐
│      QUIZZES         │
├──────────────────────┤
│ id (PK)              │
│ title                │
│ description          │
│ total_marks          │ (denormalized)
│ is_published         │
│ created_at           │
└──────────────────────┘
         │ 1
         │
         │ M
         ▼
┌──────────────────────┐
│     QUESTIONS        │
├──────────────────────┤
│ id (PK)              │
│ quiz_id (FK)         │
│ type                 │ (binary, single_choice, etc)
│ question_text        │
│ question_image       │
│ video_url            │
│ marks                │
│ order                │
│ is_required          │
└──────────────────────┘
         │ 1
         │
         │ M
         ▼
┌──────────────────────┐
│      OPTIONS         │
├──────────────────────┤
│ id (PK)              │
│ question_id (FK)     │
│ option_text          │
│ option_image         │
│ is_correct           │
│ order                │
└──────────────────────┘

┌──────────────────────┐
│     ATTEMPTS         │
├──────────────────────┤
│ id (PK)              │
│ quiz_id (FK)         │
│ user_identifier      │
│ started_at           │
│ submitted_at         │
│ total_score          │
│ is_submitted         │
└──────────────────────┘
         │ 1
         │
         │ M
         ▼
┌──────────────────────┐
│      ANSWERS         │
├──────────────────────┤
│ id (PK)              │
│ attempt_id (FK)      │
│ question_id (FK)     │
│ answer_value         │ (JSON for multiple choice)
│ marks_obtained       │
│ is_correct           │
└──────────────────────┘
```

**Design Decisions:**

1. **Separate Options Table**: Allows flexible option management (text, image, or both)
2. **Answer Storage**: Uses JSON encoding for multiple-choice answers
3. **Denormalized Marks**: total_marks on Quiz for quick access
4. **user_identifier**: String field for flexibility (email, name, or ID)

### 3. Request Flow

```
Browser Request
       │
       ▼
    Router
       │
       ▼
   Controller
       │
       ├─► Load Model from DB
       │
       ├─► For questions: Get QuestionHandler from QuestionHandlerManager
       │
       ├─► QuestionHandler processes answer
       │   ├─► Validates
       │   ├─► Evaluates correctness
       │   └─► Calculates marks
       │
       ├─► Save Answer to DB
       │
       └─► Return Response (JSON or View)
```

### 4. Key Service Classes

#### QuestionHandlerManager

```php
class QuestionHandlerManager
{
    protected $handlers = [];

    public function register($type, $handlerClass)
    public function getHandler($type): QuestionHandlerInterface
    public function getHandlers()
    public function getSupportedTypes()
}
```

**Responsibilities:**
- Registry for all question handlers
- Factory for creating handler instances
- Provides list of supported types

#### BaseQuestionHandler

```php
abstract class BaseQuestionHandler implements QuestionHandlerInterface
{
    public function validate($answer, $question): bool
    public function calculateMarks($answer, $question): int
    abstract protected function isAnswerCorrect($answer, $question): bool
    public function prepareData($question): array
    public function processAnswer($answer, $question): array
}
```

**Template Method Pattern:**
- `validate()` - checks if answer is not null/empty
- `calculateMarks()` - uses isAnswerCorrect() result
- `isAnswerCorrect()` - abstract method for each handler to implement
- `processAnswer()` - wraps answer with metadata

### 5. Evaluation Logic Flow

```
User Submits Answer
       │
       ▼
AttemptController::saveAnswer()
       │
       ├─► Find Question
       │
       ├─► Get Appropriate Handler
       │   (e.g., SingleChoiceQuestionHandler)
       │
       ├─► handler->validate($answer)
       │   └─ Returns: true/false
       │
       ├─► handler->processAnswer($answer)
       │   ├─ isAnswerCorrect() ─► Checks against marked answers
       │   └─ calculateMarks() ─► Returns 0 or full marks
       │
       ├─► Create/Update Answer record
       │   └─ Store: answer_value, is_correct, marks_obtained
       │
       └─► Return success response

Quiz Submission
       │
       ▼
AttemptController::submit()
       │
       ├─► Mark attempt as submitted
       │
       ├─► attempt->calculateScore()
       │   └─ SUM(answers.marks_obtained)
       │
       ├─► Save total_score
       │
       └─► Redirect to result page
```

### 6. Type-Specific Evaluation

#### Binary & Single Choice
```php
protected function isAnswerCorrect($answer, $question): bool
{
    $correctOption = $question->options()
        ->where('is_correct', true)
        ->first();
    return $answer === (string) $correctOption->id;
}
```

#### Multiple Choice
```php
protected function isAnswerCorrect($answer, $question): bool
{
    $userSelections = collect($answer)
        ->map(fn($id) => (string) $id)
        ->sort()->values()->toArray();
    
    $correctSelections = $question->options()
        ->where('is_correct', true)
        ->pluck('id')
        ->map(fn($id) => (string) $id)
        ->sort()->values()->toArray();
    
    return $userSelections === $correctSelections;
}
```

#### Number Input
```php
protected function isAnswerCorrect($answer, $question): bool
{
    $correctValue = (float) $correctOption->option_text;
    $userValue = (float) $answer;
    return abs($userValue - $correctValue) < 0.0001;
}
```

#### Text Input
```php
protected function isAnswerCorrect($answer, $question): bool
{
    return strtolower(trim($answer)) === 
           strtolower(trim($correctOption->option_text));
}
```

## Class Relationships

### Models

```
Quiz
├── has many Questions
├── has many Attempts
└── has many (through) Answers (via Attempts)

Question
├── belongs to Quiz
├── has many Options
└── has many Answers

Option
└── belongs to Question

Attempt
├── belongs to Quiz
└── has many Answers

Answer
├── belongs to Attempt
└── belongs to Question
```

### Controllers

```
QuizController
├── index() - List quizzes
├── create() - Show create form
├── store() - Save new quiz
├── edit() - Show edit form
├── update() - Update quiz
├── show() - Show quiz (for taking)
├── publish() - Publish quiz
└── destroy() - Delete quiz

QuestionController
├── create() - Show create form
├── store() - Save new question
├── edit() - Show edit form
├── update() - Update question
├── destroy() - Delete question
└── reorder() - Reorder questions

OptionController
├── store() - Add option
├── update() - Update option
└── destroy() - Delete option

AttemptController
├── start() - Start new attempt
├── show() - Display quiz for answering
├── saveAnswer() - AJAX save individual answer
├── submit() - Submit quiz
├── result() - Show results
└── list() - Show all attempts for quiz
```

## Adding a New Question Type

### Step 1: Create Handler Class

```php
<?php
// app/Services/QuestionHandlers/ShortAnswerHandler.php

namespace App\Services\QuestionHandlers;

class ShortAnswerHandler extends BaseQuestionHandler
{
    public function getView(): string
    {
        return 'questions.types.short-answer';
    }

    public function getEditorView(): string
    {
        return 'admin.questions.types.short-answer';
    }

    protected function isAnswerCorrect($answer, $question): bool
    {
        // Your evaluation logic here
        $correctAnswers = json_decode(
            $question->options()->where('is_correct', true)->first()->option_text,
            true
        );
        
        return in_array(strtolower(trim($answer)), $correctAnswers);
    }
}
```

### Step 2: Register in QuestionHandlerManager

```php
protected function registerDefaultHandlers()
{
    // ... existing handlers ...
    $this->register('short_answer', ShortAnswerHandler::class);
}
```

### Step 3: Create View Component

```blade
{{-- resources/views/questions/types/short-answer.blade.php --}}
<div class="form-group">
    <label for="answer_{{ $question->id }}" class="form-label">
        Enter your answer:
    </label>
    <textarea class="form-control"
              name="answer_{{ $question->id }}"
              id="answer_{{ $question->id }}"
              rows="4"
              placeholder="Your answer here"></textarea>
</div>
```

### Step 4: Update Database (if needed)

If your new type requires different storage, create a migration to extend the schema.

## Error Handling

### Validation Errors
- Form validation in controllers
- Model validation in requests
- Custom validation in handlers

### Exception Handling
- `QuestionHandlerException` - When handler not found
- Model exceptions - Database constraint violations
- HTTP exceptions - 404, 422, etc.

## Performance Considerations

1. **Query Optimization**
   - Eager loading relationships (`->with()`)
   - Indexing on frequently queried fields (type, is_submitted)
   - Caching quiz metadata

2. **File Storage**
   - Images stored in `storage/app/public`
   - Symlink to `public/storage`
   - Consider CDN for large deployments

3. **Database Indexing**
   - Quiz ID on questions
   - User identifier on attempts
   - Question ID on answers

## Testing Strategy

### Unit Tests
- QuestionHandler implementations
- Model relationships
- Scoring calculations

### Integration Tests
- Quiz creation workflow
- Question evaluation
- Attempt submission

### Manual Testing
- Quiz creation
- Question types rendering
- Answer saving
- Result calculation

## Security Considerations

1. **CSRF Protection** - VerifyCsrfToken middleware
2. **Input Validation** - All user inputs validated
3. **SQL Injection Prevention** - Eloquent ORM parameterized queries
4. **File Upload Security** - Accept only images, file size limits
5. **Session Security** - Encrypted sessions

## Scalability Notes

For production deployment:

1. **Database**
   - Use MySQL/PostgreSQL instead of SQLite
   - Add database caching layer (Redis)
   - Regular backups

2. **File Storage**
   - Use S3 or similar for production
   - CDN for faster delivery

3. **Caching**
   - Cache quiz data
   - Cache handler registry

4. **Load Balancing**
   - Horizontal scaling with multiple app servers
   - Session storage in Redis

## Future Enhancement Points

1. **Custom Scoring**
   - Weighted scoring
   - Partial credit for multiple choice
   - Curve grading

2. **Advanced Analytics**
   - Question difficulty analysis
   - Student performance tracking
   - Learning outcome mapping

3. **Question Banking**
   - Question reusability
   - Question versioning
   - Question statistics

4. **Assessment Features**
   - Randomization
   - Time limits
   - Question shuffling
   - Review mode

5. **Administrative Features**
   - Bulk question import (CSV/Excel)
   - Grade report generation
   - Student roster management
