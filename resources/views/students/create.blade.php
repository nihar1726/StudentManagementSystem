<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        .container { max-width: 800px; margin: auto; }
        form { display: flex; flex-direction: column; gap: 1rem; }
        input { padding: 0.5rem; border: 1px solid #ccc; border-radius: 4px; }
        button { padding: 0.75rem; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; font-size: 0.8em; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Add New Student</h1>
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <div>
                <label for="name">Name:</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}">
                @error('name')
                    <p class="error"><strong>{{ $message }}</strong></p>
                @enderror
            </div>
            <div>
                <label for="fav_movie">Favorite Movie:</label>
                <input type="text" id="fav_movie" name="fav_movie" value="{{ old('fav_movie') }}">
                @error('fav_movie')
                    <p class="error"><strong>{{ $message }}</strong></p>
                @enderror
            </div>
            <div>
                <label for="fav_actor">Favorite Actor:</label>
                <input type="text" id="fav_actor" name="fav_actor" value="{{ old('fav_actor') }}">
                @error('fav_actor')
                    <p class="error"><strong>{{ $message }}</strong></p>
                @enderror
            </div>
            <button type="submit">Save Student</button>
        </form>
        <p><a href="{{ route('students.index') }}">Back to Students</a></p>
    </div>
</body>
</html>

