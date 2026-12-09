<?php

namespace App\Services;

use App\Domain\Logistics\LogisticsStockController;
use App\Exceptions\InsufficientLogisticsStockException;
use App\Models\LogisticsDistribution;
use App\Models\LogisticsItem;
use Illuminate\Support\Facades\DB;

class LogisticsService
{
    public function distribute(array $attributes): LogisticsDistribution
    {
        try {
            return DB::transaction(function () use ($attributes): LogisticsDistribution {
                $item = LogisticsItem::query()->lockForUpdate()->findOrFail($attributes['logistics_item_id']);
                $stock = new LogisticsStockController((int) $item->quantity, (int) $item->low_stock_threshold);
                $remaining = $stock->distribute((int) $attributes['quantity']);

                $item->update(['quantity' => $remaining]);

                return LogisticsDistribution::query()->create($attributes);
            });
        } catch (InsufficientLogisticsStockException $exception) {
            report($exception);
            throw $exception;
        }
    }
}
