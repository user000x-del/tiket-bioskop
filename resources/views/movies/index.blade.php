<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cineplex</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-950 text-gray-100">
    <main class="max-w-5xl mx-auto p-6">
        <h1 class="text-3xl font-bold mb-6">Sedang Tayang</h1>

        <div class="grid gap-4 md:grid-cols-2">
            @forelse ($movies as $movie)
                <article class="rounded-xl bg-gray-900 p-5">
                    <h2 class="text-xl font-semibold">{{$movie->title}}</h2>
                    <p class="text-sm text-amber-400 my-2">
                        ({{$movie->age_rating}}) - 
                        {{$movie->duration_minutes}} menit
                    </p>
                    <p class="text-gray-400 line-clamp-4">{{$movie->synopsis}}</p>
                </article>
            @empty
                <p>Belum ada film.</p>
            @endforelse
        </div>
    </main>
</body>
</html>