@props(['entity', 'label', 'target' => null])

@php($permission = config("access.quick_create.{$entity}"))
@if ($permission && Auth::user()->canAccess($permission))
    <button
        class="btn btn-secondary quick-add-button"
        type="button"
        data-quick-create-entity="{{ $entity }}"
        @if ($target) data-quick-create-target="{{ $target }}" @endif
    >
        + Add {{ $label }}
    </button>
@endif
