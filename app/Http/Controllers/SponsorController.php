<?php

namespace App\Http\Controllers;

use App\Http\Requests\SponsorRequest;
use App\Models\Sponsor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SponsorController extends Controller
{
    public function index(): View
    {
        return view('shared.index', [
            'title' => 'Donatur Tetap',
            'createUrl' => route('sponsors.create'),
            'items' => Sponsor::query()->withCount('sponsorships')->orderBy('name')->paginate(12),
            'columns' => ['name' => 'Nama', 'email' => 'Email', 'phone' => 'Telepon', 'sponsorships_count' => 'Program donasi'],
            'routePrefix' => 'sponsors',
        ]);
    }

    public function create(): View
    {
        return $this->form();
    }

    public function store(SponsorRequest $request): RedirectResponse
    {
        $sponsor = Sponsor::query()->create($request->validated());

        return redirect()->route('sponsors.edit', $sponsor)->with('success', 'Donatur berhasil ditambahkan.');
    }

    public function edit(Sponsor $sponsor): View
    {
        return $this->form($sponsor);
    }

    public function update(SponsorRequest $request, Sponsor $sponsor): RedirectResponse
    {
        $sponsor->update($request->validated());

        return redirect()->route('sponsors.index')->with('success', 'Data donatur berhasil diperbarui.');
    }

    public function destroy(Sponsor $sponsor): RedirectResponse
    {
        $sponsor->delete();

        return redirect()->route('sponsors.index')->with('success', 'Donatur berhasil dihapus.');
    }

    private function form(?Sponsor $sponsor = null): View
    {
        return view('shared.form', [
            'title' => $sponsor ? 'Ubah Donatur' : 'Tambah Donatur',
            'action' => $sponsor ? route('sponsors.update', $sponsor) : route('sponsors.store'),
            'method' => $sponsor ? 'PUT' : 'POST',
            'fields' => [
                ['name' => 'name', 'label' => 'Nama', 'value' => $sponsor?->name],
                ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $sponsor?->email],
                ['name' => 'phone', 'label' => 'Telepon', 'value' => $sponsor?->phone],
                ['name' => 'address', 'label' => 'Alamat', 'type' => 'textarea', 'value' => $sponsor?->address],
            ],
        ]);
    }
}
