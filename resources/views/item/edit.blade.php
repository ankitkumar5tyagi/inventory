<x-Layout>
    <div class=" w-4/5 m-auto p-10">
    <h1>Edit Item</h1>

    <form action="{{ route('item.update', $item) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="inputdiv">
            <label for="code" class="block text-sm font-medium text-gray-700">Code: </label>
            <input type="text" name="code" value="{{ $item->code }}" id="code" @error('code') style="border-color: red;"@enderror>
            @error('code')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="name" class="block text-sm font-medium text-gray-700">Name: </label>
            <input type="text" value="{{ $item->name }}" name="name" id="name" @error('name') style="border-color: red;"@enderror>
            @error('name')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        
        <div class="inputdiv">
            <label for="uom_id" class="block text-sm font-medium text-gray-700">UOM: </label>
            <div class="select-with-action">
                <select name="uom_id" id="uom_id" @error('uom_id') style="border-color: red;"@enderror>
                @foreach ($uoms as $uom)
                    <option value="{{ $uom->id }}" {{ $uom->id == $item->uom_id ? 'selected' : '' }}>{{$uom->name}}</option>
                @endforeach
                </select>
                <x-quick-add-button entity="uom" target="uom_id" label="UOM" />
            </div>
            @error('uom_id')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="description" class="block text-sm font-medium text-gray-700">Description: </label>
            <input type="text" name="description" value="{{ $item->description }}" id="description" @error('description') style="border-color: red;"@enderror>
            @error('description')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="group_id" class="block text-sm font-medium text-gray-700">Group: </label>
            <div class="select-with-action">
                <select name="group_id" id="group_id" @error('group_id') style="border-color: red;"@enderror>
                    @foreach ($groups as $group)
                        <option value="{{ $group->id }}" {{ $group->id == $item->group_id ? 'selected' : '' }}>{{$group->name}}</option>
                    @endforeach
                </select>
                <x-quick-add-button entity="group" target="group_id" label="Group" />
            </div>
            @error('group_id')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="category_id" class="block text-sm font-medium text-gray-700">Category: </label>
            <div class="select-with-action">
                <select name="category_id" id="category_id" @error('category_id') style="border-color: red;"@enderror>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $category->id == $item->category_id ? 'selected' : '' }}>{{$category->name}}</option>
                    @endforeach
                </select>
                <x-quick-add-button entity="category" target="category_id" label="Category" />
            </div>
            @error('category_id')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        
        <div class="inputdiv">
            <label for="opening" class="block text-sm font-medium text-gray-700">Opening Quantity: </label>
            <input type="text" name="opening" value="{{$item->opening }}" id="opening" @error('category_id') style="border-color: red;"@enderror>
            @error('opening')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        
        <div class="inputdiv">
            <label for="purchase_price" class="block text-sm font-medium text-gray-700">Purchase Price: </label>
            <input type="text" name="purchase_price" value="{{ $item->purchase_price }}" id="purchase_price" @error('purchase_price') style="border-color: red;"@enderror>
            @error('purchase_price')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="minimum_level" class="block text-sm font-medium text-gray-700">Minimum Stock Level: </label>
            <input type="text" name="minimum_level" value="{{ $item->minimum_level }}" id="minimum_level" @error('minimum_level') style="border-color: red;"@enderror>
            @error('minimum_level')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        
        <div class="inputdiv">
            <label for="sales_price">Sales Price:</label>
            <input type="number" step="0.01" min="0" name="sales_price" value="{{ old('sales_price', $item->sales_price) }}" id="sales_price" @error('sales_price') style="border-color: red;"@enderror>
            @error('sales_price') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="inputdiv">
            <label for="physical_stock_verified_on">Physical Stock Verified On:</label>
            <input type="date" name="physical_stock_verified_on" value="{{ old('physical_stock_verified_on', optional($item->physical_stock_verified_on)->format('Y-m-d')) }}" id="physical_stock_verified_on" @error('physical_stock_verified_on') style="border-color: red;"@enderror>
            @error('physical_stock_verified_on') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="inputdiv">
            <label for="gst_rate">GST Rate (%):</label>
            <input type="number" step="0.01" min="0" max="100" name="gst_rate" value="{{ old('gst_rate', $item->gst_rate) }}" id="gst_rate" @error('gst_rate') style="border-color: red;"@enderror>
            @error('gst_rate') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="inputdiv">
            <label for="hsn_number">HSN Number:</label>
            <input type="text" maxlength="20" name="hsn_number" value="{{ old('hsn_number', $item->hsn_number) }}" id="hsn_number" @error('hsn_number') style="border-color: red;"@enderror>
            @error('hsn_number') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="inputdiv">
            <label for="main_supplier_id">Main Supplier:</label>
            <div class="select-with-action">
                <select name="main_supplier_id" id="main_supplier_id" @error('main_supplier_id') style="border-color: red;"@enderror>
                    <option value="">Select a supplier (optional)</option>
                    @foreach ($mainSuppliers as $supplier)
                        <option value="{{ $supplier->id }}" {{ old('main_supplier_id', $item->main_supplier_id) == $supplier->id ? 'selected' : '' }}>{{ $supplier->name }} — {{ $supplier->partyGroup->name }}</option>
                    @endforeach
                </select>
                <x-quick-add-button entity="supplier" target="main_supplier_id" label="Supplier" />
            </div>
            @error('main_supplier_id') <span class="text-red-600">{{ $message }}</span> @enderror
            @if ($mainSuppliers->isEmpty())
                <span class="text-sm">Create a Party Group with type Supplier to add a supplier here.</span>
            @endif
        </div>

        <div class="inputdiv">
            <label for="godown_id" class="block text-sm font-medium text-gray-700">Godown: </label>
            <div class="select-with-action">
                <select name="godown_id" id="godown_id" @error('godown_id') style="border-color: red;"@enderror>
                    @foreach ($godowns as $godown)
                        <option value="{{ $godown->id }}" {{ $godown->id == $item->godown_id ? 'selected' : '' }}>{{$godown->name}}</option>
                    @endforeach
                </select>
                <x-quick-add-button entity="godown" target="godown_id" label="Godown" />
            </div>
            @error('godown_id')
                <span class="text-red-600">{{$message}}</span>_id
            @enderror
        </div>
        <div class="inputdiv">
            <label for="location" class="block text-sm font-medium text-gray-700">Location: </label>
            <input type="text" name="location" value="{{ $item->location }}" id="location" @error('location') style="border-color: red;"@enderror>
            @error('location')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="status" class="block text-sm font-medium text-gray-700">Status: </label>
            <input type="hidden" name="status" value="0">
            <input type="checkbox" class="w-4 h-4" id="statusbox" name="status" value="1" {{ $item->status ? 'checked' : '' }} @error('status') style="border-color: red;" @enderror>
            <label for="status" id="status" class="block text-sm font-medium {{ $item->status ? 'text-green-700' : 'text-red-600' }}">{{ $item->status ? 'Active' : 'Inactive' }}</label>
            @error('status')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        <input class="btn" type="submit" value="Submit">
    </form>

    </div>
</x-Layout>