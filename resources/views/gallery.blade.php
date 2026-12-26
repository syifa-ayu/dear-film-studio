<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gallery · Dear Film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/booth.css') }}">
</head>
<body>
    <nav class="navbar px-4">
        <a class="brand" href="{{ route('booth') }}">✦ Dear Film Studio</a>
        <a href="{{ route('booth') }}">Back to booth</a>
    </nav>
    <main class="container py-4">
        <h1>Film Gallery</h1>
        <p>Galeri bersama: semua foto yang disimpan dapat dilihat pengunjung situs.</p>
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        <div class="row g-3">
            @forelse($sessions as $session)
                <div class="col-6 col-md-3">
                    <div class="panel">
                        <img class="img-fluid" src="{{ asset('storage/' . $session->path) }}" alt="Photo strip">
                        <p class="mt-2">{{ $session->caption ?: 'Dear Film' }}</p>
                        @if(app()->environment('local'))
                            <form method="POST" action="{{ route('gallery.destroy', $session->id) }}"
                                  onsubmit="return confirm('Hapus foto ini secara permanen?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus foto</button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <p>Belum ada foto.</p>
            @endforelse
        </div>
        {{ $sessions->links('pagination::bootstrap-5') }}
    </main>
</body>
</html>
