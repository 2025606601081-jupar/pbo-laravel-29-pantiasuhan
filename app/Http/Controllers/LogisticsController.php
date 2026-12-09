<?php

namespace App\Http\Controllers;

use App\Domain\Logistics\LogisticsStockController;
use App\Http\Requests\LogisticsDistributionRequest;
use App\Http\Requests\LogisticsItemRequest;
use App\Models\FosterChild;
use App\Models\LogisticsDistribution;
use App\Models\LogisticsItem;
use App\Services\LogisticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LogisticsController extends Controller
{
    public function index(): View
    {
        return view('logistics.index', [
            'items' => LogisticsItem::query()->orderBy('name')->paginate(12),
            'distributions' => LogisticsDistribution::query()->with(['item', 'child'])->latest('distributed_at')->limit(8)->get(),
        ]);
    }

    public function createItem(): View
    {
        return $this->itemForm();
    }

    public function storeItem(LogisticsItemRequest $request): RedirectResponse
    {
        LogisticsItem::query()->create($request->validated());

        return redirect()->route('logistics.index')->with('success', 'Barang logistik berhasil ditambahkan.');
    }

    public function editItem(LogisticsItem $item): View
    {
        return $this->itemForm($item);
    }

    public function updateItem(LogisticsItemRequest $request, LogisticsItem $item): RedirectResponse
    {
        $item->update($request->validated());

        return redirect()->route('logistics.index')->with('success', 'Stok logistik berhasil diperbarui.');
    }

    public function destroyItem(LogisticsItem $item): RedirectResponse
    {
        if ($item->distributions()->exists()) {
            return back()->withErrors([
                'logistics' => 'Barang memiliki riwayat distribusi dan tidak dapat dihapus.',
            ]);
        }

        $item->delete();

        return redirect()->route('logistics.index')->with('success', 'Barang logistik berhasil dihapus.');
    }

    public function createDistribution(): View
    {
        return view('shared.form', [
            'title' => 'Catat Distribusi Logistik',
            'action' => route('logistics.distributions.store'),
            'method' => 'POST',
            'fields' => [
                ['name' => 'logistics_item_id', 'label' => 'Barang', 'type' => 'select', 'options' => LogisticsItem::query()->orderBy('name')->pluck('name', 'id')->all()],
                ['name' => 'foster_child_id', 'label' => 'Anak asuh (opsional)', 'type' => 'select', 'required' => false, 'options' => ['' => 'Distribusi umum'] + FosterChild::query()->where('status', 'active')->orderBy('full_name')->pluck('full_name', 'id')->all()],
                ['name' => 'quantity', 'label' => 'Jumlah', 'type' => 'number'],
                ['name' => 'distributed_at', 'label' => 'Tanggal distribusi', 'type' => 'date', 'value' => now()->toDateString()],
                ['name' => 'notes', 'label' => 'Catatan', 'type' => 'textarea'],
            ],
        ]);
    }

    public function storeDistribution(LogisticsDistributionRequest $request, LogisticsService $service): RedirectResponse
    {
        $service->distribute($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('logistics.index')->with('success', 'Distribusi dicatat dan stok diperbarui.');
    }

    private function itemForm(?LogisticsItem $item = null): View
    {
        return view('shared.form', [
            'title' => $item ? 'Ubah Barang Logistik' : 'Tambah Barang Logistik',
            'action' => $item ? route('logistics.items.update', $item) : route('logistics.items.store'),
            'method' => $item ? 'PUT' : 'POST',
            'fields' => [
                ['name' => 'name', 'label' => 'Nama barang', 'value' => $item?->name],
                ['name' => 'category', 'label' => 'Kategori', 'value' => $item?->category],
                ['name' => 'unit', 'label' => 'Satuan', 'value' => $item?->unit],
                ['name' => 'quantity', 'label' => 'Stok tersedia', 'type' => 'number', 'value' => $item?->quantity ?? 0],
                ['name' => 'low_stock_threshold', 'label' => 'Batas stok minimum', 'type' => 'number', 'value' => $item?->low_stock_threshold ?? 0],
                ['name' => 'expires_at', 'label' => 'Tanggal kedaluwarsa (opsional)', 'type' => 'date', 'value' => $item?->expires_at?->format('Y-m-d')],
            ],
        ]);
    }
}
