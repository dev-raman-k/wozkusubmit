<div class="btn-group-vertical w-100" role="group">
    @foreach ($question->options as $option)
        <div class="form-check">
            <input class="form-check-input" type="radio" 
                   name="answers[{{ $question->id }}]" 
                   id="option_{{ $option->id }}"
                   value="{{ $option->id }}"
                   {{ old('answers.' . $question->id, optional($attempt->getAnswersForQuestion($question->id))->answer_value) == $option->id ? 'checked' : '' }}>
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
