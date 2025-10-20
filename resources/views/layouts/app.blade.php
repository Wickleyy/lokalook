<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Local Look')</title>

    <meta name="description" content="@yield('descrption', 'Temukan koleksi eksklusif fashion yang memadukan tren terkini dengan keindahan budaya lokal Nusantara.')">
    <meta property="og:title" content="@yield('title', 'Local Look')">
    <meta property="og:description" content="@yield('description', 'Temukan koleksi eksklusif fashion yang memadukan tren terkini dengan keindahan budaya lokal Nusantara.')">
    <meta property="og:image" content="@yield('og_image', asset('lokalook-og-image.jpg'))"> {{-- Buat gambar default --}}
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">

    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-nude text-dark-coffee font-body">

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @stack('scripts')
</body>
</html>
