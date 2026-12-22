<x-Layout>
    <div class=" w-4/5 m-auto p-10">
    <h1>Add New VoucherItem</h1>

    <form action="{{ route('voucherItem.update', $voucherItem) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="inputdiv">
            <label for="voucher_entry_id" class="block text-sm font-medium text-gray-700">Voucher No: </label>
            <div class="select-with-action">
                <select type="text" value="{{ $voucherItem->voucher_entry_id }}" name="voucher_entry_id" id="voucher_entry_id" @error('voucher_entry_id') style="border-color: red;"@enderror onchange="updateForm()">
                @foreach ($voucherEntries as $voucherEntry)
                    <option value="{{ $voucherEntry->id }}" {{ $voucherItem->voucher_entry_id == $voucherEntry->id ? 'selected' : '' }}>{{$voucherEntry->voucher_no}}</option>
                @endforeach
                </select>
                <x-quick-add-button entity="voucher_entry" target="voucher_entry_id" label="Voucher Entry" />
            </div>
            @error('voucher_entry_id')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="item_id" class="block text-sm font-medium text-gray-700">Item: </label>
            <div class="select-with-action">
                <select type="text" name="item_id" value="{{ $voucherItem->item_id }}" id="item_id" @error('item_id') style="border-color: red;"@enderror onchange="updateUOM(this)">
                    <option value="">Select an Item</option>
                    @foreach ($items as $item)
                        <option value="{{ $item->id }}" data-uom="{{ $item->uom->name }}" {{ $voucherItem->item_id == $item->id ? 'selected' : '' }}>{{$item->code}}</option>
                    @endforeach
                </select>
                <x-quick-add-button entity="item" target="item_id" label="Item" />
            </div>
            @error('item_id')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        <div class="inputdiv">
            <label for="quantity" class="block text-sm font-medium text-gray-700">Quantity: </label>
            <input type="text" name="quantity" value="{{ old('quantity', $voucherItem->quantity) }}" id="quantity" @error('quantity') style="border-color: red;"@enderror>
            @error('quantity')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        <div class="inputdiv">
            <label for="uom" class="block text-sm font-medium text-gray-700">UOM: </label>
            <input type="text" name="uom" value="{{ old('uom', $voucherItem->uom) }}" id="uom" @error('uom') style="border-color: red;"@enderror>
            @error('uom')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        
        <div class="inputdiv">
            <label for="rate" class="block text-sm font-medium text-gray-700">Rate: </label>
            <input type="text" name="rate" value="{{ old('rate', $voucherItem->rate) }}" id="rate" @error('rate') style="border-color: red;"@enderror>
            @error('rate')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
    
        <div class="inputdiv">
        <input class="btn float-left" type="submit" value="Submit">
        </div>
    </form>
    </div>
</x-Layout>