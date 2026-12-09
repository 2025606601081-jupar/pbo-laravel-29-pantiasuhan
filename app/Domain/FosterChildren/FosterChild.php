<?php

namespace App\Domain\FosterChildren;

use App\Interfaces\SponsorshipInterface;
use App\Traits\HasRupiahFormat;
use InvalidArgumentException;

abstract class FosterChild implements SponsorshipInterface
{
    use HasRupiahFormat;

    public function __construct(
        protected string $name,
        protected \DateTimeImmutable $birthDate,
        protected int $monthlyTarget,
        protected int $monthlyFunding = 0,
    ) {
        if (trim($name) === '' || $monthlyTarget < 0 || $monthlyFunding < 0) {
            throw new InvalidArgumentException('Data anak dan pendanaan harus valid.');
        }
    }

    abstract public function age(): int;

    abstract public function careGroup(): string;

    public function name(): string
    {
        return $this->name;
    }

    public function monthlySponsorshipTarget(): int
    {
        return $this->monthlyTarget;
    }

    public function sponsorshipCategory(): string
    {
        return $this->careGroup();
    }

    public function fundingPercentage(): float
    {
        return self::percentage($this->monthlyFunding, $this->monthlyTarget);
    }
}
