<?php

namespace Tests\Feature;

use App\Models\FosterChild;
use App\Models\EducationRecord;
use App\Models\HealthRecord;
use App\Models\LogisticsItem;
use App\Models\LogisticsDistribution;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrphanageWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_authenticated_staff_can_open_dashboard(): void
    {
        $this->get('/')->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create(['role' => 'caregiver']))
            ->get('/')
            ->assertOk()
            ->assertSee('Ringkasan operasional');
    }

    public function test_manager_can_create_and_search_foster_child(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);

        $this->actingAs($manager)->post(route('children.store'), [
            'full_name' => 'Alya Putri',
            'gender' => 'female',
            'birth_date' => '2015-03-04',
            'admission_date' => '2024-01-10',
            'status' => 'active',
            'monthly_need' => 1500000,
        ])->assertRedirect();

        $child = FosterChild::query()->firstOrFail();
        $this->assertSame('Alya Putri', $child->full_name);
        $this->assertSame('PA-00001', $child->code);
        $this->assertDatabaseHas('activity_logs', [
            'subject_type' => FosterChild::class,
            'subject_id' => $child->id,
            'action' => 'created',
            'user_id' => $manager->id,
        ]);

        $this->get(route('children.index', ['q' => 'Alya']))
            ->assertOk()
            ->assertSee('Alya Putri');
    }

    public function test_caregiver_can_read_but_cannot_create_records(): void
    {
        $caregiver = User::factory()->create(['role' => 'caregiver']);
        $this->actingAs($caregiver);

        $this->get(route('children.index'))->assertOk();
        $this->get(route('children.create'))->assertForbidden();
    }

    public function test_health_record_is_evaluated_and_logged(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $child = FosterChild::query()->create([
            'code' => 'PA-00001',
            'full_name' => 'Bima',
            'gender' => 'male',
            'birth_date' => '2018-01-01',
            'admission_date' => '2023-01-01',
            'status' => 'active',
            'monthly_need' => 1000000,
        ]);

        $this->actingAs($manager)->post(route('health.store'), [
            'foster_child_id' => $child->id,
            'recorded_at' => now()->toDateString(),
            'weight_kg' => 10,
            'height_cm' => 100,
            'vaccinations_complete' => '0',
            'notes' => 'Perlu kontrol lanjutan',
        ])->assertRedirect(route('health.index'));

        $record = HealthRecord::query()->firstOrFail();
        $this->assertSame('high', $record->medical_priority);
        $this->assertFalse($record->vaccinations_complete);
        $this->assertDatabaseHas('activity_logs', ['subject_id' => $record->id, 'action' => 'created']);
    }

    public function test_distribution_rejects_insufficient_stock_without_mutating_inventory(): void
    {
        $user = User::factory()->create(['role' => 'manager']);
        $item = LogisticsItem::query()->create([
            'name' => 'Beras',
            'category' => 'Pangan',
            'unit' => 'kg',
            'quantity' => 5,
            'low_stock_threshold' => 2,
        ]);

        try {
            $this->withoutExceptionHandling()->actingAs($user)->post(route('logistics.distributions.store'), [
                'logistics_item_id' => $item->id,
                'quantity' => 6,
                'distributed_at' => now()->toDateString(),
            ]);
            self::fail('Distribution above available inventory should fail.');
        } catch (\App\Exceptions\InsufficientLogisticsStockException) {
            self::assertSame(5, $item->fresh()->quantity);
        }
    }

    public function test_logistics_item_with_distribution_history_cannot_be_deleted(): void
    {
        $user = User::factory()->create(['role' => 'manager']);
        $item = LogisticsItem::query()->create([
            'name' => 'Obat',
            'category' => 'Kesehatan',
            'unit' => 'pak',
            'quantity' => 3,
            'low_stock_threshold' => 1,
        ]);
        \App\Models\LogisticsDistribution::query()->create([
            'logistics_item_id' => $item->id,
            'quantity' => 1,
            'distributed_at' => now()->toDateString(),
        ]);

        $this->actingAs($user)
            ->from(route('logistics.index'))
            ->delete(route('logistics.items.destroy', $item))
            ->assertRedirect(route('logistics.index'))
            ->assertSessionHasErrors('logistics');

        $this->assertDatabaseHas('logistics_items', ['id' => $item->id]);
    }

    public function test_sponsor_cannot_be_allocated_above_child_monthly_need(): void
    {
        $user = User::factory()->create(['role' => 'manager']);
        $child = FosterChild::query()->create([
            'code' => 'PA-00002',
            'full_name' => 'Citra',
            'gender' => 'female',
            'birth_date' => '2017-01-01',
            'admission_date' => '2022-01-01',
            'status' => 'active',
            'monthly_need' => 500000,
        ]);
        $sponsor = Sponsor::query()->create(['name' => 'Donatur A']);
        Sponsorship::query()->create([
            'sponsor_id' => $sponsor->id,
            'foster_child_id' => $child->id,
            'amount' => 300000,
            'frequency' => 'monthly',
            'next_due_date' => now()->addMonth(),
            'is_active' => true,
        ]);

        $this->actingAs($user)->withExceptionHandling()->post(route('sponsorships.store'), [
            'sponsor_id' => $sponsor->id,
            'foster_child_id' => $child->id,
            'amount' => 300000,
            'frequency' => 'monthly',
            'next_due_date' => now()->addMonth()->toDateString(),
        ])->assertSessionHasErrors();

        $this->assertDatabaseCount('sponsorships', 1);
    }

    public function test_authenticated_operational_screens_render_with_related_records(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $child = FosterChild::query()->create([
            'code' => 'PA-00003',
            'full_name' => 'Dina',
            'gender' => 'female',
            'birth_date' => '2017-01-01',
            'admission_date' => '2022-01-01',
            'status' => 'active',
            'monthly_need' => 1000000,
        ]);
        $sponsor = Sponsor::query()->create(['name' => 'Donatur Demo']);
        EducationRecord::query()->create([
            'foster_child_id' => $child->id,
            'school_name' => 'SD Negeri',
            'grade' => '3',
            'status' => 'enrolled',
        ]);
        $item = LogisticsItem::query()->create([
            'name' => 'Beras',
            'category' => 'Pangan',
            'unit' => 'kg',
            'quantity' => 10,
            'low_stock_threshold' => 2,
        ]);
        Sponsorship::query()->create([
            'sponsor_id' => $sponsor->id,
            'foster_child_id' => $child->id,
            'amount' => 300000,
            'frequency' => 'quarterly',
            'next_due_date' => now()->addMonth(),
            'is_active' => true,
        ]);
        LogisticsDistribution::query()->create([
            'logistics_item_id' => $item->id,
            'foster_child_id' => $child->id,
            'user_id' => $manager->id,
            'quantity' => 1,
            'distributed_at' => now()->toDateString(),
        ]);

        $this->actingAs($manager);
        foreach ([
            route('children.index'),
            route('children.show', $child),
            route('education.index'),
            route('health.index'),
            route('sponsors.index'),
            route('sponsorships.index'),
            route('logistics.index'),
            route('logistics.distributions.create'),
            route('reports.index'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
