<x-layout>
    <div class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow mt-10">
        <!-- Flash Message -->
        @if(Session::has('message'))
        <p class="mb-4 p-3 bg-blue-100 text-blue-800 rounded shadow">
            {{ Session::get('message') }}
        </p>
        @endif

        <h2 class="text-2xl font-bold mb-6 text-gray-700">Create New Note</h2>

        <form action="{{ route('note.store') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Note Title -->
            <div>
                <label for="title" class="block text-gray-600 font-medium mb-1">Note Title:</label>
                <input type="text" id="title" name="note_title"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-400 focus:outline-none">
                @error('note_title')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Note Content -->
            <div>
                <label for="notes" class="block text-gray-600 font-medium mb-1">Notes:</label>
                <textarea id="notes" name="notes" placeholder="Write the new note"
                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-emerald-400 focus:outline-none h-32"></textarea>
                @error('notes')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex justify-between items-center mt-4">
                <a href="{{ route('note.index') }}"
                    class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">Cancel</a>
                <button type="submit"
                    class="px-4 py-2 bg-emerald-500 text-white rounded hover:bg-emerald-600 transition">Save</button>
            </div>
        </form>
    </div>
</x-layout>