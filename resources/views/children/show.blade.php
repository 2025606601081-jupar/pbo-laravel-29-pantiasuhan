@extends('layouts.app')
@section('title', $child->full_name)
@section('content')
<div class="page-heading"><div><a class="back-link" href="{{ route('children.index') }}">← Kembali ke daftar</a><h1>{{ $child->full_name }}</h1><p class="muted">{{ $child->code }} · {{ $domain->age() }} tahun · {{ ucfirst(str_replace('_', ' ', $domain->sponsorshipCategory())) }}</p></div>
    @if (in_array(auth()->user()->role, ['admin', 'manager'], true))<a class="button secondary" href="{{ route('children.edit', $child) }}">Ubah data</a>@endif
</div>
<section class="stats-grid compact">
    <article class="stat-card"><span>Status pengasuhan</span><strong class="small-stat">{{ ucfirst($child->status) }}</strong><small>Masuk {{ $child->admission_date->format('d M Y') }}</small></article>
    <article class="stat-card"><span>Kebutuhan bulanan</span><strong class="small-stat">Rp{{ number_format($child->monthly_need, 0, ',', '.') }}</strong><small>Pendanaan tercatat: {{ number_format($domain->fundingPercentage(), 1) }}%</small></article>
    <article class="stat-card"><span>Catatan pendidikan</span><strong class="small-stat">{{ $child->educationRecords->count() }}</strong><small>Riwayat sekolah</small></article>
    <article class="stat-card"><span>Pemeriksaan kesehatan</span><strong class="small-stat">{{ $child->healthRecords->count() }}</strong><small>Catatan medis</small></article>
</section>
<div class="two-col">
    <section class="panel"><div class="section-heading"><h2>Pendidikan</h2>@if (in_array(auth()->user()->role, ['admin', 'manager'], true))<a href="{{ route('education.create') }}">Tambah data →</a>@endif</div>
        @forelse ($child->educationRecords as $record)<div class="list-row"><div><strong>{{ $record->school_name }}</strong><small>{{ $record->grade }} · {{ $record->academic_year ?? 'Tahun ajaran tidak dicatat' }}</small></div><span class="badge neutral">{{ ucfirst($record->status) }}</span></div>@empty<p class="muted">Belum ada data pendidikan.</p>@endforelse
    </section>
    <section class="panel"><div class="section-heading"><h2>Kesehatan</h2>@if (in_array(auth()->user()->role, ['admin', 'manager'], true))<a href="{{ route('health.create') }}">Tambah data →</a>@endif</div>
        @forelse ($child->healthRecords as $record)<div class="list-row"><div><strong>{{ $record->recorded_at->format('d M Y') }}</strong><small>{{ $record->weight_kg ?? '—' }} kg · {{ $record->height_cm ?? '—' }} cm · Imunisasi {{ $record->vaccinations_complete ? 'lengkap' : 'perlu tindak lanjut' }}</small></div><span class="badge {{ $record->medical_priority === 'high' ? 'danger' : 'success' }}">{{ $record->medical_priority === 'high' ? 'Prioritas tinggi' : 'Rutin' }}</span></div>@empty<p class="muted">Belum ada catatan pemeriksaan.</p>@endforelse
    </section>
</div>
<section class="panel"><div class="section-heading"><h2>Donatur tetap</h2><a href="{{ route('sponsorships.index') }}">Kelola alokasi →</a></div>
    @forelse ($child->sponsorships as $sponsorship)<div class="list-row"><div><strong>{{ $sponsorship->sponsor->name }}</strong><small>{{ ucfirst($sponsorship->frequency) }} · jatuh tempo {{ $sponsorship->next_due_date->format('d M Y') }}</small></div><span>Rp{{ number_format($sponsorship->amount, 0, ',', '.') }}</span></div>@empty<p class="muted">Belum ada alokasi donatur.</p>@endforelse
</section>
@endsection
