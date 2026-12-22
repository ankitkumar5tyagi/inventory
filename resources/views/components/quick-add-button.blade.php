@props(['entity', 'label', 'target' => null])

<button
    class="btn btn-secondary quick-add-button"
    type="button"
    data-quick-create-entity="{{ $entity }}"
    @if ($target) data-quick-create-target="{{ $target }}" @endif
>
    + Add {{ $label }}
</button>
