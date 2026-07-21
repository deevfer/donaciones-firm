<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->string('cybersource_card_brand', 40)->nullable()->after('cybersource_payment_account_reference');
            $table->string('cybersource_card_last_four', 4)->nullable()->after('cybersource_card_brand');
            $table->string('cybersource_card_exp_month', 2)->nullable()->after('cybersource_card_last_four');
            $table->string('cybersource_card_exp_year', 4)->nullable()->after('cybersource_card_exp_month');
        });
    }

    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropColumn([
                'cybersource_card_brand',
                'cybersource_card_last_four',
                'cybersource_card_exp_month',
                'cybersource_card_exp_year',
            ]);
        });
    }
};
