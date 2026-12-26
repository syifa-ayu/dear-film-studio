<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dear Film Studio</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booth.css') }}">
</head>
<body>
    <nav class="navbar px-4">
        <a class="brand" href="{{ route('booth') }}">✦ Dear Film Studio</a>
        <a href="{{ route('gallery') }}">Gallery ↗</a>
    </nav>

    <main class="container py-4">
        <header class="text-center mb-4">
            <small>SEOUL INSPIRED · PHOTO BOOTH</small>
            <h1>Make a little memory.</h1>
        </header>

        <section id="capture-stage" class="studio-stage">
            <div class="panel">
                    <fieldset class="mb-4">
                        <legend class="fs-6">Jumlah foto</legend>
                        <div class="choice-grid" id="count-choices">
                            @foreach ([1 => 'Single shot', 2 => 'Mini strip', 4 => 'Classic Korean', 6 => 'Film collection'] as $n => $label)
                                <label class="choice-card">
                                    <input type="radio" name="shots" value="{{ $n }}" {{ $n === 4 ? 'checked' : '' }}>
                                    <span class="count-icon">{{ str_repeat('▰ ', $n) }}</span>
                                    <strong>{{ $n }} foto</strong><small>{{ $label }}</small>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                <div class="camera">
                    <video id="video" autoplay playsinline muted></video>
                    <div id="count"></div>
                    <span id="hint">Camera preview</span>
                </div>
                <div class="d-flex gap-2 mt-3 flex-wrap justify-content-center">
                    <button class="btn booth-btn" id="start">Enable camera</button>
                    <button class="btn booth-btn" id="shoot" disabled>Start 4 photos</button>
                    <button class="btn btn-outline-dark" id="stop" disabled>Stop</button>
                </div>
            </div>
        </section>
        <section id="lab-stage" class="studio-stage d-none">
            <div class="panel">
                <h2>Film Lab</h2>
                <p>Choose your frame and filter.</p>
                <div class="lab-preview"><canvas id="strip" class="d-none"></canvas></div>
                    <label for="frame">Frame</label>
                    <select class="form-select mb-3" id="frame">
                        <option value="lavender">Lavender Film Club</option>
                        <option value="cinema">Cinematic REC</option>
                        <option value="airmail">Dear Postcard</option>
                        <option value="heart">Little Heart Polaroid</option>
                        <option value="editorial">Editorial Mono</option>
                        <option value="contact">Analog Contact</option>
                    </select>
                    <label for="filter">Filter</label>
                    <select class="form-select mb-3" id="filter">
                        <option value="original">Original</option>
                        <option value="clean">Clean Girl</option>
                        <option value="midnight">Midnight Flash</option>
                        <option value="vintage">Vintage 90s</option>
                        <option value="warm">Warm Glow</option>
                        <option value="angel">Angelcore</option>
                        <option value="vhs">Old VHS</option>
                        <option value="mono">Editorial Mono</option>
                        <option value="dream">Soft Daydream</option>
                        <option value="moon">Moonlight</option>
                    </select>
                    <label for="caption">Caption</label>
                    <input class="form-control mb-3" id="caption" maxlength="60" placeholder="Dear memories">
                <div class="d-flex gap-2 mt-3 flex-wrap">
                    <button class="btn booth-btn" id="download" disabled>Download PNG</button>
                    <button class="btn btn-outline-dark" id="save" disabled>Save to gallery</button>
                    <button class="btn btn-outline-dark" id="redo">Foto ulang</button>
                </div>
            </div>
        </section>
        <p id="status" class="mt-2 mb-0 text-center" role="status"></p>
    </main>
    <script src="{{ asset('js/booth.js') }}"></script>
</body>
</html>
