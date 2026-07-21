<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained()->cascadeOnDelete();
            $table->string('provider')->default('cybersource');
            $table->string('environment')->default('test');
            $table->string('status')->default('pending')->index();
            $table->string('decision')->nullable();
            $table->string('transaction_id')->nullable()->index();
            $table->string('reference_code')->nullable()->index();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('GTQ');
            $table->string('response_code')->nullable();
            $table->text('response_message')->nullable();
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
