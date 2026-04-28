<p class="text-muted"><small>Select all that apply</small></p>
@php
    $savedAnswer = optional($attempt->getAnswersForQuestion($question->id))->answer_value;
    $selectedAnswers = old('answers.' . $question->id, $savedAnswer ? json_decode($savedAnswer, true) : []);
    $selectedAnswers = is_array($selectedAnswers) ? array_map('strval', $selectedAnswers) : [];
@endphp
<div class="btn-group-vertical w-100" role="group">
    @foreach ($question->options as $option)
        <div class="form-check">
            <input class="form-check-input" type="checkbox" 
                   name="answers[{{ $question->id }}][]" 
                   id="option_{{ $option->id }}"
                   value="{{ $option->id }}"
                   {{ in_array((string) $option->id, $selectedAnswers, true) ? 'checked' : '' }}>
            <label class="form-check-label w-100" for="option_{{ $option->id }}">
                @if ($option->option_image)
                    <img src="{{ asset('storage/' . $option->option_image) }}" 
                         alt="Option" style="max-height: 50px; margin-right: 10px;">
                @endif
                {{ $option->option_text }}
            </label>
        </div>
    @endforeach
</div>
