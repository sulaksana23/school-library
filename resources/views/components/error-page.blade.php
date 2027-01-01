@props(['title'])
<!doctype html>
<html lang="id">
<head>
    @include('layouts.partials.head', ['title' => $title])
</head>
<body class="grid min-h-screen place-items-center p-6">
    <main class="max-w-md">
        <h1 class="text-3xl">{{ $title }}</h1>
        <p class="mt-3 text-muted">{{ $slot }}</p>
        <a href="{{ url('/') }}" class="btn btn-primary mt-5">Ke halaman depan</a>
    </main>
</body>
</html>
