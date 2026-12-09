@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-heading"><div><div class="eyebrow">DATA & PENGELOLAAN</div><h1>{{ $title }}</h1></div>
    @if (!empty($createUrl) && in_array(auth()->user()->role, ['admin', 'manager'], true))<a class="button primary" href="{{ $createUrl }}">+ Tambah data</a>@endif
</div>
<section class="panel table-panel">
    <div class="table-wrap"><table><thead><tr>@foreach ($columns as $label)<th>{{ $label }}</th>@endforeach @if (!empty($actions))<th>Aksi</th>@endif</tr></thead><tbody>
    @forelse ($items as $item)
        <tr>@foreach ($columns as $key => $label)
            @php($value = data_get($item, $key))
            <td>@if (is_bool($value))<span class="badge {{ $value ? 'success' : 'neutral' }}">{{ $value ? 'Ya' : 'Tidak' }}</span>
                @elseif ($value instanceof \Carbon\CarbonInterface){{ $value->format('d M Y') }}
                @else{{ $value ?? '—' }}@endif</td>
        @endforeach
        @if (!empty($actions))<td class="actions">
            @if (in_array(auth()->user()->role, ['admin', 'manager'], true))
                @if (($routePrefix ?? '') === 'sponsorships')
                    <form method="post" action="{{ route($routePrefix.'.destroy', $item) }}" onsubmit="return confirm('Hapus alokasi ini?')">@csrf @method('DELETE')<button class="link-button danger-text">Hapus</button></form>
                @else
                    <a href="{{ route($routePrefix.'.edit', $item) }}">Ubah</a>
                    <form method="post" action="{{ route($routePrefix.'.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button class="link-button danger-text">Hapus</button></form>
                @endif
            @endif
        </td>@endif
        </tr>
    @empty<tr><td colspan="{{ count($columns) + (!empty($actions) ? 1 : 0) }}" class="empty">Belum ada data untuk ditampilkan.</td></tr>@endforelse
    </tbody></table></div>
    @if (method_exists($items, 'links'))<div class="pagination">{{ $items->links() }}</div>@endif
</section>
@endsection
