<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('members', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->string('member_code', 30);
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('first_name', 80);
            $t->string('last_name', 80)->nullable();
            $t->date('dob')->nullable();
            $t->enum('gender', ['male', 'female', 'other'])->nullable();
            $t->string('phone', 20)->index();
            $t->string('email', 180)->nullable();
            $t->string('address')->nullable();
            $t->string('emergency_contact_name', 120)->nullable();
            $t->string('emergency_contact_phone', 20)->nullable();
            $t->string('photo_path')->nullable();
            $t->date('joining_date');
            $t->enum('status', ['active', 'inactive', 'frozen', 'expired'])->default('active');
            $t->text('medical_notes')->nullable();
            $t->enum('source', ['walk_in', 'referral', 'lead', 'online'])->default('walk_in');
            $t->foreignId('referrer_member_id')->nullable()->constrained('members')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['gym_id', 'member_code']);
            $t->index(['gym_id', 'branch_id', 'status']);
        });

        Schema::create('packages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $t->string('name', 150);
            $t->text('description')->nullable();
            $t->unsignedInteger('duration_days');
            $t->decimal('price', 10, 2);
            $t->string('currency', 3)->default('INR');
            $t->decimal('tax_percent', 5, 2)->default(0);
            $t->json('features')->nullable();
            $t->enum('category', ['gym', 'cardio', 'personal_training', 'group_class', 'combo'])->default('gym');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->softDeletes();
            $t->index(['gym_id', 'is_active']);
        });

        Schema::create('memberships', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->foreignId('package_id')->constrained()->restrictOnDelete();
            $t->date('start_date');
            $t->date('end_date');
            $t->decimal('price', 10, 2);
            $t->decimal('discount', 10, 2)->default(0);
            $t->decimal('tax', 10, 2)->default(0);
            $t->decimal('total', 10, 2);
            $t->enum('status', ['active', 'expired', 'cancelled', 'frozen'])->default('active');
            $t->unsignedInteger('freeze_days_used')->default(0);
            $t->foreignId('sold_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('invoice_number', 50)->unique();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['gym_id', 'branch_id', 'status', 'end_date']);
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('membership_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->decimal('amount', 10, 2);
            $t->enum('method', ['cash', 'upi', 'card', 'bank_transfer', 'online', 'wallet']);
            $t->string('reference', 120)->nullable();
            $t->enum('status', ['paid', 'pending', 'refunded', 'failed'])->default('paid');
            $t->timestamp('paid_at')->nullable();
            $t->foreignId('received_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->index(['gym_id', 'branch_id', 'status', 'paid_at']);
        });

        Schema::create('attendance', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->timestamp('check_in_at');
            $t->timestamp('check_out_at')->nullable();
            $t->unsignedInteger('duration_minutes')->nullable();
            $t->enum('source', ['manual', 'biometric', 'qr', 'mobile'])->default('manual');
            $t->unsignedBigInteger('device_id')->nullable();
            $t->foreignId('recorded_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->index(['gym_id', 'branch_id', 'member_id', 'check_in_at']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('attendance');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('memberships');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('members');
    }
};
