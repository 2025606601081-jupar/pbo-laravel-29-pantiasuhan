@extends('layouts.app')
@section('title', $title)
@section('content')
<div class="page-heading"><div><div class="eyebrow">FORMULIR</div><h1>{{ $title }}</h1></div></div>
<section class="panel form-panel">
    <form method="post" action="{{ $action }}" class="stack-form">
        @csrf
        @if ($method !== 'POST')@method($method)@endif
        @foreach ($fields as $field)
            @php($type = $field['type'] ?? 'text')
            @php($value = old($field['name'], $field['value'] ?? ''))
            @if ($type === 'checkbox')
                <label class="check-field"><input type="hidden" name="{{ $field['name'] }}" value="0"><input type="checkbox" name="{{ $field['name'] }}" value="1" @checked((bool) $value)> {{ $field['label'] }}</label>
            @else
                <label>{{ $field['label'] }}
                    @if ($type === 'textarea')
                        <textarea name="{{ $field['name'] }}" rows="3">{{ $value }}</textarea>
                    @elseif ($type === 'select')
                        <select name="{{ $field['name'] }}" @if ($field['required'] ?? true) required @endif><option value="">Pilih {{ strtolower($field['label']) }}</option>@foreach ($field['options'] ?? [] as $optionValue => $optionLabel)<option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $optionLabel }}</option>@endforeach</select>
                    @else
                        <input type="{{ $type }}" name="{{ $field['name'] }}" value="{{ $value }}" @if (isset($field['step'])) step="{{ $field['step'] }}" @endif @if ($type === 'number') min="0" @endif>
                    @endif
                </label>
            @endif
        @endforeach
        <div class="form-actions"><button class="button primary" type="submit">Simpan</button><a class="button secondary" href="{{ url()->previous() }}">Batal</a></div>
    </form>
</section>
@endsection
