<?php

namespace Tests\Unit;

use App\Domain\FosterChildren\SchoolAgeChild;
use App\Domain\FosterChildren\ToddlerChild;
use App\Domain\Health\ChildWellnessEvaluator;
use App\Domain\Logistics\LogisticsStockController;
use App\Domain\Sponsorship\SponsorshipAllocation;
use App\Exceptions\InsufficientLogisticsStockException;
use App\Exceptions\InvalidSponsorshipException;
use App\Support\OrphanageHelper;
use PHPUnit\Framework\TestCase;

class DomainBusinessRulesTest extends TestCase
{
    public function test_child_factory_rules_select_group_and_calculate_age(): void
    {
        $toddler = new ToddlerChild('Ayu', new \DateTimeImmutable('-4 years'), 1000000);
        $schoolChild = new SchoolAgeChild('Budi', new \DateTimeImmutable('-9 years'), 1000000);

        self::assertSame('toddler', $toddler->sponsorshipCategory());
        self::assertSame(4, $toddler->age());
        self::assertSame('school_age', $schoolChild->sponsorshipCategory());
        self::assertSame(4, OrphanageHelper::age(new \DateTimeImmutable('-4 years')));
        self::assertSame('PA-00042', OrphanageHelper::childCode(42));
    }

    public function test_sponsorship_schedule_converts_to_monthly_amount_and_validates(): void
    {
        $child = new ToddlerChild('Ayu', new \DateTimeImmutable('-4 years'), 1000000);
        $allocation = new SponsorshipAllocation($child, 300000, 'quarterly');

        self::assertSame(100000, $allocation->monthlyEquivalent());
        self::assertSame(101, SponsorshipAllocation::monthlyEquivalentFor(301, 'quarterly'));
        self::assertTrue($allocation->fitsWithinMonthlyTarget());
        self::assertSame('2025-04-15', $allocation->nextDueDate(new \DateTimeImmutable('2025-01-15'))->format('Y-m-d'));

        $this->expectException(InvalidSponsorshipException::class);
        new SponsorshipAllocation($child, 0);
    }

    public function test_logistics_distribution_protects_inventory_and_flags_threshold(): void
    {
        $stock = new LogisticsStockController(3, 3);

        self::assertTrue($stock->isLowStock());
        self::assertSame(1, $stock->distribute(2));

        $this->expectException(InsufficientLogisticsStockException::class);
        $stock->distribute(4);
    }

    public function test_wellness_evaluator_flags_missing_immunization_or_abnormal_bmi(): void
    {
        $evaluator = new ChildWellnessEvaluator();
        $result = $evaluator->evaluate(10, 100, false);

        self::assertSame('underweight', $result['nutrition_status']);
        self::assertSame('follow_up', $result['vaccination_status']);
        self::assertSame('high', $result['medical_priority']);
        self::assertSame('not_recorded', $evaluator->evaluate(null, null, true)['nutrition_status']);
    }
}
