<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ProductHub</title>
    <link rel="stylesheet" href="{{ asset("assets/css/bootstrap.min.css") }}">
    <script src="{{ asset("assets/js/bootstrap.js") }}"></script>
</head>
<body>
    <header>
        <nav class="navbar navbar-nav bg-dark">
            <a href="{{ route('articles.index') }}" class="navbar-brand text-info fw-bold">&#x2604;ProductHub&#9732;</a>
        </nav>
    </header>
    @yield("content")
</body>
</html>