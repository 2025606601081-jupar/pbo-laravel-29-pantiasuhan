<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · PantiAsuh</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
<header class="topbar">
    <a class="brand" href="{{ route('dashboard') }}">Panti<span>Asuh</span></a>
    <nav>
        <a href="{{ route('dashboard') }}">Ringkasan</a>
        <a href="{{ route('children.index') }}">Anak Asuh</a>
        <a href="{{ route('education.index') }}">Pendidikan</a>
        <a href="{{ route('health.index') }}">Kesehatan</a>
        <a href="{{ route('sponsors.index') }}">Donatur</a>
        <a href="{{ route('sponsorships.index') }}">Alokasi</a>
        <a href="{{ route('logistics.index') }}">Logistik</a>
        <a href="{{ route('reports.index') }}">Laporan</a>
    </nav>
    <div class="user-menu"><span>{{ auth()->user()->name }} · {{ ucfirst(auth()->user()->role) }}</span>
        <form method="post" action="{{ route('logout') }}">@csrf<button class="link-button" type="submit">Keluar</button></form>
    </div>
</header>
@endauth
<main class="container">
    @if (session('success'))<div class="alert success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert danger"><strong>Periksa kembali data:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @yield('content')
</main>
<footer class="footer">Sistem Manajemen Panti Asuhan · Muhammad Zufar Ausath (29)</footer>
</body>
</html>
