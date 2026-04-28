@extends('layouts.app')

@section('title', 'Quiz Attempts: ' . $quiz->title)

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="bi bi-graph-up"></i> Attempts for "{{ $quiz->title }}"</h1>
            <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Quiz
            </a>
        </div>

        <div class="card">
            <div class="card-header bg-light">
                <div class="row">
                    <div class="col-md-6">
                        <h5 class="mb-0"><i class="bi bi-list"></i> Submitted Attempts</h5>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-0 text-end">
                            Total Attempts: <strong>{{ $attempts->count() }}</strong>
                        </p>
                    </div>
                </div>
            </div>

            @if ($attempts->isEmpty())
                <div class="card-body">
                    <p class="text-muted mb-0">No submitted attempts yet.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>User</th>
                                <th>Score</th>
                                <th>Percentage</th>
                                <th>Questions Answered</th>
                                <th>Submitted At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($attempts as $attempt)
                                @php
                                    $percentage = round(($attempt->total_score / max(1, $quiz->getTotalMarks())) * 100);
                                    $statusBadge = $percentage >= 70 ? 'success' : ($percentage >= 50 ? 'warning' : 'danger');
                                @endphp
                                <tr>
                                    <td>
                                        <strong>{{ $attempt->user_identifier }}</strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary">
                                            {{ $attempt->total_score }}/{{ $quiz->getTotalMarks() }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $statusBadge }}">{{ $percentage }}%</span>
                                    </td>
                                    <td>
                                        {{ $attempt->answers->count() }}/{{ $quiz->questions->count() }}
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            {{ $attempt->submitted_at->format('M d, Y h:i A') }}
                                            <br>
                                            <em>{{ $attempt->submitted_at->diffForHumans() }}</em>
                                        </small>
                                    </td>
                                    <td>
                                        <a href="{{ route('attempts.result', $attempt) }}" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i> View Details
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-light">
                    @php
                        $avgScore = $attempts->avg('total_score');
                        $maxScore = $attempts->max('total_score');
                        $minScore = $attempts->min('total_score');
                    @endphp
                    <div class="row text-center">
                        <div class="col-md-4">
                            <p><small>Average Score</small><br><strong>{{ round($avgScore, 2) }}</strong></p>
                        </div>
                        <div class="col-md-4">
                            <p><small>Highest Score</small><br><strong>{{ $maxScore }}</strong></p>
                        </div>
                        <div class="col-md-4">
                            <p><small>Lowest Score</small><br><strong>{{ $minScore }}</strong></p>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
