<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('recurring_status', 30)->nullable()->after('cybersource_tokenized_at')->index();
            $table->timestamp('next_recurring_charge_at')->nullable()->after('recurring_status')->index();
            $table->timestamp('last_recurring_charge_at')->nullable()->after('next_recurring_charge_at');
            $table->timestamp('recurring_retry_at')->nullable()->after('last_recurring_charge_at')->index();
            $table->unsignedSmallInteger('recurring_failed_attempts')->default(0)->after('recurring_retry_at');
            $table->text('recurring_last_error')->nullable()->after('recurring_failed_attempts');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn([
                'recurring_status',
                'next_recurring_charge_at',
                'last_recurring_charge_at',
                'recurring_retry_at',
                'recurring_failed_attempts',
                'recurring_last_error',
            ]);
        });
    }
};
