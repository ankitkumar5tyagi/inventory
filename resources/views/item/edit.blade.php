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
                <button class="btn" type="button" id="addUOMButton">+ Add UOM</button>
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
                <button class="btn" type="button" id="addGroupButton">+ Add Group</button>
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
                <button class="btn" type="button" id="addCategoryButton">+ Add Category</button>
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
            <label for="opening_price" class="block text-sm font-medium text-gray-700">Opening Price: </label>
            <input type="text" name="opening_price" value="{{ $item->opening_price }}" id="opening_price" @error('opening_price') style="border-color: red;"@enderror>
            @error('opening_price')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="reorder_level" class="block text-sm font-medium text-gray-700">Reorder Level: </label>
            <input type="text" name="reorder_level" value="{{ $item->reorder_level }}" id="reorder_level" @error('category_id') style="border-color: red;"@enderror>
            @error('reorder_level')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        
        <div class="inputdiv">
            <label for="godown_id" class="block text-sm font-medium text-gray-700">Godown: </label>
            <div class="select-with-action">
                <select name="godown_id" id="godown_id" @error('godown_id') style="border-color: red;"@enderror>
                    @foreach ($godowns as $godown)
                        <option value="{{ $godown->id }}" {{ $godown->id == $item->godown_id ? 'selected' : '' }}>{{$godown->name}}</option>
                    @endforeach
                </select>
                <button class="btn" type="button" id="addGodownButton">+ Add Godown</button>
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
            <input type="checkbox" class="w-4 h-4" id="statusbox" name="status" value="1" checked @error('status') style="border-color: red;" @enderror>
            <label for="status" id="status" class="block text-sm font-medium text-green-700">Active! </label>
            @error('status')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>
        <input class="btn" type="submit" value="Submit">
    </form>

        <dialog id="uomDialog" class="modal" aria-labelledby="uomDialogTitle">
            <h2 id="uomDialogTitle">Add unit of measure</h2>
            <p class="modal-help">Enter the new UOM details.</p>
            <form id="uomQuickForm" action="{{ route('uom.store') }}" method="POST">
                @csrf
                <div class="inputdiv">
                    <label for="uomName">Name</label>
                    <input id="uomName" name="name" type="text" required>
                </div>
                <div class="inputdiv">
                    <label for="uomDescription">Description</label>
                    <input id="uomDescription" name="description" type="text" required>
                </div>
                <p class="modal-error" id="uomFormError" role="alert" hidden></p>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" id="cancelUOMButton">Cancel</button>
                    <button class="btn" type="submit" id="saveUOMButton">Save UOM</button>
                </div>
            </form>
        </dialog>

        <dialog id="groupDialog" class="modal" aria-labelledby="groupDialogTitle">
            <h2 id="groupDialogTitle">Add group</h2>
            <p class="modal-help">Enter the new group details.</p>
            <form id="groupQuickForm" action="{{ route('group.store') }}" method="POST">
                @csrf
                <div class="inputdiv">
                    <label for="groupName">Name</label>
                    <input id="groupName" name="name" type="text" required>
                </div>
                <div class="inputdiv">
                    <label for="groupDescription">Description</label>
                    <input id="groupDescription" name="description" type="text" required>
                </div>
                <p class="modal-error" id="groupFormError" role="alert" hidden></p>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" id="cancelGroupButton">Cancel</button>
                    <button class="btn" type="submit" id="saveGroupButton">Save Group</button>
                </div>
            </form>
        </dialog>

        <dialog id="categoryDialog" class="modal" aria-labelledby="categoryDialogTitle">
            <h2 id="categoryDialogTitle">Add category</h2>
            <p class="modal-help">Enter the new category details.</p>
            <form id="categoryQuickForm" action="{{ route('category.store') }}" method="POST">
                @csrf
                <div class="inputdiv">
                    <label for="categoryName">Name</label>
                    <input id="categoryName" name="name" type="text" required>
                </div>
                <div class="inputdiv">
                    <label for="categoryDescription">Description</label>
                    <input id="categoryDescription" name="description" type="text">
                </div>
                <p class="modal-error" id="categoryFormError" role="alert" hidden></p>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" id="cancelCategoryButton">Cancel</button>
                    <button class="btn" type="submit" id="saveCategoryButton">Save Category</button>
                </div>
            </form>
        </dialog>

        <dialog id="godownDialog" class="modal" aria-labelledby="godownDialogTitle">
            <h2 id="godownDialogTitle">Add godown</h2>
            <p class="modal-help">Enter the new godown details.</p>
            <form id="godownQuickForm" action="{{ route('godown.store') }}" method="POST">
                @csrf
                <div class="inputdiv">
                    <label for="godownName">Name</label>
                    <input id="godownName" name="name" type="text" required>
                </div>
                <div class="inputdiv">
                    <label for="godownDescription">Description</label>
                    <input id="godownDescription" name="description" type="text" required>
                </div>
                <p class="modal-error" id="godownFormError" role="alert" hidden></p>
                <div class="modal-actions">
                    <button class="btn btn-secondary" type="button" id="cancelGodownButton">Cancel</button>
                    <button class="btn" type="submit" id="saveGodownButton">Save Godown</button>
                </div>
            </form>
        </dialog>
    </div>
</x-Layout>