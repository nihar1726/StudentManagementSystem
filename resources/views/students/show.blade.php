<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $student->name }} Details</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        .container { max-width: 800px; margin: auto; }
        .card { border: 1px solid #ccc; padding: 1.5rem; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student Details</h1>
        <div class="card">
            <h2>{{ $student->name }}</h2>
            <p><strong>Favorite Movie:</strong> {{ $student->fav_movie }}</p>
            <p><strong>Favorite Actor:</strong> {{ $student->fav_actor }}</p
        </div>
        <p><a href="{{ route('students.index') }}">Back to All Students</a></p>
    </div>
</body>
</html>