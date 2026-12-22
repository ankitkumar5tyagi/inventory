<x-layout :title="$isCreating ? 'Add User' : 'Manage User'">
    <div class="page-header">
        <div>
            <h1>{{ $isCreating ? 'Add user' : 'Manage user' }}</h1>
            <p>Set account status and access for each part of the app.</p>
        </div>
    </div>

    <section class="form-card">
        <form method="POST" action="{{ $isCreating ? route('users.store') : route('users.update', $user) }}">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <div class="inputdiv">
                <label for="name">Name</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="20">
                @error('name') <span>{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required>
                @error('email') <span>{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="password">{{ $isCreating ? 'Password' : 'New password (optional)' }}</label>
                <input id="password" name="password" type="password" autocomplete="new-password" {{ $isCreating ? 'required' : '' }} minlength="8">
                @error('password') <span>{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" {{ $isCreating ? 'required' : '' }} minlength="8">
            </div>

            <div class="inputdiv">
                <label><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $user->exists ? $user->is_active : true))> Active account</label>
                @error('is_active') <span>{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label><input type="hidden" name="is_admin" value="0"><input type="checkbox" name="is_admin" value="1" @checked(old('is_admin', $user->is_admin))> Administrator (full access)</label>
                @error('is_admin') <span>{{ $message }}</span> @enderror
            </div>

            <p class="permission-note">Write and export rights enable View; create/edit rights may also enable required reference-list views.</p>

            @foreach ($modules as $module => $definition)
                <fieldset class="permission-module">
                    <legend>{{ $definition['label'] }}</legend>
                    @foreach ($definition['actions'] as $action => $label)
                        @php($permission = "{$module}.{$action}")
                        <label>
                            <input type="checkbox" name="permissions[]" value="{{ $permission }}"
                                @checked(in_array($permission, old('permissions', $permissions), true))>
                            {{ $label }}
                        </label>
                    @endforeach
                </fieldset>
            @endforeach

            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('users.index') }}">Cancel</a>
                <button class="btn" type="submit">{{ $isCreating ? 'Create user' : 'Save access' }}</button>
            </div>
        </form>
    </section>

    @unless ($isCreating)
        <div class="table-toolbar" style="margin-top: 28px"><h2>Items created by {{ $user->name }}</h2></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Code</th><th>Item</th><th>Category</th><th>UOM</th></tr></thead>
                <tbody>
                    @forelse ($user->item as $item)
                        <tr>
                            <td><a href="{{ route('item.show', $item) }}">{{ $item->code }}</a></td>
                            <td><a href="{{ route('item.show', $item) }}">{{ $item->name }}</a></td>
                            <td><a href="{{ route('category.show', $item->category) }}">{{ $item->category->name }}</a></td>
                            <td><a href="{{ route('uom.show', $item->uom) }}">{{ $item->uom->name }}</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4">This user has not created any items.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <div class="table-toolbar" style="margin-top: 28px"><h2>Voucher Entries created by {{ $user->name }}</h2></div>
        <section class="content-card table-wrap">
            <table>
                <thead><tr><th>Voucher Type</th><th>Voucher Number</th><th>Party</th><th>Project</th><th>Date</th></tr></thead>
                <tbody>
                    @forelse ($user->voucherEntry as $entry)
                        <tr>
                            <td><a href="{{ route('voucher.show', $entry->voucher) }}">{{ $entry->voucher->name }}</a></td>
                            <td><a href="{{ route('voucherEntry.show', $entry) }}">{{ $entry->voucher_no }}</a></td>
                            <td>{{ $entry->party?->name ?? '—' }}</td>
                            <td>
                                @if ($entry->project)
                                    <a href="{{ route('project.show', $entry->project) }}">{{ $entry->project->project_number }}</a>
                                @else
                                    —
                                @endif
                            </td>
                            <td>{{ $entry->date }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">This user has not created any voucher entries.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endunless
</x-layout>
