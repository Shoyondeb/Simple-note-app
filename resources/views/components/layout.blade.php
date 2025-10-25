<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-50 min-h-screen">
        <!-- Navbar -->
        <nav class="w-full bg-blue-800 shadow">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div class="flex justify-between h-16 items-center">
                                <div class="flex space-x-4">
                                        <a href="{{ route('note.index') }}"
                                                class="text-white px-3 py-2 rounded hover:bg-sky-700 transition">Back</a>
                                        <a href="{{ route('note.index') }}"
                                                class="text-white px-3 py-2 rounded hover:bg-sky-700 transition">Home</a>
                                        <a href="#"
                                                class="text-white px-3 py-2 rounded hover:bg-sky-700 transition">About</a>
                                        <a href="#"
                                                class="text-white px-3 py-2 rounded hover:bg-sky-700 transition">Contact</a>
                                        <a href="#"
                                                class="text-white px-3 py-2 rounded hover:bg-sky-700 transition">More</a>
                                </div>
                        </div>
                </div>
        </nav>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                {{ $slot }}
        </main>
</body>

</html>