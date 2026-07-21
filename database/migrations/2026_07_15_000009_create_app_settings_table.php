<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        $now = now();
        $settings = [
            'cybersource.environment' => env('CYBERSOURCE_ENVIRONMENT', 'test'),
            'cybersource.checkout_flow' => env('CYBERSOURCE_CHECKOUT_FLOW', 'unified_checkout'),
            'cybersource.currency' => env('CYBERSOURCE_CURRENCY', 'GTQ'),
            'cybersource.locale' => env('CYBERSOURCE_LOCALE', 'es'),
            'cybersource.transaction_type' => env('CYBERSOURCE_TRANSACTION_TYPE', 'sale'),
            'cybersource.payment_method' => env('CYBERSOURCE_PAYMENT_METHOD', 'card'),
            'cybersource.payment_endpoint' => env('CYBERSOURCE_PAYMENT_ENDPOINT', '/pts/v2/payments'),
            'cybersource.token_field' => env('CYBERSOURCE_TOKEN_FIELD', 'token_information'),
            'cybersource.flex_library_url' => env('CYBERSOURCE_FLEX_LIBRARY_URL', 'https://flex.cybersource.com/cybersource/assets/microform/0.11/flex-microform.min.js'),
            'cybersource.unified_checkout_library_url' => env('CYBERSOURCE_UNIFIED_CHECKOUT_LIBRARY_URL', 'https://flex.cybersource.com/cybersource/assets/unified-checkout/0.34/Accept.js'),
            'cybersource.target_origin' => env('CYBERSOURCE_TARGET_ORIGIN'),
            'cybersource.test.merchant_id' => env('CYBERSOURCE_TEST_MERCHANT_ID', env('CYBERSOURCE_MERCHANT_ID')),
            'cybersource.test.api_key_id' => env('CYBERSOURCE_TEST_API_KEY_ID'),
            'cybersource.test.shared_secret_key' => env('CYBERSOURCE_TEST_API_SHARED_SECRET_KEY'),
            'cybersource.test.host' => env('CYBERSOURCE_TEST_HOST', 'apitest.visaacceptance.com'),
            'cybersource.test.profile_id' => env('CYBERSOURCE_TEST_PROFILE_ID') ?: env('CYBERSOURCE_TEST_MERCHANT_ID'),
            'cybersource.test.access_key' => env('CYBERSOURCE_TEST_ACCESS_KEY') ?: env('CYBERSOURCE_TEST_API_KEY_ID'),
            'cybersource.test.secret_key' => env('CYBERSOURCE_TEST_SECRET_KEY') ?: env('CYBERSOURCE_TEST_API_SHARED_SECRET_KEY'),
            'cybersource.test.secure_acceptance_endpoint' => env('CYBERSOURCE_TEST_SECURE_ACCEPTANCE_ENDPOINT', 'https://testsecureacceptance.cybersource.com/silent/pay'),
            'cybersource.production.merchant_id' => env('CYBERSOURCE_PRODUCTION_MERCHANT_ID'),
            'cybersource.production.api_key_id' => env('CYBERSOURCE_PRODUCTION_API_KEY_ID'),
            'cybersource.production.shared_secret_key' => env('CYBERSOURCE_PRODUCTION_API_SHARED_SECRET_KEY'),
            'cybersource.production.host' => env('CYBERSOURCE_PRODUCTION_HOST', 'api.visaacceptance.com'),
            'cybersource.production.profile_id' => env('CYBERSOURCE_PRODUCTION_PROFILE_ID') ?: env('CYBERSOURCE_PRODUCTION_MERCHANT_ID'),
            'cybersource.production.access_key' => env('CYBERSOURCE_PRODUCTION_ACCESS_KEY') ?: env('CYBERSOURCE_PRODUCTION_API_KEY_ID'),
            'cybersource.production.secret_key' => env('CYBERSOURCE_PRODUCTION_SECRET_KEY') ?: env('CYBERSOURCE_PRODUCTION_API_SHARED_SECRET_KEY'),
            'cybersource.production.secure_acceptance_endpoint' => env('CYBERSOURCE_PRODUCTION_SECURE_ACCEPTANCE_ENDPOINT', 'https://secureacceptance.cybersource.com/silent/pay'),
            'bank.name' => 'Banco de Prueba',
            'bank.account_type' => 'Cuenta monetaria',
            'bank.account_number' => '000-000000-0',
            'bank.account_name' => 'Fundación Infantil Ronald McDonald Guatemala',
            'bank.currency' => env('CYBERSOURCE_CURRENCY', 'GTQ'),
            'bank.reference' => 'Nombre completo o NIT del donante',
        ];

        DB::table('app_settings')->insert(collect($settings)->map(fn ($value, $key) => [
            'key' => $key,
            'value' => filled($value) ? Crypt::encryptString((string) $value) : null,
            'created_at' => $now,
            'updated_at' => $now,
        ])->values()->all());
    }

    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
