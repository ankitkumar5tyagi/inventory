<x-Layout title="Create Voucher Entry">
    @if (!isset($voucher))
        <div class="page-header">
            <div>
                <h1>Select Voucher Type</h1>
                <p>Choose the inbound or outbound voucher type for this entry.</p>
            </div>
        </div>

        @if ($vouchers->isEmpty())
            <section class="content-card empty-state">
                <strong>No voucher types are available</strong>
                <p>Create a voucher type before recording an entry.</p>
                @can('voucher_types.create')
                    <a class="btn" href="{{ route('voucher.create') }}">Create Voucher Type</a>
                @endcan
            </section>
        @else
            <section class="voucher-card-grid" aria-label="Select voucher type">
                @foreach ($vouchers as $voucherType)
                    <article class="voucher-type-card">
                        <a class="voucher-card-main" href="{{ route('addVoucherEntry', ['voucher' => $voucherType->id]) }}">
                            <span class="voucher-card-icon {{ strtolower($voucherType->type) === 'outbound' ? 'outbound' : 'inbound' }}">
                                <svg viewBox="0 0 24 24">
                                    @if (strtolower($voucherType->type) === 'outbound')
                                        <path d="M7 17 17 7M9 7h8v8"/>
                                    @else
                                        <path d="M17 7 7 17M15 17H7V9"/>
                                    @endif
                                </svg>
                            </span>
                            <span class="voucher-card-copy">
                                <strong>{{ $voucherType->name }}</strong>
                                <small>{{ $voucherType->type }} · Start new entry</small>
                            </span>
                            <svg class="voucher-card-arrow" viewBox="0 0 24 24"><path d="m9 18 6-6-6-6"/></svg>
                        </a>
                    </article>
                @endforeach
            </section>
        @endif
    @else
    @php
        $voucherItemRows = old('voucherItems');
        if (!is_array($voucherItemRows) || $voucherItemRows === []) {
            $voucherItemRows = [[
                'item_id' => '',
                'quantity' => '',
                'uom' => '',
                'rate' => '',
                'received_by_user_id' => '',
            ]];
        }
        foreach ($voucherItemRows as $index => $voucherItemRow) {
            if (!is_array($voucherItemRow)) {
                $voucherItemRows[$index] = [];
            }
        }
        $nextVoucherItemIndex = max(array_map('intval', array_keys($voucherItemRows))) + 1;
    @endphp
    <div class="w-4/5 m-auto p-10">
        <h1>Create New {{ $voucher->name }}</h1>

        <form action="{{ route('voucherEntry.store') }}" method="POST">
            @csrf

            <input type="hidden" name="voucher_id" value="{{ $voucher->id }}">

            @if ($errors->any())
                <div class="content-card" role="alert">
                    <strong>Could not save the voucher entry. Please correct these fields:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="inputdiv">
                <label>Date:</label>
                <input type="date" name="date" value="{{ old('date') }}" required>
                @error('date') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label>Voucher No:</label>
                <input type="text" name="voucher_no" value="{{ old('voucher_no') }}" required>
                @error('voucher_no') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label>Party:</label>
                <div class="select-with-action">
                    <select name="party_id" required>
                        <option value="">Select Party</option>
                        @foreach ($parties as $party)
                            <option value="{{ $party->id }}" @selected(old('party_id') == $party->id)>{{ $party->name }} — {{ $party->company}}</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="party" label="Party" />
                </div>
                @error('party_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="authorized_by_user_id">Authorized By:</label>
                <select name="authorized_by_user_id" id="authorized_by_user_id">
                    <option value="">Select User</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(old('authorized_by_user_id') == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
                @error('authorized_by_user_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label for="project_id">Project Number:</label>
                <div class="select-with-action">
                    <select name="project_id" id="project_id">
                        <option value="">Select Project</option>
                        @foreach ($projects as $project)
                            <option value="{{ $project->id }}" @selected(old('project_id') == $project->id)>{{ $project->project_number }} - {{ $project->customer->company }} - {{ $project->bom->fg_name }}   </option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="project" target="project_id" label="Project" />
                </div>
                @error('project_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label>Note:</label>
                <input type="text" name="note" value="{{ old('note') }}">
                @error('note') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            {{-- VoucherItem Section --}}
            <h2 class="font-bold mt-6">Voucher Items</h2>
            @error('voucherItems') <span class="text-red-600">{{ $message }}</span> @enderror
            <div id="voucherItems-container">
                @foreach ($voucherItemRows as $index => $voucherItemRow)
                <div class="voucherItem-row voucher-item-entry">
                    <div class="inputdiv">
                        <label>Item:</label>
                        <div class="select-with-action">
                            <select name="voucherItems[{{ $index }}][item_id]" onchange="updateUOM(this)" required>
                                <option value="">Select</option>
                                @foreach ($items as $item)
                                    <option value="{{ $item->id }}" data-uom="{{ $item->uom->name }}" @selected(($voucherItemRow['item_id'] ?? '') == $item->id)>{{ $item->code }} — {{ $item->name }}</option>
                                @endforeach
                            </select>
                            <x-quick-add-button entity="item" label="Item" />
                        </div>
                        @error("voucherItems.$index.item_id") <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="inputdiv">
                        <label>Qty:</label>
                        <input type="text" name="voucherItems[{{ $index }}][quantity]" value="{{ $voucherItemRow['quantity'] ?? '' }}" required>
                        @error("voucherItems.$index.quantity") <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="inputdiv">
                        <label>UOM:</label>
                        <input type="text" class="uom-input" name="voucherItems[{{ $index }}][uom]" value="{{ $voucherItemRow['uom'] ?? '' }}" required>
                        @error("voucherItems.$index.uom") <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="inputdiv">
                        <label>Rate:</label>
                        <input type="text" name="voucherItems[{{ $index }}][rate]" value="{{ $voucherItemRow['rate'] ?? '' }}" required>
                        @error("voucherItems.$index.rate") <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <div class="inputdiv">
                        <label>Received By:</label>
                        <select name="voucherItems[{{ $index }}][received_by_user_id]">
                            <option value="">Select User</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(($voucherItemRow['received_by_user_id'] ?? '') == $user->id)>{{ $user->name }}</option>
                            @endforeach
                        </select>
                        @error("voucherItems.$index.received_by_user_id") <span class="text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <button type="button" class="btn" onclick="this.closest('.voucherItem-row').remove()">❌</button>
                </div>
                @endforeach
            </div>
            <div class="mt-4">
                <button type="button" class="btn" onclick="addTransaction()">➕ Add Item</button>
            </div>
            <div class="mt-4">
                <input type="submit" class="btn" value="Submit">
            </div>
        </form>
    </div>

    <script>
        let transactionIndex = {{ $nextVoucherItemIndex }};

        function addTransaction() {
            const container = document.getElementById('voucherItems-container');

            const row = document.createElement('div');
            row.className = 'voucherItem-row voucher-item-entry';
            row.innerHTML = `
                <div class="inputdiv">
                    <label>Item:</label>
                    <div class="select-with-action">
                        <select name="voucherItems[${transactionIndex}][item_id]" onchange="updateUOM(this)">
                            <option value="">Select</option>
                            @foreach ($items as $item)
                                <option value="{{ $item->id }}" data-uom="{{ $item->uom->name }}">{{ $item->code }} — {{ $item->name }}</option>
                            @endforeach
                        </select>
                        @if (Auth::user()->canAccess('items.create'))
                            <button class="btn btn-secondary quick-add-button" type="button" data-quick-create-entity="item">+ Add Item</button>
                        @endif
                    </div>
                </div>

                <div class="inputdiv">
                    <label>Qty:</label>
                    <input type="text" name="voucherItems[${transactionIndex}][quantity]">
                </div>

                <div class="inputdiv">
                    <label>UOM:</label>
                    <input type="text" class="uom-input" name="voucherItems[${transactionIndex}][uom]">
                </div>

                <div class="inputdiv">
                    <label>Rate:</label>
                    <input type="text" name="voucherItems[${transactionIndex}][rate]">
                </div>

                <div class="inputdiv">
                    <label>Received By:</label>
                    <select name="voucherItems[${transactionIndex}][received_by_user_id]">
                        <option value="">Select User</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="button" class="btn" onclick="this.closest('.voucherItem-row').remove()">❌</button>
            `;
            container.appendChild(row);
            transactionIndex++;
        }

    </script>
    @endif
</x-Layout>
