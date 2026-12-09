@extends('layouts.app')
@section('title', 'Ringkasan')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">DASHBOARD</div><h1>Ringkasan operasional</h1><p class="muted">Pantau kebutuhan anak, pendanaan, kesehatan, dan persediaan.</p></div>
    @if (in_array(auth()->user()->role, ['admin', 'manager'], true))<a class="button primary" href="{{ route('children.create') }}">+ Anak asuh</a>@endif
</div>
<section class="stats-grid">
    <article class="stat-card"><span>Anak asuh aktif</span><strong>{{ $childrenCount }}</strong><a href="{{ route('children.index') }}">Lihat data →</a></article>
    <article class="stat-card"><span>Donatur tetap aktif</span><strong>{{ $sponsorCount }}</strong><a href="{{ route('sponsorships.index') }}">Lihat alokasi →</a></article>
    <article class="stat-card"><span>Komitmen bulanan</span><strong>Rp{{ number_format($monthlyFunding, 0, ',', '.') }}</strong><a href="{{ route('reports.index') }}">Buka laporan →</a></article>
    <article class="stat-card"><span>Stok perlu perhatian</span><strong>{{ $lowStock->count() }}</strong><a href="{{ route('logistics.index') }}">Lihat logistik →</a></article>
</section>
<div class="two-col">
    <section class="panel">
        <div class="section-heading"><h2>Stok minimum</h2><a href="{{ route('logistics.index') }}">Semua logistik</a></div>
        @forelse ($lowStock as $item)
            <div class="list-row"><div><strong>{{ $item->name }}</strong><small>{{ $item->category }} · {{ $item->quantity }} {{ $item->unit }} tersisa</small></div><span class="badge warning">Min. {{ $item->low_stock_threshold }}</span></div>
        @empty<p class="muted">Semua stok berada di atas batas minimum.</p>@endforelse
    </section>
    <section class="panel">
        <div class="section-heading"><h2>Prioritas kesehatan</h2><a href="{{ route('health.index') }}">Data kesehatan</a></div>
        @forelse ($medicalPriority as $record)
            <div class="list-row"><div><strong>{{ $record->child?->full_name ?? 'Anak tidak tersedia' }}</strong><small>{{ $record->recorded_at->format('d M Y') }} · tindak lanjut diperlukan</small></div><span class="badge danger">Prioritas tinggi</span></div>
        @empty<p class="muted">Belum ada pemeriksaan prioritas tinggi.</p>@endforelse
    </section>
</div>
@endsection
