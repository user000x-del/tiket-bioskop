<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Bioskop</title>
</head>
<body>
    <h1>Sedang Tayang</h1>

    @forelse ($movies as $movie)
    <h2>{{$movie->title}} ({{$movie->age_rating}})</h2>
    <p>{{$movie->duration_minutes}} menit</p>
    <p>{{$movie->synopsis}}</p>

    @empty
        <p>Belum ada film.</p>
    @endforelse
</body>
</html>