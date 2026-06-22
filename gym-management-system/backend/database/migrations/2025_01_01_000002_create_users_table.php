<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('users', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150);
            $t->string('email', 180)->unique();
            $t->string('phone', 20)->nullable()->index();
            $t->timestamp('email_verified_at')->nullable();
            $t->string('password');
            $t->string('avatar_path')->nullable();
            $t->unsignedBigInteger('gym_id')->nullable()->index();
            $t->unsignedBigInteger('branch_id')->nullable()->index();
            $t->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $t->timestamp('last_login_at')->nullable();
            $t->rememberToken();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('password_reset_tokens', function (Blueprint $t) {
            $t->string('email')->primary();
            $t->string('token');
            $t->timestamp('created_at')->nullable();
        });

        Schema::create('staff_profiles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('designation', 100)->nullable();
            $t->string('specialization', 150)->nullable();
            $t->date('hire_date')->nullable();
            $t->decimal('salary', 10, 2)->nullable();
            $t->time('shift_start')->nullable();
            $t->time('shift_end')->nullable();
            $t->text('bio')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('staff_profiles');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
