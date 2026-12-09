<?php

namespace App\Http\Controllers;

use App\Http\Requests\SponsorshipRequest;
use App\Exceptions\InvalidSponsorshipException;
use App\Models\FosterChild;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Services\SponsorshipService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SponsorshipController extends Controller
{
    public function index(): View
    {
        return view('shared.index', [
            'title' => 'Alokasi Donatur',
            'createUrl' => route('sponsorships.create'),
            'items' => Sponsorship::query()->with(['sponsor', 'child'])->latest()->paginate(12),
            'columns' => [
                'sponsor.name' => 'Donatur',
                'child.full_name' => 'Anak asuh',
                'amount' => 'Nominal (Rp)',
                'frequency' => 'Jadwal',
                'next_due_date' => 'Jatuh tempo',
                'is_active' => 'Aktif',
            ],
            'routePrefix' => 'sponsorships',
            'actions' => true,
        ]);
    }

    public function create(): View
    {
        return view('shared.form', [
            'title' => 'Alokasikan Donasi',
            'action' => route('sponsorships.store'),
            'method' => 'POST',
            'fields' => $this->fields(),
        ]);
    }

    public function store(SponsorshipRequest $request, SponsorshipService $service): RedirectResponse
    {
        try {
            $service->create($request->validated() + ['is_active' => true]);
        } catch (InvalidSponsorshipException $exception) {
            return back()->withErrors(['amount' => $exception->getMessage()])->withInput();
        }

        return redirect()->route('sponsorships.index')->with('success', 'Alokasi donasi berhasil dicatat.');
    }

    public function destroy(Sponsorship $sponsorship): RedirectResponse
    {
        $sponsorship->delete();

        return redirect()->route('sponsorships.index')->with('success', 'Alokasi donasi berhasil dihapus.');
    }

    private function fields(): array
    {
        return [
            ['name' => 'sponsor_id', 'label' => 'Donatur', 'type' => 'select', 'options' => Sponsor::query()->orderBy('name')->pluck('name', 'id')->all()],
            ['name' => 'foster_child_id', 'label' => 'Anak asuh', 'type' => 'select', 'options' => FosterChild::query()->where('status', 'active')->orderBy('full_name')->pluck('full_name', 'id')->all()],
            ['name' => 'amount', 'label' => 'Nominal per jadwal (Rp)', 'type' => 'number'],
            ['name' => 'frequency', 'label' => 'Frekuensi', 'type' => 'select', 'options' => ['monthly' => 'Bulanan', 'quarterly' => 'Triwulanan', 'yearly' => 'Tahunan']],
            ['name' => 'next_due_date', 'label' => 'Jatuh tempo berikutnya', 'type' => 'date'],
        ];
    }
}
