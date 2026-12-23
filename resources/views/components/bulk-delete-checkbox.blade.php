@props(['form', 'value', 'label'])

<input
    type="checkbox"
    name="ids[]"
    value="{{ $value }}"
    form="{{ $form }}"
    data-bulk-delete-for="{{ $form }}"
    aria-label="Select {{ $label }} for bulk deletion"
    onclick="event.stopPropagation()"
>
