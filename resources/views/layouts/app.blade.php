<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Aplikasi Peminjaman')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    @include('layouts.components.sidebar') {{-- Jika kamu punya sidebar --}}
    
    <div class="content">
        @yield('content')
    </div>
</body>
</html>

