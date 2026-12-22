@if (Auth::user()->is_admin)
    <a
        class="btn btn-secondary quick-add-button"
        href="{{ route('users.create') }}"
        target="_blank"
        rel="noopener"
        data-user-options-url="{{ route('users.options') }}"
    >
        + Add User
    </a>
@endif
