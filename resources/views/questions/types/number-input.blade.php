<div class="form-group">
    <label for="answer_{{ $question->id }}" class="form-label">Enter your answer:</label>
    <input type="number" class="form-control form-control-lg" 
           name="answers[{{ $question->id }}]" 
           id="answer_{{ $question->id }}"
           value="{{ old('answers.' . $question->id, optional($attempt->getAnswersForQuestion($question->id))->answer_value) }}"
           placeholder="Enter a number"
           step="any">
    <small class="text-muted">Enter the numerical answer</small>
</div>
