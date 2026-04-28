@extends('layouts.app')

@section('title', 'Quizzes')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h1><i class="bi bi-pencil-square"></i> Quizzes</h1>
    </div>
    <div class="col-md-4 text-end">
        <a href="{{ route('quizzes.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Create New Quiz
        </a>
    </div>
</div>

@if ($quizzes->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle"></i> No quizzes yet. <a href="{{ route('quizzes.create') }}">Create one now</a>
    </div>
@else
    <div class="row">
        @foreach ($quizzes as $quiz)
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $quiz->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($quiz->description, 100) }}</p>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-question-circle"></i> {{ $quiz->questions()->count() }} questions
                                | <i class="bi bi-star"></i> {{ $quiz->getTotalMarks() }} marks
                            </small>
                        </div>

                        <div class="mb-3">
                            @if ($quiz->is_published)
                                <span class="badge bg-success"><i class="bi bi-check-circle"></i> Published</span>
                            @else
                                <span class="badge bg-warning"><i class="bi bi-exclamation-circle"></i> Draft</span>
                            @endif
                        </div>

                        <div class="btn-group-vertical w-100" role="group">
                            <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i> Edit Quiz
                            </a>
                            @if ($quiz->is_published)
                                <a href="{{ route('attempts.list', $quiz) }}" class="btn btn-outline-info btn-sm">
                                    <i class="bi bi-graph-up"></i> View Attempts
                                </a>
                                <a href="{{ route('quizzes.show', $quiz) }}" class="btn btn-outline-success btn-sm">
                                    <i class="bi bi-play-circle"></i> Take Quiz
                                </a>
                            @else
                                <form action="{{ route('quizzes.publish', $quiz) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-success btn-sm w-100">
                                        <i class="bi bi-upload"></i> Publish
                                    </button>
                                </form>
                            @endif
                            <form action="{{ route('quizzes.destroy', $quiz) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
