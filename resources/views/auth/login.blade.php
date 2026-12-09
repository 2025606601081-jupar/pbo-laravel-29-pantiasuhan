@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<section class="login-wrap">
    <div class="login-card">
        <div class="eyebrow">MANAJEMEN PANTI ASUHAN</div>
        <h1>Selamat datang</h1>
        <p class="muted">Masuk untuk mengelola layanan dan kebutuhan anak asuh.</p>
        <form method="post" action="{{ route('login.store') }}" class="stack-form">
            @csrf
            <label>Email<input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"></label>
            <label>Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
            <label class="inline"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="button primary wide" type="submit">Masuk</button>
        </form>
        <p class="muted small">Akun awal tersedia pada README setelah database di-seed.</p>
    </div>
</section>
@endsection
