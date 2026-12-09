<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tokoonline</title>
    <link href="{{ asset('css/admin-mobile.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/anim3d.css') }}">
</head>
<body>

    <nav>
        <a href="{{ route('backend.beranda') }}">Beranda</a> |
        <a href="#">User</a> |
        <a href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">Keluar</a>
    </nav>

    <p></p>

    <!-- @yieldAwal -->
    @yield('content')
    <!-- @yieldAkhir -->

    <!-- keluarApp -->
    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none">
        @csrf
    </form>
    <!-- keluarAppEnd -->

    <script src="{{ asset('js/scroll-reveal.js') }}"></script>
    @include('partials.flash-toast')
    <script src="{{ asset('js/anim3d.js') }}" defer></script>
</body>
</html>
