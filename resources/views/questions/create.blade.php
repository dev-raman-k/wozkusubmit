@extends('layouts.app')

@section('title', 'Create Question')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <h1 class="mb-4"><i class="bi bi-plus-lg"></i> Add Question to "{{ $quiz->title }}"</h1>

        <form action="{{ route('questions.store', $quiz) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card mb-4">
                <div class="card-body">
                    <div class="mb-3">
                        <label for="type" class="form-label">Question Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                            <option value="">Select question type</option>
                            @foreach ($questionTypes as $type)
                                <option value="{{ $type }}" {{ old('type') == $type ? 'selected' : '' }}>
                                    {{ Str::title(str_replace('_', ' ', $type)) }}
                                </option>
                            @endforeach
                        </select>
                        @error('type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="question_text" class="form-label">Question Text <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('question_text') is-invalid @enderror" 
                                  id="question_text" name="question_text" rows="4" 
                                  placeholder="Enter the question text" required>{{ old('question_text') }}</textarea>
                        @error('question_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Supports HTML and Markdown</small>
                    </div>

                    <div class="mb-3">
                        <label for="question_image" class="form-label">Question Image</label>
                        <input type="file" class="form-control @error('question_image') is-invalid @enderror" 
                               id="question_image" name="question_image" accept="image/*">
                        @error('question_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="video_url" class="form-label">Video URL</label>
                        <input type="url" class="form-control @error('video_url') is-invalid @enderror" 
                               id="video_url" name="video_url" placeholder="https://youtube.com/watch?v=...">
                        @error('video_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="marks" class="form-label">Marks <span class="text-danger">*</span></label>
                                <input type="number" class="form-control @error('marks') is-invalid @enderror" 
                                       id="marks" name="marks" min="1" value="{{ old('marks', 1) }}" required>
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
                                           value="1" {{ old('is_required', true) ? 'checked' : '' }}>
                                    <label class="form-check-label" for="is_required">
                                        User must answer this question
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-lg"></i> Create Question
                </button>
                <a href="{{ route('quizzes.edit', $quiz) }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
