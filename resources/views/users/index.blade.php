<x-layout title="User Access">
    <div class="page-header">
        <div>
            <h1>User access</h1>
            <p>Create accounts, control permissions, or suspend access.</p>
        </div>
        <a class="btn" href="{{ route('users.create') }}">Add user</a>
    </div>

    <section class="table-card">
        <x-bulk-delete-form id="bulk-delete-users" :action="route('bulkDelete', ['entity' => 'user'])" label="users" />
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Permissions</th>
                        <th>Items</th>
                        <th>Voucher Entries</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td><x-bulk-delete-checkbox form="bulk-delete-users" :value="$user->id" :label="$user->name" /></td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->is_admin ? 'Administrator' : 'User' }}</td>
                            <td>{{ $user->is_active ? 'Active' : 'Disabled' }}</td>
                            <td>{{ $user->is_admin ? 'All access' : count($user->permissions ?? []) . ' grants' }}</td>
                            <td>{{ $user->item_count }}</td>
                            <td>{{ $user->voucher_entry_count }}</td>
                            <td><a class="warningbtn" href="{{ route('users.edit', $user) }}">Manage</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="9">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layout>
