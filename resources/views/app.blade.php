<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>HaLong24h - Villa & Homestay cao cấp tại Hạ Long</title>
        <meta name="description" content="Đặt phòng villa, homestay và du thuyền Vịnh Hạ Long. Dịch vụ du lịch 5 sao tại Vịnh Hạ Long.">

        <!-- Open Graph -->
        <meta property="og:type" content="website">
        <meta property="og:url" content="{{ url('/') }}">
        <meta property="og:title" content="HaLong24h - Villa & Homestay cao cấp tại Hạ Long">
        <meta property="og:description" content="Đặt phòng villa, homestay và du thuyền Vịnh Hạ Long. Dịch vụ du lịch 5 sao tại Vịnh Hạ Long, Quảng Ninh.">
        <meta property="og:image" content="{{ asset('storage/cruises/heritage.jpg') }}">
        <meta property="og:site_name" content="HaLong24h">

        <!-- Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-DKCQCNBRHV"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', 'G-DKCQCNBRHV');
        </script>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        @routes
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @inertiaHead
    </head>
    <body class="font-body antialiased">
        @inertia
    </body>
</html>
