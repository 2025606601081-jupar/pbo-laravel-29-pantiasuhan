<?php

namespace App\Http\Controllers;

use App\Http\Requests\FosterChildRequest;
use App\Models\FosterChild;
use App\Services\FosterChildDomainService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FosterChildController extends Controller
{
    public function index(Request $request): View
    {
        $children = FosterChild::query()
            ->when($request->filled('q'), fn ($query) => $query->where(
                fn ($search) => $search->where('full_name', 'like', '%'.$request->string('q').'%')
                    ->orWhere('code', 'like', '%'.$request->string('q').'%')
            ))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->string('status')))
            ->when($request->filled('gender'), fn ($query) => $query->where('gender', $request->string('gender')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('children.index', compact('children'));
    }

    public function create(): View
    {
        return view('shared.form', [
            'title' => 'Tambah Anak Asuh',
            'action' => route('children.store'),
            'method' => 'POST',
            'fields' => $this->fields(),
        ]);
    }

    public function store(FosterChildRequest $request, FosterChildDomainService $domain): RedirectResponse
    {
        $child = FosterChild::query()->create($domain->toModelAttributes($request->validated()));

        return redirect()->route('children.show', $child)->with('success', 'Data anak asuh berhasil ditambahkan.');
    }

    public function show(FosterChild $child): View
    {
        $child->load(['educationRecords', 'healthRecords', 'sponsorships.sponsor']);
        $domain = app(FosterChildDomainService::class)->fromModel($child);

        return view('children.show', compact('child', 'domain'));
    }

    public function edit(FosterChild $child): View
    {
        return view('shared.form', [
            'title' => 'Ubah Data Anak Asuh',
            'action' => route('children.update', $child),
            'method' => 'PUT',
            'fields' => $this->fields($child),
        ]);
    }

    public function update(FosterChildRequest $request, FosterChild $child): RedirectResponse
    {
        $child->update($request->validated());

        return redirect()->route('children.show', $child)->with('success', 'Data anak asuh berhasil diperbarui.');
    }

    public function destroy(FosterChild $child): RedirectResponse
    {
        $child->delete();

        return redirect()->route('children.index')->with('success', 'Data anak asuh berhasil dihapus.');
    }

    private function fields(?FosterChild $child = null): array
    {
        return [
            ['name' => 'full_name', 'label' => 'Nama lengkap', 'value' => $child?->full_name],
            ['name' => 'gender', 'label' => 'Jenis kelamin', 'type' => 'select', 'options' => ['male' => 'Laki-laki', 'female' => 'Perempuan'], 'value' => $child?->gender],
            ['name' => 'birth_date', 'label' => 'Tanggal lahir', 'type' => 'date', 'value' => $child?->birth_date?->format('Y-m-d')],
            ['name' => 'admission_date', 'label' => 'Tanggal masuk panti', 'type' => 'date', 'value' => $child?->admission_date?->format('Y-m-d')],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['active' => 'Aktif', 'graduated' => 'Lulus', 'inactive' => 'Tidak aktif'], 'value' => $child?->status ?? 'active'],
            ['name' => 'monthly_need', 'label' => 'Kebutuhan bulanan (Rp)', 'type' => 'number', 'value' => $child?->monthly_need ?? 0],
            ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea', 'value' => $child?->notes],
        ];
    }
}
