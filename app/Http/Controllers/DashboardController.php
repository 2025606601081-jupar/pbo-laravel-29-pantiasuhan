<?php

namespace App\Http\Controllers;

use App\Models\FosterChild;
use App\Models\HealthRecord;
use App\Models\LogisticsItem;
use App\Models\Sponsorship;
use App\Domain\Sponsorship\SponsorshipAllocation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard', [
            'childrenCount' => FosterChild::query()->where('status', 'active')->count(),
            'sponsorCount' => Sponsorship::query()->where('is_active', true)->distinct('sponsor_id')->count('sponsor_id'),
            'monthlyFunding' => Sponsorship::query()->where('is_active', true)->get()->sum(
                fn (Sponsorship $sponsorship): int => SponsorshipAllocation::monthlyEquivalentFor(
                    (int) $sponsorship->amount,
                    $sponsorship->frequency,
                )
            ),
            'lowStock' => LogisticsItem::query()->whereColumn('quantity', '<=', 'low_stock_threshold')->orderBy('quantity')->limit(6)->get(),
            'medicalPriority' => HealthRecord::query()->where('medical_priority', 'high')->with('child')->latest('recorded_at')->limit(5)->get(),
        ]);
    }
}
