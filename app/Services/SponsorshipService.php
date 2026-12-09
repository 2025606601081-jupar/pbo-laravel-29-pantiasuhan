<?php

namespace App\Services;

use App\Domain\Sponsorship\SponsorshipAllocation;
use App\Exceptions\InvalidSponsorshipException;
use App\Models\FosterChild;
use App\Models\Sponsorship;
use Illuminate\Support\Facades\DB;

class SponsorshipService
{
    public function __construct(private FosterChildDomainService $children)
    {
    }

    public function create(array $attributes): Sponsorship
    {
        try {
            return DB::transaction(function () use ($attributes): Sponsorship {
                $child = FosterChild::query()
                    ->with(['sponsorships' => fn ($query) => $query->where('is_active', true)])
                    ->lockForUpdate()
                    ->findOrFail($attributes['foster_child_id']);
                $domainChild = $this->children->fromModel($child);
                $allocation = new SponsorshipAllocation(
                    $domainChild,
                    (int) $attributes['amount'],
                    $attributes['frequency'],
                );

                $allocated = $child->sponsorships->sum(
                    fn (Sponsorship $sponsorship): int => SponsorshipAllocation::monthlyEquivalentFor(
                        (int) $sponsorship->amount,
                        $sponsorship->frequency,
                    )
                );

                if ($allocated + $allocation->monthlyEquivalent() > $child->monthly_need) {
                    throw new InvalidSponsorshipException('Total alokasi donatur akan melebihi kebutuhan bulanan anak.');
                }

                return Sponsorship::query()->create($attributes);
            });
        } catch (InvalidSponsorshipException $exception) {
            report($exception);
            throw $exception;
        }
    }
}
