@extends('layouts.app')

@section('title', 'Attempt: ' . $attempt->quiz->title)

@section('css')
<style>
    .question-card {
        margin-bottom: 2rem;
        page-break-inside: avoid;
    }
    
    .progress-indicator {
        position: sticky;
        top: 70px;
        background: white;
        padding: 1rem;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        z-index: 10;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-9">
        <form id="quizForm" action="{{ route('attempts.submit', $attempt) }}" method="POST" class="mb-4">
            @csrf
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <h3 class="mb-0">{{ $attempt->quiz->title }}</h3>
                    <p class="text-muted mb-0">
                        <i class="bi bi-person"></i> {{ $attempt->user_identifier }} | 
                        <i class="bi bi-clock"></i> Started: {{ $attempt->started_at->diffForHumans() }}
                    </p>
                </div>
            </div>

            @foreach ($attempt->quiz->questions as $index => $question)
                <div class="card question-card">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <span class="badge bg-primary">Q{{ $index + 1 }}/{{ $attempt->quiz->questions->count() }}</span>
                            </h5>
                            <span class="badge bg-warning">{{ $question->marks }} mark{{ $question->marks > 1 ? 's' : '' }}</span>
                        </div>
                    </div>

                    <div class="card-body">
                        {{-- Question Text --}}
                        @if ($question->question_text)
                            <p class="lead">{!! $question->question_text !!}</p>
                        @endif

                        {{-- Question Image --}}
                        @if ($question->question_image)
                            <div class="mb-3">
                                <img src="{{ asset('storage/' . $question->question_image) }}" 
                                     alt="Question image" style="max-width: 100%; max-height: 300px;">
                            </div>
                        @endif

                        {{-- Video URL --}}
                        @if ($question->video_url)
                            <div class="mb-3 embed-responsive embed-responsive-16by9">
                                @if (str_contains($question->video_url, 'youtube.com') || str_contains($question->video_url, 'youtu.be'))
                                    @php
                                        $videoId = null;
                                        if (preg_match('/youtube\.com.*[?&]v=([^&]+)/', $question->video_url, $m)) {
                                            $videoId = $m[1];
                                        } elseif (preg_match('/youtu\.be\/([^?]+)/', $question->video_url, $m)) {
                                            $videoId = $m[1];
                                        }
                                    @endphp
                                    @if ($videoId)
                                        <iframe style="width: 100%; height: 315px;" 
                                                src="https://www.youtube.com/embed/{{ $videoId }}" 
                                                frameborder="0" allowfullscreen></iframe>
                                    @endif
                                @endif
                            </div>
                        @endif

                        {{-- Question Options Based on Type --}}
                        <div class="mt-4" id="question-{{ $question->id }}">
                            @include('questions.types.' . str_replace('_', '-', $question->type), [
                                'question' => $question,
                                'attempt' => $attempt,
                            ])
                        </div>
                    </div>
                </div>
            @endforeach

            <div class="card">
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-lg btn-success" id="submitBtn">
                            <i class="bi bi-check-circle"></i> Submit Quiz
                        </button>
                        <a href="{{ route('quizzes.index') }}" class="btn btn-lg btn-secondary">
                            <i class="bi bi-x-lg"></i> Exit
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div class="col-md-3">
        <div class="progress-indicator">
            <h6><i class="bi bi-list-check"></i> Progress</h6>
            <div id="answerProgress" class="mb-3"></div>
            <button type="button" class="btn btn-sm btn-primary w-100" data-bs-toggle="modal" data-bs-target="#navigationModal">
                <i class="bi bi-list"></i> Navigation
            </button>
        </div>
    </div>
</div>

<!-- Submit Confirmation Modal -->
<div class="modal fade" id="submitModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Submit Quiz</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to submit the quiz? Once submitted, you cannot make any changes.</p>
                <div id="unansweredWarning" class="alert alert-warning" style="display: none;">
                    <strong>Warning:</strong> You have not answered all questions.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="quizForm" class="btn btn-success">Submit Quiz</button>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Modal -->
<div class="modal fade" id="navigationModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Questions Navigation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row" id="questionNav"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('js')
<script>
const totalQuestions = {{ $attempt->quiz->questions->count() }};
const questionIds = @json($attempt->quiz->questions->pluck('id')->values());

document.addEventListener('DOMContentLoaded', function() {
    updateProgress();
    setupQuestionNavigation();
});

document.querySelectorAll('input, select, textarea').forEach(el => {
    el.addEventListener('change', updateProgress);
    el.addEventListener('input', updateProgress);
});

function getAnsweredQuestions() {
    return questionIds.filter(questionId => {
        const questionDiv = document.getElementById(`question-${questionId}`);
        const checkedInput = questionDiv.querySelector('input[type="radio"]:checked, input[type="checkbox"]:checked');
        const textInput = questionDiv.querySelector('input[type="text"], input[type="number"]');

        return Boolean(checkedInput || (textInput && textInput.value.trim() !== ''));
    });
}

function updateProgress() {
    const answeredCount = getAnsweredQuestions().length;
    const progress = Math.round((answeredCount / totalQuestions) * 100);
    document.getElementById('answerProgress').innerHTML = `
        <div class="progress mb-2" style="height: 25px;">
            <div class="progress-bar" style="width: ${progress}%">${progress}%</div>
        </div>
        <small>${answeredCount}/${totalQuestions} answered</small>
    `;
}

function setupQuestionNavigation() {
    const navHTML = questionIds.map((questionId, i) => `
        <div class="col-3 mb-2">
            <button type="button" class="btn btn-sm w-100 btn-outline-secondary" 
                    onclick="document.getElementById('question-${questionId}')?.scrollIntoView({behavior: 'smooth'})">
                Q${i + 1}
            </button>
        </div>
    `).join('');
    document.getElementById('questionNav').innerHTML = navHTML;
}

document.getElementById('submitBtn').addEventListener('click', function() {
    const unansweredCount = totalQuestions - getAnsweredQuestions().length;
    const warningEl = document.getElementById('unansweredWarning');
    
    if (unansweredCount > 0) {
        warningEl.style.display = 'block';
        warningEl.innerHTML = `<strong>Warning:</strong> You have not answered ${unansweredCount} question(s).`;
    } else {
        warningEl.style.display = 'none';
    }
    
    new bootstrap.Modal(document.getElementById('submitModal')).show();
});
</script>
@endsection
