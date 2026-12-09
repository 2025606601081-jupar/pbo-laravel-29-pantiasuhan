@extends('layouts.app')
@section('title', 'Logistik')
@section('content')
<div class="page-heading"><div><div class="eyebrow">OPERASIONAL PANTI</div><h1>Kebutuhan logistik</h1><p class="muted">Kelola persediaan, batas minimum, dan distribusi barang.</p></div>
    @if (in_array(auth()->user()->role, ['admin', 'manager'], true))<div class="button-row"><a class="button secondary" href="{{ route('logistics.distributions.create') }}">Catat distribusi</a><a class="button primary" href="{{ route('logistics.items.create') }}">+ Barang</a></div>@endif
</div>
<section class="panel table-panel"><div class="section-heading"><h2>Persediaan</h2></div><div class="table-wrap"><table><thead><tr><th>Barang</th><th>Kategori</th><th>Stok</th><th>Batas minimum</th><th>Kedaluwarsa</th><th>Status</th>@if (in_array(auth()->user()->role, ['admin', 'manager'], true))<th>Aksi</th>@endif</tr></thead><tbody>
@forelse ($items as $item)
    @php($stock = new \App\Domain\Logistics\LogisticsStockController((int) $item->quantity, (int) $item->low_stock_threshold))
    <tr><td><strong>{{ $item->name }}</strong></td><td>{{ $item->category }}</td><td>{{ $item->quantity }} {{ $item->unit }}</td><td>{{ $item->low_stock_threshold }} {{ $item->unit }}</td><td>{{ $item->expires_at?->format('d M Y') ?? '—' }}</td><td><span class="badge {{ $stock->isLowStock() ? 'warning' : 'success' }}">{{ $stock->isLowStock() ? 'Perlu restok' : 'Aman' }}</span></td>
    @if (in_array(auth()->user()->role, ['admin', 'manager'], true))<td class="actions"><a href="{{ route('logistics.items.edit', $item) }}">Ubah</a><form method="post" action="{{ route('logistics.items.destroy', $item) }}" onsubmit="return confirm('Hapus barang ini?')">@csrf @method('DELETE')<button class="link-button danger-text">Hapus</button></form></td>@endif</tr>
@empty<tr><td colspan="7" class="empty">Belum ada barang logistik.</td></tr>@endforelse
</tbody></table></div><div class="pagination">{{ $items->links() }}</div></section>
<section class="panel table-panel"><div class="section-heading"><h2>Distribusi terakhir</h2></div><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Barang</th><th>Penerima</th><th>Jumlah</th><th>Catatan</th></tr></thead><tbody>
@forelse ($distributions as $distribution)<tr><td>{{ $distribution->distributed_at->format('d M Y') }}</td><td>{{ $distribution->item->name }}</td><td>{{ $distribution->child?->full_name ?? 'Distribusi umum' }}</td><td>{{ $distribution->quantity }} {{ $distribution->item->unit }}</td><td>{{ $distribution->notes ?? '—' }}</td></tr>@empty<tr><td colspan="5" class="empty">Belum ada distribusi tercatat.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
