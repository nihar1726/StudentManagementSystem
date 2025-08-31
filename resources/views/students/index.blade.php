<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Students</title>
    <style>
        body { font-family: sans-serif; margin: 2rem; }
        .container { max-width: 800px; margin: auto; }
        .card { border: 1px solid #ccc; padding: 1rem; margin-bottom: 1rem; border-radius: 8px; }
        a { text-decoration: none; color: #007bff; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Student List</h1>
        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif
        <p>
            <a href="{{ route('students.create') }}">Add New Student</a>
        </p>
        
        @foreach($students as $student)
            <div class="card">
                <h3><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></h3>
            </div>
        @endforeach
    </div>
</body>
</html>
