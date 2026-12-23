<x-Layout title="Voucher Entries">
    <div class="page-header">
        <div><h1>Voucher Entries</h1><p>Select an entry to see its complete details and line items.</p></div>
        @can('voucher_entries.create')
            <a class="btn" href="{{ route('voucherEntry.create') }}">Add New Voucher</a>
        @endcan
    </div>
    @can('voucher_entries.delete')
        <x-bulk-delete-form id="bulk-delete-voucher-entries" :action="route('bulkDelete', ['entity' => 'voucherEntry'])" label="voucher entries" />
    @endcan
    <table>
        <thead>
            <tr>
                @can('voucher_entries.delete')<th>Select</th>@endcan
                <th>Voucher No</th>
                <th>Voucher Type</th>
                <th>Party</th>
                <th>Authorized By</th>
                <th>Project Number</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($voucherEntries as $voucherEntry)
                <tr onclick="window.location='{{ route('voucherEntry.show', $voucherEntry) }}'" style="cursor: pointer;">
                    @can('voucher_entries.delete')
                        <td><x-bulk-delete-checkbox form="bulk-delete-voucher-entries" :value="$voucherEntry->id" :label="$voucherEntry->voucher_no" /></td>
                    @endcan
                    <td><strong>{{ $voucherEntry->voucher_no }}</strong></td>
                    <td>
                        @if (Auth::user()->canAccess('voucher_types.view'))
                            <a href="{{ route('voucher.show', $voucherEntry->voucher) }}">{{ $voucherEntry->voucher->name }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if (Auth::user()->canAccess('parties.view') && $voucherEntry->party)
                            <a href="{{ route('party.show', $voucherEntry->party) }}">{{ $voucherEntry->party->name }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        @if ($voucherEntry->authorizedBy && Auth::user()->is_admin)
                            <a href="{{ route('users.edit', $voucherEntry->authorizedBy) }}">{{ $voucherEntry->authorizedBy->name }}</a>
                        @else
                            {{ $voucherEntry->authorizedBy?->name ?? '—' }}
                        @endif
                    </td>
                    <td>
                        @if (Auth::user()->canAccess('projects.view') && $voucherEntry->project)
                            <a href="{{ route('project.show', $voucherEntry->project) }}">{{ $voucherEntry->project->project_number }}</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>{{ $voucherEntry->date }}</td>
                    <td class="table-actions">
                        @can('voucher_entries.edit')
                            <a class="warningbtn" href="{{ route('voucherEntry.edit', $voucherEntry) }}">Edit</a>
                        @endcan
                        @can('voucher_entries.delete')
                            <form action="{{ route('voucherEntry.destroy', $voucherEntry) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit">Delete</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
            <tr><td colspan="{{ Auth::user()->canAccess('voucher_entries.delete') ? 8 : 7 }}">No voucher entries have been recorded yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-Layout>