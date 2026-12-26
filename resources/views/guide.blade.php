<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Panduan · Dear Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booth.css') }}">
</head>
<body>
    <nav class="navbar px-4">
        <a class="brand" href="{{ route('home') }}">← Dear Film Studio</a>
        <a href="{{ route('gallery') }}">Galeri</a>
    </nav>
    <main class="container py-5 text-center">
        <small class="guide-kicker">✦ THE BOOTH GUIDE ✦</small>
        <h1 class="my-3">Cara kerja</h1>
        <p>Kenalan dulu dengan langkah-langkahnya.</p>
        @php
            $steps = [
                ['◎', 'Aktifkan kamera', 'Izinkan akses kamera di browser.'],
                ['◷', 'Siap berpose', 'Empat foto dengan hitung mundur.'],
                ['▣', 'Pilih frame', 'Pilih bingkai Korean vintage.'],
                ['✧', 'Atur filter', 'Pilih tone dan tambahkan caption.'],
                ['♡', 'Lihat hasil', 'Cek strip atau ulangi sesi.'],
                ['↓', 'Simpan foto', 'Unduh PNG atau simpan ke galeri bersama.'],
            ];
        @endphp
        <div class="row g-3 justify-content-center my-4">
            @foreach($steps as [$symbol, $title, $desc])
                <div class="col-6 col-md-4">
                    <article class="guide-card h-100 text-start">
                        <small>0{{ $loop->iteration }}</small>
                        <div class="guide-symbol">{{ $symbol }}</div>
                        <h2>{{ $title }}</h2>
                        <p class="mb-0">{{ $desc }}</p>
                    </article>
                </div>
            @endforeach
        </div>
        <a class="btn booth-btn px-5 py-3" href="{{ route('booth') }}">Masuk ke booth →</a>
    </main>
</body>
</html>
