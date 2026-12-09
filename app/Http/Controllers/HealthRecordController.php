<?php

namespace App\Http\Controllers;

use App\Domain\Health\ChildWellnessEvaluator;
use App\Http\Requests\HealthRecordRequest;
use App\Models\FosterChild;
use App\Models\HealthRecord;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class HealthRecordController extends Controller
{
    public function index(): View
    {
        return view('shared.index', [
            'title' => 'Data Kesehatan',
            'createUrl' => route('health.create'),
            'items' => HealthRecord::query()->with('child')->latest('recorded_at')->paginate(12),
            'columns' => ['child.full_name' => 'Anak asuh', 'recorded_at' => 'Tanggal', 'weight_kg' => 'Berat (kg)', 'height_cm' => 'Tinggi (cm)', 'medical_priority' => 'Prioritas'],
            'routePrefix' => 'health',
            'actions' => true,
        ]);
    }

    public function create(): View
    {
        return $this->form();
    }

    public function store(HealthRecordRequest $request, ChildWellnessEvaluator $evaluator): RedirectResponse
    {
        $attributes = $request->validated();
        $assessment = $evaluator->evaluate(
            isset($attributes['weight_kg']) ? (float) $attributes['weight_kg'] : null,
            isset($attributes['height_cm']) ? (float) $attributes['height_cm'] : null,
            (bool) ($attributes['vaccinations_complete'] ?? false),
        );

        HealthRecord::query()->create($attributes + ['medical_priority' => $assessment['medical_priority']]);

        return redirect()->route('health.index')->with('success', 'Pemeriksaan kesehatan dicatat (prioritas: '.$assessment['medical_priority'].').');
    }

    public function edit(HealthRecord $health): View
    {
        return $this->form($health);
    }

    public function update(HealthRecordRequest $request, HealthRecord $health, ChildWellnessEvaluator $evaluator): RedirectResponse
    {
        $attributes = $request->validated();
        $assessment = $evaluator->evaluate(
            isset($attributes['weight_kg']) ? (float) $attributes['weight_kg'] : null,
            isset($attributes['height_cm']) ? (float) $attributes['height_cm'] : null,
            (bool) ($attributes['vaccinations_complete'] ?? false),
        );

        $health->update($attributes + ['medical_priority' => $assessment['medical_priority']]);

        return redirect()->route('health.index')->with('success', 'Data kesehatan berhasil diperbarui.');
    }

    public function destroy(HealthRecord $health): RedirectResponse
    {
        $health->delete();

        return redirect()->route('health.index')->with('success', 'Data kesehatan berhasil dihapus.');
    }

    private function form(?HealthRecord $record = null): View
    {
        return view('shared.form', [
            'title' => $record ? 'Ubah Pemeriksaan Kesehatan' : 'Tambah Pemeriksaan Kesehatan',
            'action' => $record ? route('health.update', $record) : route('health.store'),
            'method' => $record ? 'PUT' : 'POST',
            'fields' => [
                ['name' => 'foster_child_id', 'label' => 'Anak asuh', 'type' => 'select', 'options' => FosterChild::query()->orderBy('full_name')->pluck('full_name', 'id')->all(), 'value' => $record?->foster_child_id],
                ['name' => 'recorded_at', 'label' => 'Tanggal pemeriksaan', 'type' => 'date', 'value' => $record?->recorded_at?->format('Y-m-d')],
                ['name' => 'weight_kg', 'label' => 'Berat badan (kg)', 'type' => 'number', 'step' => '0.01', 'value' => $record?->weight_kg],
                ['name' => 'height_cm', 'label' => 'Tinggi badan (cm)', 'type' => 'number', 'step' => '0.01', 'value' => $record?->height_cm],
                ['name' => 'vaccinations_complete', 'label' => 'Imunisasi lengkap', 'type' => 'checkbox', 'value' => $record?->vaccinations_complete],
                ['name' => 'notes', 'label' => 'Catatan medis', 'type' => 'textarea', 'value' => $record?->notes],
            ],
        ]);
    }
}
