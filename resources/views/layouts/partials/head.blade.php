<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>{{ isset($title) ? $title.' | ' : '' }}{{ config('library.name') }}</title>
{{-- Dijalankan sebelum halaman digambar supaya mode gelap tidak berkedip putih. --}}
<script>document.documentElement.dataset.theme = localStorage.getItem('theme') ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')</script>
@vite(['resources/css/app.css', 'resources/js/app.js'])
