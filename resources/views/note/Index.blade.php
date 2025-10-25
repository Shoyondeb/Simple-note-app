<x-layout>
    <div class="max-w-4xl mx-auto p-6">
        <!-- Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">My Notes</h1>
            <a href="{{ route('note.create') }}" class="px-4 py-2 bg-emerald-500 text-white rounded shadow hover:bg-emerald-600 transition">
                + Create Note
            </a>
        </div>

        <!-- Flash message -->
        @if(Session::has('message'))
        <p class="mb-4 p-3 bg-blue-100 text-blue-800 rounded shadow">
            {{ Session::get('message') }}
        </p>
        @endif

        <!-- Notes Grid -->
        <div class="grid gap-6 md:grid-cols-2">
            @foreach($note as $notes)
            <div class="bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
                <h2 class="text-lg font-semibold text-gray-700 mb-2">{{ $notes->note_title }}</h2>
                <p class="text-gray-600 mb-4 whitespace-pre-line">{{ $notes->notes }}</p>
                <div class="flex gap-2">
                    <a href="{{ route('note.show', $notes) }}" class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 transition">Show</a>
                    <a href="{{ route('note.edit', $notes->id) }}" class="px-3 py-1 bg-yellow-400 text-white rounded hover:bg-yellow-500 transition">Edit</a>
                    <form action="{{ route('note.destroy', $notes->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 transition">Delete</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</x-layout>

<script setup>
    const props = defineProps({
        note: Array,
    })
</script>