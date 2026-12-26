<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dear Film Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booth.css') }}">
</head>
<body class="landing">
    <nav class="navbar px-4">
        <a class="brand" href="{{ route('home') }}">✦ Dear Film Studio</a>
        <div class="d-flex gap-3">
            <a href="{{ route('guide') }}">Panduan</a>
            <a href="{{ route('gallery') }}">Galeri</a>
        </div>
    </nav>
    <main class="hero">
        <div class="film-row film-top" aria-hidden="true">
            @foreach(range(1, 5) as $i)
                <div class="mini-film"><i>✦</i><i>♡</i><i>✧</i><i>♡</i></div>
            @endforeach
        </div>
        <div class="hero-center">
            <small>✦ &nbsp; SEOUL INSPIRED · EST. 2026 &nbsp; ✦</small>
            <h1>Dear Film<br>Studio</h1>
            <a class="start-disc" href="{{ route('guide') }}">Mulai <span>↗</span></a>
            <p>Abadikan momenmu dalam satu strip.</p>
        </div>
        <div class="film-row film-bottom" aria-hidden="true">
            @foreach(range(1, 5) as $i)
                <div class="mini-film"><i>♡</i><i>✧</i><i>✦</i><i>♡</i></div>
            @endforeach
        </div>
    </main>
</body>
</html>
