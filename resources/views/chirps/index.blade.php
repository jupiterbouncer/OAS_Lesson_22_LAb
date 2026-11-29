<!DOCTYPE html>
<html>
<head>
    <title>Chirper - All Chirps</title>
    <style>
        body { font-family: sans-serif; margin: 40px; }
        ul { line-height: 1.8; }
    </style>
</head>
<body>
    <h1>Chirper Feed</h1>
    <ul>
        @foreach ($chirps as $chirp)
            <li>{{ $chirp['message'] }}</li>
        @endforeach
    </ul>
</body>
</html>