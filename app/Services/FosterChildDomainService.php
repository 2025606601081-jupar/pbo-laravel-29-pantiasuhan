<?php

namespace App\Services;

use App\Domain\FosterChildren\FosterChild as DomainFosterChild;
use App\Domain\FosterChildren\SchoolAgeChild;
use App\Domain\FosterChildren\ToddlerChild;
use App\Models\FosterChild;
use App\Support\OrphanageHelper;

class FosterChildDomainService
{
    public function fromModel(FosterChild $child): DomainFosterChild
    {
        $sponsorships = $child->relationLoaded('sponsorships')
            ? $child->sponsorships->where('is_active', true)
            : $child->sponsorships()->where('is_active', true)->get();
        $funding = $sponsorships->sum(fn ($sponsorship): int => \App\Domain\Sponsorship\SponsorshipAllocation::monthlyEquivalentFor(
            (int) $sponsorship->amount,
            $sponsorship->frequency,
        ));

        $arguments = [
            $child->full_name,
            new \DateTimeImmutable($child->birth_date->format('Y-m-d')),
            (int) $child->monthly_need,
            (int) $funding,
        ];

        return OrphanageHelper::careGroup($child->birth_date) === 'toddler'
            ? new ToddlerChild(...$arguments)
            : new SchoolAgeChild(...$arguments);
    }

    public function toModelAttributes(array $attributes): array
    {
        $attributes['code'] = $attributes['code'] ?? OrphanageHelper::childCode(
            (int) FosterChild::query()->max('id') + 1
        );

        return $attributes;
    }
}
