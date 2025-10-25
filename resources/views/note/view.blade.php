<x-layout>
    <div class="max-w-lg mx-auto p-6 bg-white rounded-lg shadow mt-10">
        <h2 class="text-2xl font-bold mb-4 text-gray-700">View Note</h2>

        <div class="mb-4">
            <h3 class="text-lg font-semibold text-gray-600 mb-1">Title:</h3>
            <p class="text-gray-800">{{ $id->note_title }}</p>
        </div>

        <div>
            <h3 class="text-lg font-semibold text-gray-600 mb-1">Content:</h3>
            <p class="text-gray-800 whitespace-pre-line">{{ $id->notes }}</p>
        </div>

        <div class="mt-6">
            <a href="{{ route('note.index') }}"
                class="px-4 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 transition">Back</a>
        </div>
    </div>
</x-layout>