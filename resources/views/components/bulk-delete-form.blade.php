@props(['id', 'action', 'label'])

<form id="{{ $id }}" action="{{ $action }}" method="POST" class="bulk-delete-form" data-bulk-delete-form>
    @csrf
    <label class="bulk-select-all">
        <input type="checkbox" data-bulk-select-all="{{ $id }}">
        <span>Select all {{ $label }}</span>
    </label>
    <button class="dangerbtn" type="submit" disabled>Delete selected</button>
</form>
