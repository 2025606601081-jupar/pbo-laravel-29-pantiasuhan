<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\FosterChild;
use App\Models\HealthRecord;
use App\Models\LogisticsItem;
use App\Models\Sponsorship;
use App\Domain\Sponsorship\SponsorshipAllocation;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __invoke(): View
    {
        $children = FosterChild::query()->where('status', 'active')->with(
            ['sponsorships' => fn ($query) => $query->where('is_active', true)]
        )->orderBy('full_name')->get();
        $children->each(fn (FosterChild $child) => $child->setAttribute(
            'funded_amount',
            $child->sponsorships->sum(fn (Sponsorship $sponsorship): int => SponsorshipAllocation::monthlyEquivalentFor(
                (int) $sponsorship->amount,
                $sponsorship->frequency,
            ))
        ));

        return view('reports.index', [
            'children' => $children,
            'monthlyFunding' => Sponsorship::query()->where('is_active', true)->get()->sum(
                fn (Sponsorship $sponsorship): int => SponsorshipAllocation::monthlyEquivalentFor(
                    (int) $sponsorship->amount,
                    $sponsorship->frequency,
                )
            ),
            'activeSponsors' => Sponsorship::query()->where('is_active', true)->distinct('sponsor_id')->count('sponsor_id'),
            'lowStock' => LogisticsItem::query()->whereColumn('quantity', '<=', 'low_stock_threshold')->count(),
            'priorityHealth' => HealthRecord::query()->where('medical_priority', 'high')->count(),
            'activities' => ActivityLog::query()->with('user')->latest()->limit(15)->get(),
        ]);
    }
}
