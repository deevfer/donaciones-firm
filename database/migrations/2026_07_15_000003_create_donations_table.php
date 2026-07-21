<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('session_id')->index();
            $table->string('status')->default('draft')->index();
            $table->unsignedTinyInteger('current_step')->default(1);
            $table->string('donation_type')->default('single');
            $table->string('donation_duration')->nullable();
            $table->decimal('amount', 10, 2)->default(50);
            $table->string('first_name')->nullable();
            $table->string('first_last_name')->nullable();
            $table->string('second_last_name')->nullable();
            $table->string('nit', 30)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('billing_country', 2)->default('GT');
            $table->string('billing_department')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
