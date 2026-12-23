<x-Layout>
    <div class="page-header">
        <div>
            <h1>Vouchers</h1>
            <p>Browse voucher types and all recorded voucher entries</p>
        </div>
        @can('voucher_types.create')
            <a class="btn" href="{{ route('voucher.create') }}">Add New Voucher</a>
        @endcan
    </div>

    @if ($vouchers->isEmpty())
        <section class="content-card empty-state">
            <strong>No voucher types found</strong>
            <p>Create a voucher type to start recording transactions.</p>
        </section>
    @else
        @can('voucher_types.delete')
            <x-bulk-delete-form id="bulk-delete-vouchers" :action="route('bulkDelete', ['entity' => 'voucher'])" label="voucher types" />
        @endcan
        <section class="voucher-card-grid" aria-label="Voucher types">
            @foreach ($vouchers as $voucher)
                <article class="voucher-type-card">
                    <a class="voucher-card-main" href="{{ route('voucher.show', $voucher) }}">
                        <span class="voucher-card-icon {{ strtolower($voucher->type) === 'outbound' ? 'outbound' : 'inbound' }}">
                            <svg viewBox="0 0 24 24">
                                @if (strtolower($voucher->type) === 'outbound')
                                    <path d="M7 17 17 7M9 7h8v8"/>
                                @else
                                    <path d="M17 7 7 17M15 17H7V9"/>
                                @endif
                            </svg>
                        </span>
                        <span class="voucher-card-copy">
                            <strong>{{ $voucher->name }}</strong>
                            <small>{{ $voucher->type }}@can('voucher_entries.view') · {{ $voucher->voucher_entry_count }} {{ \Illuminate\Support\Str::plural('entry', $voucher->voucher_entry_count) }}@endcan</small>
                        </span>
                        <svg class="voucher-card-arrow" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                    </a>
                    <div class="voucher-card-actions">
                        @can('voucher_types.delete')
                            <x-bulk-delete-checkbox form="bulk-delete-vouchers" :value="$voucher->id" :label="$voucher->name" />
                        @endcan
                        @can('voucher_types.edit')
                            <a class="warningbtn" href="{{ route('voucher.edit', $voucher) }}">Edit</a>
                        @endcan
                        @can('voucher_types.delete')
                            <form action="{{ route('voucher.destroy', $voucher) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="dangerbtn" type="submit" onclick="return confirm('Delete this voucher type?')">Delete</button>
                            </form>
                        @endcan
                    </div>
                </article>
            @endforeach
        </section>
    @endif

    @can('voucher_entries.view')
        <div class="table-toolbar">
            <h2>Recorded Vouchers</h2>
            <span>{{ $voucherEntries->count() }} {{ \Illuminate\Support\Str::plural('entry', $voucherEntries->count()) }}</span>
        </div>
        <section class="content-card table-wrap" aria-label="Recorded vouchers">
            @can('voucher_entries.delete')
                <x-bulk-delete-form id="bulk-delete-voucher-entries-on-vouchers" :action="route('bulkDelete', ['entity' => 'voucherEntry'])" label="voucher entries" />
            @endcan
            <table>
                <thead>
                    <tr>
                        @can('voucher_entries.delete')<th>Select</th>@endcan
                        <th>Voucher No</th>
                        <th>Voucher Type</th>
                        <th>Party</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($voucherEntries as $voucherEntry)
                        <tr onclick="window.location='{{ route('voucherEntry.show', $voucherEntry) }}'" style="cursor: pointer;">
                            @can('voucher_entries.delete')
                                <td><x-bulk-delete-checkbox form="bulk-delete-voucher-entries-on-vouchers" :value="$voucherEntry->id" :label="$voucherEntry->voucher_no" /></td>
                            @endcan
                            <td><strong>{{ $voucherEntry->voucher_no }}</strong></td>
                            <td>
                                @if (Auth::user()->canAccess('voucher_types.view') && $voucherEntry->voucher)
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
                            <td>{{ $voucherEntry->date }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="{{ Auth::user()->canAccess('voucher_entries.delete') ? 5 : 4 }}">No voucher entries have been recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    @endcan
</x-Layout>