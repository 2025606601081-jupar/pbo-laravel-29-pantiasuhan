<?php

namespace App\Domain\Sponsorship;

use App\Exceptions\InvalidSponsorshipException;
use App\Interfaces\SponsorshipInterface;
use DateTimeImmutable;

final class SponsorshipAllocation
{
    public function __construct(
        private SponsorshipInterface $child,
        private int $amount,
        private string $frequency = 'monthly',
    ) {
        self::monthlyEquivalentFor($amount, $frequency);
    }

    public function amount(): int
    {
        return $this->amount;
    }

    public function monthlyEquivalent(): int
    {
        return self::monthlyEquivalentFor($this->amount, $this->frequency);
    }

    public static function monthlyEquivalentFor(int $amount, string $frequency): int
    {
        if ($amount <= 0) {
            throw new InvalidSponsorshipException('Nominal donasi harus lebih besar dari nol.');
        }

        if (! in_array($frequency, ['monthly', 'quarterly', 'yearly'], true)) {
            throw new InvalidSponsorshipException('Jadwal donasi tidak dikenal.');
        }

        return match ($frequency) {
            'quarterly' => (int) ceil($amount / 3),
            'yearly' => (int) ceil($amount / 12),
            default => $amount,
        };
    }

    public function fitsWithinMonthlyTarget(): bool
    {
        return $this->monthlyEquivalent() <= $this->child->monthlySponsorshipTarget();
    }

    public function nextDueDate(?DateTimeImmutable $from = null): DateTimeImmutable
    {
        return ($from ?? new DateTimeImmutable('today'))->modify(match ($this->frequency) {
            'quarterly' => '+3 months',
            'yearly' => '+1 year',
            default => '+1 month',
        });
    }
}
