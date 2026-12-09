@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<div class="page-heading"><div><div class="eyebrow">PELAPORAN & TRANSPARANSI</div><h1>Laporan operasional</h1><p class="muted">Ringkasan pendanaan, kebutuhan anak, dan aktivitas yang tercatat.</p></div><button class="button secondary" onclick="window.print()">Cetak laporan</button></div>
<section class="stats-grid">
    <article class="stat-card"><span>Komitmen donasi bulanan</span><strong>Rp{{ number_format($monthlyFunding, 0, ',', '.') }}</strong></article>
    <article class="stat-card"><span>Donatur aktif</span><strong>{{ $activeSponsors }}</strong></article>
    <article class="stat-card"><span>Barang stok minimum</span><strong>{{ $lowStock }}</strong></article>
    <article class="stat-card"><span>Catatan medis prioritas</span><strong>{{ $priorityHealth }}</strong></article>
</section>
<section class="panel table-panel"><div class="section-heading"><h2>Kebutuhan pendanaan per anak</h2></div><div class="table-wrap"><table><thead><tr><th>Anak</th><th>Kebutuhan bulanan</th><th>Total alokasi aktif</th><th>Cakupan</th></tr></thead><tbody>
@forelse ($children as $child)
    @php($coverage = $child->monthly_need > 0 ? round(((int) $child->funded_amount / (int) $child->monthly_need) * 100, 2) : 0)
    <tr><td><strong>{{ $child->full_name }}</strong><small>{{ $child->code }}</small></td><td>Rp{{ number_format($child->monthly_need, 0, ',', '.') }}</td><td>Rp{{ number_format($child->funded_amount ?? 0, 0, ',', '.') }}</td><td><div class="progress"><span style="width: {{ min(100, $coverage) }}%"></span></div><small>{{ $coverage }}%</small></td></tr>
@empty<tr><td colspan="4" class="empty">Belum ada anak asuh aktif.</td></tr>@endforelse
</tbody></table></div></section>
<section class="panel table-panel"><div class="section-heading"><h2>Jejak aktivitas terbaru</h2></div><div class="table-wrap"><table><thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Catatan</th></tr></thead><tbody>
@forelse ($activities as $activity)<tr><td>{{ $activity->created_at->format('d M Y H:i') }}</td><td>{{ $activity->user?->name ?? 'Sistem' }}</td><td><span class="badge neutral">{{ ucfirst($activity->action) }}</span></td><td>{{ $activity->description }}</td></tr>@empty<tr><td colspan="4" class="empty">Belum ada aktivitas.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
