@extends('layouts.app')
@section('title', 'Anak Asuh')
@section('content')
<div class="page-heading"><div><div class="eyebrow">DATA PENGASUHAN</div><h1>Anak Asuh</h1><p class="muted">Data utama, kondisi pengasuhan, dan kebutuhan setiap anak.</p></div>
    @if (in_array(auth()->user()->role, ['admin', 'manager'], true))<a class="button primary" href="{{ route('children.create') }}">+ Anak asuh</a>@endif
</div>
<section class="panel">
    <form method="get" class="filters">
        <input type="search" name="q" placeholder="Cari nama atau kode anak..." value="{{ request('q') }}">
        <select name="status"><option value="">Semua status</option><option value="active" @selected(request('status') === 'active')>Aktif</option><option value="graduated" @selected(request('status') === 'graduated')>Lulus</option><option value="inactive" @selected(request('status') === 'inactive')>Tidak aktif</option></select>
        <select name="gender"><option value="">Semua gender</option><option value="male" @selected(request('gender') === 'male')>Laki-laki</option><option value="female" @selected(request('gender') === 'female')>Perempuan</option></select>
        <button class="button primary" type="submit">Terapkan filter</button>
    </form>
    <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Nama</th><th>Umur</th><th>Kelompok</th><th>Status</th><th>Kebutuhan / bulan</th><th></th></tr></thead><tbody>
    @forelse ($children as $child)
        <tr><td><span class="code">{{ $child->code }}</span></td><td><strong>{{ $child->full_name }}</strong><small>{{ $child->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</small></td><td>{{ $child->birth_date->age }} th</td><td>{{ $child->birth_date->age < 6 ? 'Balita' : 'Usia sekolah' }}</td><td><span class="badge {{ $child->status === 'active' ? 'success' : 'neutral' }}">{{ ucfirst($child->status) }}</span></td><td>Rp{{ number_format($child->monthly_need, 0, ',', '.') }}</td><td><a href="{{ route('children.show', $child) }}">Detail →</a></td></tr>
    @empty<tr><td colspan="7" class="empty">Tidak ada anak yang cocok dengan pencarian.</td></tr>@endforelse
    </tbody></table></div>
    <div class="pagination">{{ $children->links() }}</div>
</section>
@endsection
