@extends('layouts.app')

@section('title', 'Edit Quiz: ' . $quiz->title)

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="bi bi-pencil"></i> {{ $quiz->title }}</h1>
            <div class="btn-group">
                @if (!$quiz->is_published)
                    <form action="{{ route('quizzes.publish', $quiz) }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-upload"></i> Publish Quiz
                        </button>
                    </form>
                @endif
                <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <form action="{{ route('quizzes.update', $quiz) }}" method="POST" class="mb-4">
            @csrf
            @method('PUT')

            <div class="card mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Quiz Title</label>
                        <input type="text" class="form-control @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $quiz->title) }}">
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description', $quiz->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <p class="text-muted">
                                <i class="bi bi-question-circle"></i> Total Questions: <strong>{{ $quiz->questions->count() }}</strong>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted">
                                <i class="bi bi-star"></i> Total Marks: <strong>{{ $quiz->getTotalMarks() }}</strong>
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted">
                                <i class="bi bi-check-circle"></i> Status: 
                                <strong>{{ $quiz->is_published ? 'Published' : 'Draft' }}</strong>
                            </p>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Save Changes
                    </button>
                </div>
            </div>
        </form>

        <div class="card">
            <div class="card-header bg-light">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-list-check"></i> Questions</h5>
                    <a href="{{ route('questions.create', $quiz) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-lg"></i> Add Question
                    </a>
                </div>
            </div>
            <div class="card-body">
                @if ($quiz->questions->isEmpty())
                    <p class="text-muted mb-0">No questions added yet. <a href="{{ route('questions.create', $quiz) }}">Add one</a></p>
                @else
                    <div class="list-group">
                        @foreach ($quiz->questions as $question)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <h6 class="mb-1">
                                            <span class="badge bg-info">{{ $question->type }}</span>
                                            {{ Str::limit($question->question_text, 80) }}
                                        </h6>
                                        <small class="text-muted">
                                            <i class="bi bi-star"></i> {{ $question->marks }} marks
                                            | <i class="bi bi-list"></i> {{ $question->options->count() }} options
                                        </small>
                                    </div>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('questions.edit', [$quiz, $question]) }}" class="btn btn-outline-primary">
                                            <i class="bi bi-pencil"></i> Edit
                                        </a>
                                        <form action="{{ route('questions.destroy', [$quiz, $question]) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Are you sure?')">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
