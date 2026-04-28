@extends('layouts.app')

@section('title', $quiz->title)

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="mb-2">{{ $quiz->title }}</h1>
                <p class="text-muted mb-3">{{ $quiz->description }}</p>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <p><i class="bi bi-question-circle"></i> <strong>{{ $quiz->questions->count() }}</strong> questions</p>
                    </div>
                    <div class="col-md-4">
                        <p><i class="bi bi-star"></i> <strong>{{ $quiz->getTotalMarks() }}</strong> marks</p>
                    </div>
                    <div class="col-md-4">
                        <p><i class="bi bi-info-circle"></i> <strong>No time limit</strong></p>
                    </div>
                </div>

                <form action="{{ route('attempts.start', $quiz) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="user_identifier" class="form-label">Your Name / Email <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('user_identifier') is-invalid @enderror" 
                               id="user_identifier" name="user_identifier" 
                               placeholder="Enter your name or email" required>
                        @error('user_identifier')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-play-circle"></i> Start Quiz
                    </button>
                    <a href="{{ route('quizzes.index') }}" class="btn btn-secondary btn-lg">
                        <i class="bi bi-x-lg"></i> Cancel
                    </a>
                </form>
            </div>
        </div>

        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> <strong>Instructions:</strong>
            <ul class="mb-0 mt-2">
                <li>Answer all questions to the best of your ability</li>
                <li>You can save your answers and return later</li>
                <li>Once submitted, your quiz cannot be changed</li>
                <li>Your score will be calculated automatically</li>
            </ul>
        </div>
    </div>
</div>
@endsection
