<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('cybersource_token_id')->nullable()->after('postal_code')->index();
            $table->string('cybersource_customer_id')->nullable()->after('cybersource_token_id')->index();
            $table->string('cybersource_payment_instrument_id')->nullable()->after('cybersource_customer_id')->index();
            $table->string('cybersource_instrument_identifier_id')->nullable()->after('cybersource_payment_instrument_id')->index();
            $table->string('cybersource_payment_account_reference')->nullable()->after('cybersource_instrument_identifier_id')->index();
            $table->timestamp('cybersource_tokenized_at')->nullable()->after('cybersource_payment_account_reference');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn([
                'cybersource_token_id',
                'cybersource_customer_id',
                'cybersource_payment_instrument_id',
                'cybersource_instrument_identifier_id',
                'cybersource_payment_account_reference',
                'cybersource_tokenized_at',
            ]);
        });
    }
};
