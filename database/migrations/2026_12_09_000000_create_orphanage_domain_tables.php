<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role')->default('caregiver')->after('password')->index();
        });

        Schema::create('foster_children', function (Blueprint $table): void {
            $table->id();
            $table->string('code')->unique();
            $table->string('full_name');
            $table->string('gender', 20);
            $table->date('birth_date');
            $table->date('admission_date');
            $table->string('status')->default('active')->index();
            $table->unsignedInteger('monthly_need')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('education_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('foster_child_id')->constrained()->cascadeOnDelete();
            $table->string('school_name');
            $table->string('grade');
            $table->string('academic_year')->nullable();
            $table->string('status')->default('enrolled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('health_records', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('foster_child_id')->constrained()->cascadeOnDelete();
            $table->date('recorded_at');
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('height_cm', 5, 2)->nullable();
            $table->boolean('vaccinations_complete')->default(false);
            $table->string('medical_priority')->default('routine');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('sponsors', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('phone', 40)->nullable();
            $table->text('address')->nullable();
            $table->timestamps();
        });

        Schema::create('sponsorships', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('sponsor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('foster_child_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->string('frequency')->default('monthly');
            $table->date('next_due_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['foster_child_id', 'is_active']);
        });

        Schema::create('logistics_items', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('category');
            $table->string('unit', 40);
            $table->unsignedInteger('quantity')->default(0);
            $table->unsignedInteger('low_stock_threshold')->default(0);
            $table->date('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('logistics_distributions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('logistics_item_id')->constrained()->restrictOnDelete();
            $table->foreignId('foster_child_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('quantity');
            $table->date('distributed_at');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject_type');
            $table->unsignedBigInteger('subject_id');
            $table->string('action', 30);
            $table->string('description');
            $table->timestamps();
            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('logistics_distributions');
        Schema::dropIfExists('logistics_items');
        Schema::dropIfExists('sponsorships');
        Schema::dropIfExists('sponsors');
        Schema::dropIfExists('health_records');
        Schema::dropIfExists('education_records');
        Schema::dropIfExists('foster_children');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }
};
