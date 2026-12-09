<?php

namespace App\Domain\Logistics;

use App\Exceptions\InsufficientLogisticsStockException;
use InvalidArgumentException;

final class LogisticsStockController
{
    public function __construct(
        private int $availableQuantity,
        private int $lowStockThreshold,
    ) {
        if ($availableQuantity < 0 || $lowStockThreshold < 0) {
            throw new InvalidArgumentException('Stok dan batas minimum tidak boleh negatif.');
        }
    }

    public function isLowStock(): bool
    {
        return $this->availableQuantity <= $this->lowStockThreshold;
    }

    public function distribute(int $quantity): int
    {
        if ($quantity <= 0) {
            throw new InvalidArgumentException('Jumlah distribusi harus lebih besar dari nol.');
        }

        if ($quantity > $this->availableQuantity) {
            throw new InsufficientLogisticsStockException(
                "Stok tidak cukup. Tersedia {$this->availableQuantity}."
            );
        }

        return $this->availableQuantity - $quantity;
    }
}
