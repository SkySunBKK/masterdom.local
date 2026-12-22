@props(['id', 'label'])
<div class="confirm-action">
    <input class="form-check-input" type="checkbox" name="confirmed" id="{{ $id }}" value="1" required>
    <label for="{{ $id }}">{{ $label }}</label>
</div>
