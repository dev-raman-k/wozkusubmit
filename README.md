# Quiz System - Laravel

A flexible, extensible quiz system built with Laravel that supports multiple question types, media uploads, and comprehensive evaluation logic.

## Features

- ✅ **Multiple Question Types**: Binary (Yes/No), Single Choice, Multiple Choice, Number Input, Text Input
- ✅ **Rich Question Editor**: HTML/Markdown support, image uploads, video URLs
- ✅ **Media Support**: Images and videos in questions and options
- ✅ **Flexible Options**: Text, image, or combined text+image options
- ✅ **Quiz Attempts**: Users can take quizzes and track progress
- ✅ **Auto-evaluation**: Instant score calculation based on correct answers
- ✅ **Result Analytics**: View detailed results and attempt history
- ✅ **Extensible Architecture**: Easy to add new question types
- ✅ **No Authentication Required**: Simple user identification by name/email

## Requirements

- PHP 8.0 or higher
- Composer
- SQLite (default) or MySQL
- Node.js (optional, for frontend assets)

## Installation

### 1. Clone or Extract the Project

```bash
cd wozkuSubmit
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Create Environment File

```bash
cp .env.example .env
# or use the provided .env file
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Create Database

For SQLite (default):
```bash
touch database/database.sqlite
```

For MySQL, update `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. Create Storage Link

```bash
php artisan storage:link
```

### 8. Start Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

## Usage

### Creating a Quiz

1. Navigate to "Quizzes" → "Create New Quiz"
2. Enter quiz title and description
3. Click "Create Quiz"
4. Add questions from the quiz edit page

### Adding Questions

1. Go to quiz edit page → "Add Question"
2. Select question type
3. Enter question text
4. (Optional) Upload image or add video URL
5. Set marks for the question
6. Add options for the question
7. Mark correct answer(s)

### Question Types

#### Binary Questions
- Yes/No or True/False format
- Single correct answer
- Default marks: 1

#### Single Choice
- Multiple options, one correct
- Radio button selection
- Partial credit not supported

#### Multiple Choice
- Multiple options, multiple correct answers
- Checkbox selection
- All correct answers must be selected

#### Number Input
- User enters a numerical value
- Compared with tolerance (0.0001)
- Useful for math and calculations

#### Text Input
- User enters text response
- Case-insensitive comparison
- Exact match with marked answer

### Publishing a Quiz

1. Go to quiz edit page
2. Click "Publish Quiz"
3. Quiz becomes available for users to take

### Taking a Quiz

1. Click on published quiz
2. Enter your name/email
3. Click "Start Quiz"
4. Answer all questions
5. Click "Submit Quiz" to finish
6. View results immediately

### Viewing Results

- **For Quiz Creators**: Go to "View Attempts" to see all submissions
- **For Quiz Takers**: Results shown immediately after submission

## Architecture

### Database Schema

#### Quizzes Table
- Stores quiz metadata (title, description, status)
- Links to questions through one-to-many relationship

#### Questions Table
- Stores individual questions
- Includes: type, text, image, video URL, marks, order
- Links to options through one-to-many relationship

#### Options Table
- Stores answer options for each question
- Includes: text, image, is_correct flag, order

#### Attempts Table
- Stores quiz attempt sessions
- Tracks: user_identifier, started_at, submitted_at, total_score, is_submitted
- Links to answers through one-to-many relationship

#### Answers Table
- Stores user responses to individual questions
- Includes: answer_value, marks_obtained, is_correct flag
- Unique constraint on (attempt_id, question_id)

### Extensible Question Type System

The system uses a **Strategy Pattern** for question type handling:

```
QuestionHandlerInterface
├── BaseQuestionHandler (abstract base class)
├── BinaryQuestionHandler
├── SingleChoiceQuestionHandler
├── MultipleChoiceQuestionHandler
├── NumberInputQuestionHandler
└── TextInputQuestionHandler
```

#### Adding a New Question Type

1. Create a new handler class in `app/Services/QuestionHandlers/`:

```php
<?php
namespace App\Services\QuestionHandlers;

class CustomQuestionHandler extends BaseQuestionHandler
{
    public function getView(): string
    {
        return 'questions.types.custom';
    }

    protected function isAnswerCorrect($answer, $question): bool
    {
        // Your logic here
    }
}
```

2. Register in `QuestionHandlerManager`:

```php
$this->register('custom_type', CustomQuestionHandler::class);
```

3. Add a Blade view for rendering the question

The architecture ensures:
- ✅ No hardcoded logic for each type
- ✅ Easy to add new types without modifying existing code
- ✅ Centralized evaluation logic
- ✅ Consistent interface across all types

### Key Service Classes

- **QuestionHandlerManager**: Central registry for question type handlers
- **QuestionHandlerServiceProvider**: Service provider for dependency injection

## File Structure

```
quiz-system/
├── app/
│   ├── Http/
│   │   ├── Controllers/         # Request handlers
│   │   └── Middleware/          # HTTP middleware
│   ├── Models/                  # Database models
│   ├── Services/
│   │   └── QuestionHandlers/    # Extensible question type system
│   ├── Providers/               # Service providers
│   ├── Exceptions/              # Exception handlers
│   └── Console/                 # Artisan commands
├── bootstrap/
│   └── app.php                  # Application bootstrap
├── config/
│   ├── app.php                  # Application config
│   ├── database.php             # Database config
│   └── filesystems.php          # Storage config
├── database/
│   ├── migrations/              # Database migrations
│   └── database.sqlite          # SQLite database
├── public/
│   └── index.php                # Application entry point
├── resources/
│   └── views/                   # Blade templates
│       ├── layouts/             # Layout templates
│       ├── quizzes/             # Quiz views
│       ├── questions/           # Question views
│       ├── attempts/            # Attempt views
│       └── questions/types/     # Question type components
├── routes/
│   └── web.php                  # Web routes
├── storage/                     # File storage
├── .env                         # Environment variables
├── artisan                      # Artisan CLI
├── composer.json                # PHP dependencies
└── README.md                    # This file
```

## Evaluation Logic

### Scoring System

1. **Binary & Single Choice**: Full marks if correct, 0 if incorrect
2. **Multiple Choice**: Full marks only if ALL correct options are selected and NO incorrect options
3. **Number Input**: Floating-point tolerance of 0.0001
4. **Text Input**: Case-insensitive exact match

### Total Score Calculation

- Each question has a configurable marks value (default: 1)
- Answer's marks_obtained = (question.marks if correct) OR 0
- Attempt's total_score = SUM(all answers' marks_obtained)

### Result Display

After submission, users see:
- Total score and percentage
- Individual question results (correct/incorrect)
- Detailed answer review
- Comparison with correct answers

## API Routes

### Quiz Management
- `GET /quizzes` - List all quizzes
- `POST /quizzes` - Create new quiz
- `GET /quizzes/{id}/edit` - Edit quiz
- `PUT /quizzes/{id}` - Update quiz
- `POST /quizzes/{id}/publish` - Publish quiz
- `DELETE /quizzes/{id}` - Delete quiz

### Question Management
- `POST /quizzes/{quiz}/questions` - Create question
- `PUT /questions/{id}` - Update question
- `DELETE /questions/{id}` - Delete question

### Quiz Attempts
- `POST /quizzes/{quiz}/attempt/start` - Start attempt
- `GET /attempts/{id}` - View attempt
- `POST /attempts/{id}/answer` - Save answer
- `POST /attempts/{id}/submit` - Submit quiz
- `GET /attempts/{id}/result` - View results

## Limitations & Considerations

1. **No authentication**: Uses email/name for identification
2. **No time limit**: Questions can be answered at any pace
3. **No question shuffling**: Questions appear in order
4. **Basic HTML support**: Limited to simple formatting in question text
5. **Single session**: Users cannot resume interrupted attempts

## Troubleshooting

### Database Error: "database file does not exist"
```bash
touch database/database.sqlite
php artisan migrate
```

### Storage Permission Error
```bash
php artisan storage:link
chmod -R 755 storage/
```

### Missing Dependencies
```bash
composer install
```

### Queue Issues
Ensure `QUEUE_DRIVER=sync` in `.env` for synchronous processing.

## Future Enhancements

- [ ] User authentication and accounts
- [ ] Question shuffling and randomization
- [ ] Time-limited quizzes
- [ ] Question groups/categories
- [ ] Quiz templates
- [ ] Analytics dashboard
- [ ] Export results to CSV/PDF
- [ ] Question bank with reusability
- [ ] Scheduled quiz availability
- [ ] Question difficulty ratings
- [ ] Review mode after submission
- [ ] Partial credit for multiple choice

## License

MIT License - See LICENSE file for details

## Support

For issues or questions about the Quiz System, please refer to the ARCHITECTURE.md and AI_USAGE.md files for detailed technical documentation.
