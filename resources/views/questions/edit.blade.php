@extends('layouts.app')

@section('title', 'Edit Question')

@section('content')
<div class="row">
    <div class="col-md-10 offset-md-1">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="bi bi-pencil"></i> Edit Question</h1>
            <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>

        <div class="row">
            <div class="col-md-8">
                <form action="{{ route('questions.update', [$quiz, $question]) }}" method="POST" enctype="multipart/form-data" class="mb-4">
                    @csrf
                    @method('PUT')

                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="type" class="form-label">Question Type</label>
                                <select class="form-select" id="type" disabled>
                                    <option selected>{{ Str::title(str_replace('_', ' ', $question->type)) }}</option>
                                </select>
                                <small class="text-muted">Question type cannot be changed</small>
                            </div>

                            <div class="mb-3">
                                <label for="question_text" class="form-label">Question Text <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('question_text') is-invalid @enderror" 
                                          id="question_text" name="question_text" rows="4">{{ old('question_text', $question->question_text) }}</textarea>
                                @error('question_text')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="question_image" class="form-label">Question Image</label>
                                @if ($question->question_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $question->question_image) }}" alt="Question image" style="max-height: 200px;">
                                    </div>
                                @endif
                                <input type="file" class="form-control @error('question_image') is-invalid @enderror" 
                                       id="question_image" name="question_image" accept="image/*">
                                @error('question_image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="video_url" class="form-label">Video URL</label>
                                <input type="url" class="form-control @error('video_url') is-invalid @enderror" 
                                       id="video_url" name="video_url" value="{{ old('video_url', $question->video_url) }}">
                                @error('video_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="marks" class="form-label">Marks <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control @error('marks') is-invalid @enderror" 
                                               id="marks" name="marks" min="1" value="{{ old('marks', $question->marks) }}">
                                        @error('marks')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="is_required" class="form-label">Required</label>
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_required" name="is_required" 
                                                   value="1" {{ old('is_required', $question->is_required) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_required">
                                                User must answer
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save"></i> Save Question
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0"><i class="bi bi-list"></i> Options</h5>
                    </div>
                    <div class="card-body">
                        @if ($question->options->isEmpty())
                            <p class="text-muted mb-3">No options added yet</p>
                        @else
                            <div class="list-group mb-3">
                                @foreach ($question->options as $option)
                                    <div class="list-group-item p-2 mb-2">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="flex-grow-1">
                                                @if ($option->option_image)
                                                    <img src="{{ asset('storage/' . $option->option_image) }}" alt="Option" style="max-width: 100px; max-height: 60px;">
                                                @endif
                                                <p class="mb-1 small">{{ Str::limit($option->option_text, 50) }}</p>
                                                @if ($option->is_correct)
                                                    <span class="badge bg-success"><i class="bi bi-check-circle"></i> Correct</span>
                                                @endif
                                            </div>
                                            <div class="btn-group-vertical btn-group-sm">
                                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editOptionModal{{ $option->id }}">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form action="{{ route('options.destroy', [$question, $option]) }}" method="POST" style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editOptionModal{{ $option->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <form action="{{ route('options.update', [$question, $option]) }}" method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Option</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="option_text_{{ $option->id }}" class="form-label">Option Text</label>
                                                            <textarea class="form-control" id="option_text_{{ $option->id }}" name="option_text" rows="2">{{ $option->option_text }}</textarea>
                                                        </div>
                                                        <div class="mb-3">
                                                            <label for="option_image_{{ $option->id }}" class="form-label">Option Image</label>
                                                            @if ($option->option_image)
                                                                <div class="mb-2">
                                                                    <img src="{{ asset('storage/' . $option->option_image) }}" alt="Option" style="max-height: 100px;">
                                                                </div>
                                                            @endif
                                                            <input type="file" class="form-control" id="option_image_{{ $option->id }}" name="option_image" accept="image/*">
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="checkbox" id="is_correct_{{ $option->id }}" name="is_correct" value="1" {{ $option->is_correct ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="is_correct_{{ $option->id }}">
                                                                Mark as correct answer
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Save Changes</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif

                        <!-- Add Option Form -->
                        <form action="{{ route('options.store', $question) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-2">
                                <label for="option_text" class="form-label form-label-sm">Option Text</label>
                                <textarea class="form-control form-control-sm" id="option_text" name="option_text" rows="2" placeholder="Enter option text"></textarea>
                            </div>
                            <div class="mb-2">
                                <label for="option_image" class="form-label form-label-sm">Option Image</label>
                                <input type="file" class="form-control form-control-sm" id="option_image" name="option_image" accept="image/*">
                            </div>
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="is_correct_new" name="is_correct" value="1">
                                <label class="form-check-label" for="is_correct_new">
                                    Correct answer
                                </label>
                            </div>
                            <button type="submit" class="btn btn-sm btn-success w-100">
                                <i class="bi bi-plus-lg"></i> Add Option
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
