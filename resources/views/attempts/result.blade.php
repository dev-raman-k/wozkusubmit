@extends('layouts.app')

@section('title', 'Quiz Results: ' . $attempt->quiz->title)

@section('css')
<style>
    .result-summary {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: white;
        border-radius: 12px;
        padding: 2rem;
        text-align: center;
    }
    
    .score-large {
        font-size: 4rem;
        font-weight: bold;
    }
    
    .answer-item {
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e5e7eb;
    }
    
    .answer-item:last-child {
        border-bottom: none;
    }
    
    .correct-answer {
        color: #10b981;
    }
    
    .incorrect-answer {
        color: #ef4444;
    }
    
    .unanswered {
        color: #f59e0b;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="result-summary mb-4">
            <h2>Quiz Completed!</h2>
            <div class="score-large mb-3">{{ $attempt->total_score }}/{{ $attempt->quiz->getTotalMarks() }}</div>
            <p class="mb-0">
                <strong>Percentage: {{ round(($attempt->total_score / max(1, $attempt->quiz->getTotalMarks())) * 100) }}%</strong>
            </p>
            <p class="mb-0 mt-2">
                <small>Submitted on {{ $attempt->submitted_at->format('M d, Y \a\t h:i A') }}</small>
            </p>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title"><i class="bi bi-info-circle"></i> Summary</h5>
                <div class="row">
                    <div class="col-md-4">
                        <p><strong>Total Questions:</strong> {{ $attempt->quiz->questions->count() }}</p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Correct Answers:</strong> <span class="correct-answer">{{ $attempt->answers->where('is_correct', true)->count() }}</span></p>
                    </div>
                    <div class="col-md-4">
                        <p><strong>Incorrect Answers:</strong> <span class="incorrect-answer">{{ $attempt->answers->where('is_correct', false)->count() }}</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0"><i class="bi bi-list-check"></i> Answer Review</h5>
            </div>
            <div class="card-body">
                @forelse ($attempt->quiz->questions as $index => $question)
                    @php
                        $userAnswer = $attempt->answers->where('question_id', $question->id)->first();
                    @endphp
                    <div class="answer-item">
                        <h6 class="mb-2">
                            <span class="badge" style="background-color: {{ $userAnswer && $userAnswer->is_correct ? '#10b981' : '#ef4444' }};">
                                Q{{ $index + 1 }}
                            </span>
                            @if ($userAnswer && $userAnswer->is_correct)
                                <span class="correct-answer"><i class="bi bi-check-circle"></i> Correct</span>
                            @elseif ($userAnswer)
                                <span class="incorrect-answer"><i class="bi bi-x-circle"></i> Incorrect</span>
                            @else
                                <span class="unanswered"><i class="bi bi-question-circle"></i> Not Answered</span>
                            @endif
                            <span class="badge bg-warning">{{ $userAnswer->marks_obtained ?? 0 }}/{{ $question->marks }} marks</span>
                        </h6>

                        <p class="mb-2"><strong>Question:</strong> {{ $question->question_text }}</p>

                        @if ($userAnswer)
                            <p class="mb-2">
                                <strong>Your Answer:</strong>
                                @php
                                    $value = $userAnswer->answer_value;
                                    $decoded = json_decode($value, true);
                                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                                        $selectedOptions = $question->options()->whereIn('id', $decoded)->get();
                                        echo e($selectedOptions->pluck('option_text')->join(', '));
                                    } else {
                                        $option = $question->options()->find($value);
                                        echo e($option ? $option->option_text : $value);
                                    }
                                @endphp
                            </p>
                        @else
                            <p class="mb-2 unanswered"><strong>Your Answer:</strong> <em>No answer provided</em></p>
                        @endif

                        <p class="mb-0">
                            <strong>Correct Answer:</strong>
                            @php
                                $correctOptions = $question->options()->where('is_correct', true)->get();
                            @endphp
                            @forelse ($correctOptions as $option)
                                <span class="badge bg-success">{{ $option->option_text }}</span>
                            @empty
                                <em>Not specified</em>
                            @endforelse
                        </p>
                    </div>
                @empty
                    <p class="text-muted mb-0">No questions in this quiz</p>
                @endforelse
            </div>
        </div>

        <div class="mt-4 mb-4">
            <a href="{{ route('quizzes.index') }}" class="btn btn-lg btn-primary">
                <i class="bi bi-arrow-left"></i> Back to Quizzes
            </a>
            <a href="{{ route('quizzes.show', $attempt->quiz) }}" class="btn btn-lg btn-secondary">
                <i class="bi bi-arrow-clockwise"></i> Retake Quiz
            </a>
        </div>
    </div>
</div>
@endsection
