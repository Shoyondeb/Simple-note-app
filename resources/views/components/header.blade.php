<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="flex justify-evenly bg-blue-800 py-2 text-white w-full">
        <div>
            <button>Home</button>
        </div>
        <div>
            <button>About</button>
        </div>
        <div>
            <button>Gallery</button>
        </div>
        <div>
            <button>Contact</button>
        </div>
        <div>
            <button>Addmission</button>
        </div>
    </div>
    {{$slot}}
</body>

</html>