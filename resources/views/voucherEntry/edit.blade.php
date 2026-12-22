<x-Layout>
    <div class="w-4/5 m-auto p-10">
        <h1>Update {{ $voucherEntry->voucher->name }}</h1>

        <form action="{{ route('voucherEntry.update', $voucherEntry) }}" method="POST">
            @csrf
            @method('PUT')

            <input type="hidden" name="voucher_id" value="{{ $voucherEntry->voucher_id }}">

            <div class="inputdiv">
                <label>Date:</label>
                <input type="date" name="date" value="{{ $voucherEntry->date }}">
                @error('date') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label>Voucher No:</label>
                <input type="text" name="voucher_no" value="{{ $voucherEntry->voucher_no }}">
                @error('voucher_no') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label>Party:</label>
                <div class="select-with-action">
                    <select name="party_id">
                        <option value="">Select Party</option>
                        @foreach ($parties as $party)
                            <option value="{{ $party->id }}" {{ $voucherEntry->party_id == $party->id ? 'selected' : '' }}>
                                {{ $party->name }} — {{ $party->partyGroup->name }}
                            </option>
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
                        <option value="{{ $user->id }}" @selected(old('authorized_by_user_id', $voucherEntry->authorized_by_user_id) == $user->id)>{{ $user->name }}</option>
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
                            <option value="{{ $project->id }}" @selected(old('project_id', $voucherEntry->project_id) == $project->id)>{{ $project->project_number }}</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="project" target="project_id" label="Project" />
                </div>
                @error('project_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            <div class="inputdiv">
                <label>Note:</label>
                <input type="text" name="note" value="{{ $voucherEntry->note }}">
                @error('note') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>

            {{-- Voucher Items --}}
            <h2 class="font-bold mt-6">Voucher Items</h2>
            <div id="voucherItems-container">
                @foreach ($voucherEntry->voucherItem as $index => $item)
                    @php($lineReceivedBy = old("voucherItems.$index.received_by_user_id", $item->received_by_user_id))
                    <div class="voucherItem-row voucher-item-entry">
                        <div class="inputdiv">
                            <label>Item:</label>
                            <div class="select-with-action">
                                <select name="voucherItems[{{ $index }}][item_id]" onchange="updateUOM(this)">
                                    <option value="">Select</option>
                                    @foreach ($items as $i)
                                        <option value="{{ $i->id }}" data-uom="{{ $i->uom->name }}"
                                            {{ $item->item_id == $i->id ? 'selected' : '' }}>
                                            {{ $i->code }} — {{ $i->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-quick-add-button entity="item" label="Item" />
                            </div>
                        </div>

                        <div class="inputdiv">
                            <label>Qty:</label>
                            <input type="text" name="voucherItems[{{ $index }}][quantity]" value="{{ $item->quantity }}">
                        </div>

                        <div class="inputdiv">
                            <label>UOM:</label>
                            <input type="text" class="uom-input" name="voucherItems[{{ $index }}][uom]" value="{{ $item->uom }}">
                        </div>

                        <div class="inputdiv">
                            <label>Rate:</label>
                            <input type="text" name="voucherItems[{{ $index }}][rate]" value="{{ $item->rate }}">
                        </div>

                        <div class="inputdiv">
                            <label>Received By:</label>
                            <select name="voucherItems[{{ $index }}][received_by_user_id]">
                                <option value="">Select User</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected($lineReceivedBy == $user->id)>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <button type="button" class="btn" onclick="this.closest('.voucherItem-row').remove()">❌</button>
                    </div>
                @endforeach
            </div>

            <div class="mt-4">
                <button type="button" class="btn" onclick="addTransaction()">➕ Add Item</button>
            </div>

            <div class="mt-4">
                <input type="submit" class="btn" value="Update Entry">
            </div>
        </form>
    </div>

    <script>
        let transactionIndex = {{ count($voucherEntry->voucherItem) }};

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
</x-Layout>
