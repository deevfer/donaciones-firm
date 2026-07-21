@extends('cms.layout')

@section('title', 'Configuración')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Configuración</p>
            <h1>{{ $isAdmin ? 'Visa y banco' : 'Cuenta bancaria' }}</h1>
            <p class="page-copy">
                {{ $isAdmin ? 'Administra el entorno de Visa/CyberSource, credenciales test/producción y datos de transferencia.' : 'Administra los datos de transferencia bancaria visibles en el checkout.' }}
            </p>
        </div>
    </div>

    <form class="section-stack" method="post" action="{{ route('cms.settings.update') }}">
        @csrf
        @method('put')

        @if($isAdmin)
            <section class="card card-pad">
                <h2 class="panel-title">Configuración general de Visa</h2>
                <div class="form-grid">
                    <div class="field">
                        <label for="cybersource_environment">Entorno activo</label>
                        <select id="cybersource_environment" name="cybersource_environment" required>
                            <option value="test" @selected(old('cybersource_environment', $settings['environment']) === 'test')>Test</option>
                            <option value="production" @selected(old('cybersource_environment', $settings['environment']) === 'production')>Producción</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="cybersource_checkout_flow">Tipo de checkout</label>
                        <select id="cybersource_checkout_flow" name="cybersource_checkout_flow" required>
                            <option value="unified_checkout" @selected(old('cybersource_checkout_flow', $settings['checkout_flow']) === 'unified_checkout')>Unified Checkout</option>
                            <option value="flex" @selected(old('cybersource_checkout_flow', $settings['checkout_flow']) === 'flex')>Flex Microform</option>
                            <option value="secure_acceptance" @selected(old('cybersource_checkout_flow', $settings['checkout_flow']) === 'secure_acceptance')>Secure Acceptance</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="cybersource_currency">Moneda</label>
                        <input id="cybersource_currency" name="cybersource_currency" maxlength="3" value="{{ old('cybersource_currency', $settings['currency']) }}" required>
                    </div>

                    <div class="field">
                        <label for="cybersource_locale">Idioma</label>
                        <input id="cybersource_locale" name="cybersource_locale" value="{{ old('cybersource_locale', $settings['locale']) }}" required>
                    </div>

                    <div class="field full">
                        <label for="cybersource_target_origin">Origen HTTPS autorizado</label>
                        <input id="cybersource_target_origin" name="cybersource_target_origin" type="url" value="{{ old('cybersource_target_origin', $settings['target_origin']) }}">
                    </div>

                    <div class="field">
                        <label for="cybersource_payment_endpoint">Endpoint de cobro</label>
                        <input id="cybersource_payment_endpoint" name="cybersource_payment_endpoint" value="{{ old('cybersource_payment_endpoint', $settings['payment_endpoint']) }}" required>
                    </div>

                    <div class="field">
                        <label for="cybersource_token_field">Campo de token</label>
                        <select id="cybersource_token_field" name="cybersource_token_field" required>
                            <option value="token_information" @selected(old('cybersource_token_field', $settings['token_field']) === 'token_information')>token_information</option>
                            <option value="fluid_data" @selected(old('cybersource_token_field', $settings['token_field']) === 'fluid_data')>fluid_data</option>
                        </select>
                    </div>

                    <div class="field full">
                        <label for="cybersource_flex_library_url">URL librería Flex</label>
                        <input id="cybersource_flex_library_url" name="cybersource_flex_library_url" type="url" value="{{ old('cybersource_flex_library_url', $settings['flex_library_url']) }}" required>
                    </div>

                    <div class="field full">
                        <label for="cybersource_unified_checkout_library_url">URL librería Unified Checkout</label>
                        <input id="cybersource_unified_checkout_library_url" name="cybersource_unified_checkout_library_url" type="url" value="{{ old('cybersource_unified_checkout_library_url', $settings['unified_checkout_library_url']) }}" required>
                    </div>
                </div>
            </section>

            @foreach(['test' => 'Test', 'production' => 'Producción'] as $environment => $label)
                <section class="card card-pad">
                    <h2 class="panel-title">Credenciales Visa {{ $label }}</h2>
                    <div class="form-grid">
                        <div class="field">
                            <label for="{{ $environment }}_merchant_id">Merchant ID</label>
                            <input id="{{ $environment }}_merchant_id" name="{{ $environment }}_merchant_id" value="{{ old($environment . '_merchant_id', $settings[$environment]['merchant_id']) }}">
                        </div>

                        <div class="field">
                            <label for="{{ $environment }}_api_key_id">API Key ID</label>
                            <input id="{{ $environment }}_api_key_id" name="{{ $environment }}_api_key_id" value="{{ old($environment . '_api_key_id', $settings[$environment]['api_key_id']) }}">
                        </div>

                        <div class="field">
                            <label for="{{ $environment }}_shared_secret_key">API Shared Secret Key</label>
                            <input id="{{ $environment }}_shared_secret_key" name="{{ $environment }}_shared_secret_key" type="password" placeholder="{{ $settings[$environment]['shared_secret_masked'] }}">
                        </div>

                        <div class="field">
                            <label for="{{ $environment }}_host">Host</label>
                            <input id="{{ $environment }}_host" name="{{ $environment }}_host" value="{{ old($environment . '_host', $settings[$environment]['host']) }}" required>
                        </div>

                        <div class="field">
                            <label for="{{ $environment }}_profile_id">Secure Acceptance Profile ID</label>
                            <input id="{{ $environment }}_profile_id" name="{{ $environment }}_profile_id" value="{{ old($environment . '_profile_id', $settings[$environment]['profile_id']) }}">
                        </div>

                        <div class="field">
                            <label for="{{ $environment }}_access_key">Secure Acceptance Access Key</label>
                            <input id="{{ $environment }}_access_key" name="{{ $environment }}_access_key" value="{{ old($environment . '_access_key', $settings[$environment]['access_key']) }}">
                        </div>

                        <div class="field">
                            <label for="{{ $environment }}_secret_key">Secure Acceptance Secret Key</label>
                            <input id="{{ $environment }}_secret_key" name="{{ $environment }}_secret_key" type="password" placeholder="{{ $settings[$environment]['secret_masked'] }}">
                        </div>

                        <div class="field">
                            <label for="{{ $environment }}_secure_acceptance_endpoint">Secure Acceptance endpoint</label>
                            <input id="{{ $environment }}_secure_acceptance_endpoint" name="{{ $environment }}_secure_acceptance_endpoint" type="url" value="{{ old($environment . '_secure_acceptance_endpoint', $settings[$environment]['secure_acceptance_endpoint']) }}" required>
                        </div>
                    </div>
                </section>
            @endforeach
        @endif

        <section class="card card-pad">
            <h2 class="panel-title">Cuenta bancaria para transferencias</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="bank_name">Banco</label>
                    <input id="bank_name" name="bank_name" value="{{ old('bank_name', $bank['bank_name']) }}" required>
                </div>

                <div class="field">
                    <label for="bank_account_type">Tipo de cuenta</label>
                    <input id="bank_account_type" name="bank_account_type" value="{{ old('bank_account_type', $bank['account_type']) }}" required>
                </div>

                <div class="field">
                    <label for="bank_account_number">Número de cuenta</label>
                    <input id="bank_account_number" name="bank_account_number" value="{{ old('bank_account_number', $bank['account_number']) }}" required>
                </div>

                <div class="field">
                    <label for="bank_currency">Moneda</label>
                    <input id="bank_currency" name="bank_currency" maxlength="3" value="{{ old('bank_currency', $bank['currency']) }}" required>
                </div>

                <div class="field full">
                    <label for="bank_account_name">Nombre de la cuenta</label>
                    <input id="bank_account_name" name="bank_account_name" value="{{ old('bank_account_name', $bank['account_name']) }}" required>
                </div>

                <div class="field full">
                    <label for="bank_reference">Referencia solicitada</label>
                    <input id="bank_reference" name="bank_reference" value="{{ old('bank_reference', $bank['reference']) }}" required>
                </div>
            </div>
        </section>

        <div class="form-actions">
            <button class="button" type="submit">Guardar configuración</button>
        </div>
    </form>
@endsection
