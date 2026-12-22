<x-Layout title="Create Project">
    <div class="page-header"><div><h1>Create Project</h1><p>Enter the customer order and assign its BOM and project group.</p></div></div>
    <section class="form-card">
        <form action="{{ route('project.store') }}" method="POST">
            @csrf
            <div class="inputdiv">
                <label for="project_number">Project Number</label>
                <input id="project_number" name="project_number" value="{{ old('project_number') }}" maxlength="64" required>
                @error('project_number') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="customer_id">Customer</label>
                <div class="select-with-action">
                    <select id="customer_id" name="customer_id" required>
                        <option value="">Select a customer</option>
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>{{ $customer->name }} — {{ $customer->partyGroup->name }}</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="customer" target="customer_id" label="Customer" />
                </div>
                @error('customer_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="bom_number">BOM</label>
                <div class="select-with-action">
                    {{-- Submit the editable BOM number; the controller stores its stable ID. --}}
                    <select id="bom_number" name="bom_number" required>
                        <option value="">Select a BOM</option>
                        @foreach ($boms as $bom)
                            <option value="{{ $bom->bom_number }}" {{ old('bom_number') == $bom->bom_number ? 'selected' : '' }}>{{ $bom->bom_number }} — {{ $bom->fg_name }}</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="bom" target="bom_number" label="BOM" />
                </div>
                @error('bom_number') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="project_group_id">Project Group</label>
                <div class="select-with-action">
                    <select id="project_group_id" name="project_group_id" required>
                        <option value="">Select a project group</option>
                        @foreach ($projectGroups as $projectGroup)
                            <option value="{{ $projectGroup->id }}" {{ old('project_group_id') == $projectGroup->id ? 'selected' : '' }}>{{ $projectGroup->name }}</option>
                        @endforeach
                    </select>
                    <x-quick-add-button entity="project_group" target="project_group_id" label="Project Group" />
                </div>
                @error('project_group_id') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="order_qty">Order Qty</label>
                <input id="order_qty" name="order_qty" type="number" step="0.01" min="0.01" value="{{ old('order_qty') }}" required>
                @error('order_qty') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="start_date">Start Date</label>
                <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}">
                @error('start_date') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <label for="closed_date">Closed Date</label>
                <input id="closed_date" name="closed_date" type="date" value="{{ old('closed_date') }}">
                @error('closed_date') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="inputdiv">
                <span class="input-label">Status</span>
                <div class="status-choice-list">
                    @foreach ($statuses as $status)
                        <label class="status-choice">
                            <input type="radio" name="status" value="{{ $status }}" {{ old('status', 'Not Started') === $status ? 'checked' : '' }} required>
                            <span>{{ $status }}</span>
                        </label>
                    @endforeach
                </div>
                @error('status') <span class="text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="form-actions">
                <a class="btn btn-secondary" href="{{ route('project.index') }}">Cancel</a>
                <button class="btn" type="submit" {{ $customers->isEmpty() || $boms->isEmpty() || $projectGroups->isEmpty() ? 'disabled' : '' }}>Create Project</button>
            </div>
        </form>
    </section>
</x-Layout>
