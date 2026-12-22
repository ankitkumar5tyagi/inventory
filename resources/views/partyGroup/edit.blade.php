<x-Layout>
    <div class=" w-4/5 m-auto p-10">
    <h1>Update Party Group</h1>

    <form action="{{ route('partyGroup.update', $partyGroup) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="inputdiv">
            <label for="name" class="block text-sm font-medium text-gray-700">Name: </label>
            <input type="text" value="{{ old('name', $partyGroup->name) }}" name="name" id="name" required @error('name') style="border-color: red;"@enderror>
            @error('name')
                <span class="text-red-600">{{$message}}</span>
            @enderror
        </div>

        <div class="inputdiv">
            <label for="type">Party Type:</label>
            <select name="type" id="type" required @error('type') style="border-color: red;"@enderror>
                <option value="">Select a party type</option>
                @foreach ($partyTypes as $type)
                    <option value="{{ $type }}" {{ old('type', $partyGroup->type) === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
            @error('type') <span class="text-red-600">{{ $message }}</span> @enderror
        </div>

        <input class="btn" type="submit" value="Submit">
    </form>
    </div>
</x-Layout>