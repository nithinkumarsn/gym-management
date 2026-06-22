<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('workout_plans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->foreignId('trainer_id')->constrained('users')->cascadeOnDelete();
            $t->string('title', 150);
            $t->enum('goal', ['weight_loss', 'muscle_gain', 'endurance', 'rehab', 'general'])->default('general');
            $t->date('start_date');
            $t->date('end_date')->nullable();
            $t->enum('status', ['active', 'completed', 'archived'])->default('active');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('workout_plan_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('workout_plan_id')->constrained()->cascadeOnDelete();
            $t->tinyInteger('day_of_week'); // 1=Mon..7=Sun
            $t->string('exercise', 150);
            $t->unsignedSmallInteger('sets')->nullable();
            $t->string('reps', 30)->nullable();
            $t->decimal('weight', 6, 2)->nullable();
            $t->unsignedSmallInteger('rest_seconds')->nullable();
            $t->unsignedSmallInteger('order_idx')->default(0);
        });

        Schema::create('diet_plans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->foreignId('trainer_id')->constrained('users')->cascadeOnDelete();
            $t->string('title', 150);
            $t->unsignedSmallInteger('calories_target')->nullable();
            $t->unsignedSmallInteger('protein_g')->nullable();
            $t->unsignedSmallInteger('carbs_g')->nullable();
            $t->unsignedSmallInteger('fats_g')->nullable();
            $t->date('start_date');
            $t->date('end_date')->nullable();
            $t->enum('status', ['active', 'completed', 'archived'])->default('active');
            $t->text('notes')->nullable();
            $t->timestamps();
        });

        Schema::create('diet_plan_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('diet_plan_id')->constrained()->cascadeOnDelete();
            $t->enum('meal', ['breakfast', 'mid_morning', 'lunch', 'evening', 'dinner', 'pre_workout', 'post_workout']);
            $t->string('item', 150);
            $t->string('quantity', 60)->nullable();
            $t->unsignedSmallInteger('calories')->nullable();
            $t->unsignedSmallInteger('order_idx')->default(0);
        });

        Schema::create('progress_logs', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->date('logged_at');
            $t->decimal('weight_kg', 5, 2)->nullable();
            $t->decimal('height_cm', 5, 2)->nullable();
            $t->decimal('body_fat_percent', 5, 2)->nullable();
            $t->decimal('chest', 5, 2)->nullable();
            $t->decimal('waist', 5, 2)->nullable();
            $t->decimal('hip', 5, 2)->nullable();
            $t->decimal('bicep', 5, 2)->nullable();
            $t->decimal('thigh', 5, 2)->nullable();
            $t->string('photo_front')->nullable();
            $t->string('photo_side')->nullable();
            $t->string('photo_back')->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->index(['member_id', 'logged_at']);
        });

        Schema::create('pt_sessions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->foreignId('trainer_id')->constrained('users')->cascadeOnDelete();
            $t->timestamp('scheduled_at');
            $t->unsignedSmallInteger('duration_minutes')->default(60);
            $t->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled');
            $t->decimal('rate', 10, 2)->nullable();
            $t->text('notes')->nullable();
            $t->timestamps();
            $t->index(['gym_id', 'branch_id', 'scheduled_at']);
        });

        Schema::create('leads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->string('name', 120);
            $t->string('phone', 20)->index();
            $t->string('email', 180)->nullable();
            $t->enum('source', ['walk_in', 'referral', 'facebook', 'instagram', 'google', 'website', 'whatsapp', 'other'])->default('walk_in');
            $t->string('interest', 120)->nullable();
            $t->enum('status', ['new', 'contacted', 'qualified', 'trial', 'converted', 'lost'])->default('new');
            $t->foreignId('assigned_to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('next_followup_at')->nullable();
            $t->text('notes')->nullable();
            $t->foreignId('converted_member_id')->nullable()->constrained('members')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['gym_id', 'branch_id', 'status']);
        });

        Schema::create('lead_followups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('lead_id')->constrained()->cascadeOnDelete();
            $t->timestamp('followup_at');
            $t->enum('type', ['call', 'whatsapp', 'email', 'visit'])->default('call');
            $t->string('outcome', 60)->nullable();
            $t->text('notes')->nullable();
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('notifications_log', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $t->enum('channel', ['whatsapp', 'sms', 'email', 'push']);
            $t->enum('recipient_type', ['member', 'lead', 'staff']);
            $t->unsignedBigInteger('recipient_id');
            $t->string('template_key', 80)->nullable();
            $t->json('payload')->nullable();
            $t->string('provider', 40)->nullable();
            $t->string('provider_message_id', 120)->nullable();
            $t->enum('status', ['queued', 'sent', 'delivered', 'read', 'failed'])->default('queued');
            $t->text('error')->nullable();
            $t->timestamp('sent_at')->nullable();
            $t->timestamp('delivered_at')->nullable();
            $t->timestamps();
            $t->index(['gym_id', 'channel', 'status']);
        });

        Schema::create('biometric_devices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->string('name', 100);
            $t->enum('vendor', ['zkteco', 'essl', 'mantra', 'suprema', 'other'])->default('other');
            $t->string('serial', 80)->unique();
            $t->string('ip', 45)->nullable();
            $t->unsignedSmallInteger('port')->nullable();
            $t->string('api_key')->nullable();
            $t->timestamp('last_sync_at')->nullable();
            $t->enum('status', ['online', 'offline', 'error'])->default('offline');
            $t->json('settings')->nullable();
            $t->timestamps();
        });

        Schema::create('biometric_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('device_id')->constrained('biometric_devices')->cascadeOnDelete();
            $t->string('external_user_id', 60);
            $t->timestamp('event_at');
            $t->enum('event_type', ['check_in', 'check_out', 'unknown'])->default('unknown');
            $t->json('raw_payload')->nullable();
            $t->timestamp('processed_at')->nullable();
            $t->foreignId('matched_member_id')->nullable()->constrained('members')->nullOnDelete();
            $t->timestamps();
            $t->index(['device_id', 'event_at']);
        });

        Schema::create('ai_recommendations', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->nullable()->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->nullable()->constrained()->cascadeOnDelete();
            $t->enum('type', ['workout', 'diet', 'reengagement', 'upsell']);
            $t->json('prompt_context')->nullable();
            $t->json('response')->nullable();
            $t->string('model', 60)->nullable();
            $t->unsignedInteger('tokens_in')->default(0);
            $t->unsignedInteger('tokens_out')->default(0);
            $t->enum('status', ['pending', 'success', 'failed'])->default('pending');
            $t->foreignId('created_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
        });

        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->foreignId('branch_id')->constrained()->cascadeOnDelete();
            $t->foreignId('membership_id')->constrained()->cascadeOnDelete();
            $t->string('invoice_number', 50)->unique();
            $t->foreignId('issued_to_member_id')->constrained('members')->cascadeOnDelete();
            $t->decimal('subtotal', 10, 2);
            $t->decimal('discount', 10, 2)->default(0);
            $t->decimal('tax', 10, 2)->default(0);
            $t->decimal('total', 10, 2);
            $t->decimal('due_amount', 10, 2)->default(0);
            $t->date('due_date')->nullable();
            $t->enum('status', ['paid', 'partial', 'unpaid', 'overdue'])->default('unpaid');
            $t->string('pdf_path')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void {
        foreach ([
            'invoices', 'ai_recommendations', 'biometric_events', 'biometric_devices',
            'notifications_log', 'lead_followups', 'leads', 'pt_sessions',
            'progress_logs', 'diet_plan_items', 'diet_plans', 'workout_plan_items', 'workout_plans',
        ] as $tbl) {
            Schema::dropIfExists($tbl);
        }
    }
};
