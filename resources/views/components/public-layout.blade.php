@props(['title' => 'Beranda'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ trim($title . ' | Pustaka Kampus') }}</title>
    <meta name="description" content="Portal Perpustakaan Kampus Politeknik Negeri Banjarmasin">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-surface text-on-surface antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-primary focus:px-4 focus:py-2 focus:text-on-primary">Lewati ke konten</a>
    <div class="min-h-screen flex flex-col">
        <x-public.navbar />
        <main id="konten-utama" class="flex-1">
            {{ $slot }}
        </main>
        <x-public.footer />
    </div>
    <x-toast />
</body>
</html>
