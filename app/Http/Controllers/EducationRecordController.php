<?php

namespace App\Http\Controllers;

use App\Http\Requests\EducationRecordRequest;
use App\Models\EducationRecord;
use App\Models\FosterChild;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EducationRecordController extends Controller
{
    public function index(): View
    {
        return view('shared.index', [
            'title' => 'Data Pendidikan',
            'createUrl' => route('education.create'),
            'items' => EducationRecord::query()->with('child')->latest()->paginate(12),
            'columns' => ['child.full_name' => 'Anak asuh', 'school_name' => 'Sekolah', 'grade' => 'Kelas', 'academic_year' => 'Tahun ajaran', 'status' => 'Status'],
            'routePrefix' => 'education',
            'actions' => true,
        ]);
    }

    public function create(): View
    {
        return $this->form();
    }

    public function store(EducationRecordRequest $request): RedirectResponse
    {
        EducationRecord::query()->create($request->validated());

        return redirect()->route('education.index')->with('success', 'Data pendidikan berhasil ditambahkan.');
    }

    public function edit(EducationRecord $education): View
    {
        return $this->form($education);
    }

    public function update(EducationRecordRequest $request, EducationRecord $education): RedirectResponse
    {
        $education->update($request->validated());

        return redirect()->route('education.index')->with('success', 'Data pendidikan berhasil diperbarui.');
    }

    public function destroy(EducationRecord $education): RedirectResponse
    {
        $education->delete();

        return redirect()->route('education.index')->with('success', 'Data pendidikan berhasil dihapus.');
    }

    private function form(?EducationRecord $record = null): View
    {
        return view('shared.form', [
            'title' => $record ? 'Ubah Data Pendidikan' : 'Tambah Data Pendidikan',
            'action' => $record ? route('education.update', $record) : route('education.store'),
            'method' => $record ? 'PUT' : 'POST',
            'fields' => [
                ['name' => 'foster_child_id', 'label' => 'Anak asuh', 'type' => 'select', 'options' => FosterChild::query()->orderBy('full_name')->pluck('full_name', 'id')->all(), 'value' => $record?->foster_child_id],
                ['name' => 'school_name', 'label' => 'Nama sekolah', 'value' => $record?->school_name],
                ['name' => 'grade', 'label' => 'Kelas', 'value' => $record?->grade],
                ['name' => 'academic_year', 'label' => 'Tahun ajaran', 'value' => $record?->academic_year],
                ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => ['enrolled' => 'Terdaftar', 'graduated' => 'Lulus', 'on_leave' => 'Izin'], 'value' => $record?->status ?? 'enrolled'],
                ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea', 'value' => $record?->notes],
            ],
        ]);
    }
}
