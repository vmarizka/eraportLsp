<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LSP ERAPORT</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    
</head>
<body>
    <div class="header">
        <img src="{{ asset('assets/img/smkn1cibinong.png') }}" alt="" class="badge">
        <img src="{{ asset('assets/img/smkhebat.jpg') }}" alt="" class="banner">
    </div>

    <div class="sidebar">
        @if (session('role') == 'Walas')
            <a href="/nilai-raport/create">Input Nilai Raport</a>
            <a href="/nilai-raport/index">Lihat Nilai Raport</a>
        @else
        <a href="/nilai-raport/show">Lihat Nilai Raport</a>
        @endif
        <a href="/logout">Logout</a>
    </div>

    <div class="container">
        @yield('name')
        <div class="greet">
            <h3 class="">Hallo {{ session('nama') }}</h3>
        </div>

    </div>
        <div style="text-align: center;">
            @yield('content')
        </div>
</body>
</html>