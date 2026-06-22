<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('gyms', function (Blueprint $t) {
            $t->id();
            $t->string('name', 150);
            $t->string('slug', 160)->unique();
            $t->foreignId('owner_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('logo_path')->nullable();
            $t->string('timezone', 64)->default('UTC');
            $t->string('currency', 3)->default('INR');
            $t->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $t->json('settings')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->foreignId('gym_id')->constrained()->cascadeOnDelete();
            $t->string('name', 150);
            $t->string('code', 30);
            $t->string('address')->nullable();
            $t->string('city', 80)->nullable();
            $t->string('state', 80)->nullable();
            $t->string('country', 80)->nullable();
            $t->string('pincode', 20)->nullable();
            $t->string('phone', 30)->nullable();
            $t->string('email', 180)->nullable();
            $t->foreignId('manager_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->time('opening_time')->nullable();
            $t->time('closing_time')->nullable();
            $t->enum('status', ['active', 'inactive'])->default('active');
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['gym_id', 'code']);
            $t->index(['gym_id', 'status']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('branches');
        Schema::dropIfExists('gyms');
    }
};
