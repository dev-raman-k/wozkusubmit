# Quick Start Guide

Get the Quiz System up and running in 5 minutes!

## Prerequisites

- PHP 8.0+
- Composer
- Git (optional)

## Installation

### Option 1: Automated Setup (Recommended)

**Windows:**
```bash
setup.bat
```

**macOS/Linux:**
```bash
bash setup.sh
```

### Option 2: Manual Setup

```bash
# 1. Install dependencies
composer install

# 2. Copy environment file
cp .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Create database
touch database/database.sqlite

# 5. Run migrations
php artisan migrate

# 6. Create storage link
php artisan storage:link
```

## Start the Application

```bash
php artisan serve
```

Then open your browser to: **http://localhost:8000**

## First Steps

1. **Create a Quiz:**
   - Click "Create New Quiz" in the navbar
   - Enter title and description
   - Click "Create Quiz"

2. **Add Questions:**
   - Click "Add Question"
   - Choose question type
   - Add question text and options
   - Mark correct answer(s)
   - Click "Create Question"

3. **Publish the Quiz:**
   - Click "Publish Quiz" button
   - Quiz is now available for users

4. **Take the Quiz:**
   - Click on the published quiz
   - Enter your name/email
   - Click "Start Quiz"
   - Answer all questions
   - Submit and see results

## Question Types

| Type | Description | Use Case |
|------|-------------|----------|
| **Binary** | Yes/No or True/False | Simple true/false questions |
| **Single Choice** | Choose one from multiple options | Multiple choice with one answer |
| **Multiple Choice** | Choose all correct answers | Questions with multiple correct options |
| **Number Input** | User enters a number | Math problems, calculations |
| **Text Input** | User enters text | Short answer, exact match |

## File Uploads

- **Images:** JPEG, PNG, GIF (max 5MB)
- **Videos:** YouTube URLs supported

## Important Features

✅ **Auto-Save:** Answers saved automatically as you type  
✅ **Progress Tracking:** See how many questions you've answered  
✅ **Instant Results:** Score calculated immediately after submission  
✅ **Answer Review:** View your answers and correct ones after submission  
✅ **Admin Analytics:** View all attempts and statistics

## Troubleshooting

### "Command 'composer' not found"
→ Install Composer from https://getcomposer.org/

### "SQLSTATE: Unable to open database file"
```bash
touch database/database.sqlite
php artisan migrate
```

### "Storage directory not writable"
```bash
chmod -R 755 storage/
php artisan storage:link
```

### "Page not found / 404 errors"
→ Ensure you're accessing http://localhost:8000 (not just localhost)

## Common Commands

```bash
# Start development server
php artisan serve

# Run migrations
php artisan migrate

# Reset database (WARNING: deletes all data)
php artisan migrate:refresh

# Create storage link
php artisan storage:link

# Access database via command line
php artisan tinker
```

## Database

The system uses **SQLite** by default (zero configuration needed).

To use **MySQL** instead:
1. Update `.env` file:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=quiz_system
DB_USERNAME=root
DB_PASSWORD=your_password
```

2. Run migrations:
```bash
php artisan migrate
```

## Need Help?

- 📖 See **README.md** for full documentation
- 🏗️ See **ARCHITECTURE.md** for technical details
- 🤖 See **AI_USAGE.md** for development notes
- ⏱️ See **TIMELINE.md** for project estimation

## Next Steps

### For Quiz Creators:
- [ ] Create quizzes
- [ ] Add various question types
- [ ] Publish and share with users
- [ ] Monitor attempts and results

### For Users:
- [ ] Take published quizzes
- [ ] Review answers and scores
- [ ] Retake quizzes to improve

### For Developers:
- [ ] Customize styling (resources/views/layouts/app.blade.php)
- [ ] Add new question types (see ARCHITECTURE.md)
- [ ] Extend with authentication
- [ ] Deploy to production

---

**Happy quizzing! 🚀**
