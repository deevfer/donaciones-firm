<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Finalizar donación | Casa Ronald McDonald Guatemala</title>
    <link rel="icon" href="/assets/donaciones/favicon-32.png" sizes="32x32">
    <link rel="icon" href="/assets/donaciones/favicon-192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="/assets/donaciones/favicon-192.png">
    <style>
        @font-face {
            font-family: "Audrey Text";
            src: url("/assets/donaciones/AudreyText-RegularWEB.woff2") format("woff2");
            font-weight: 400;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: "Audrey Text";
            src: url("/assets/donaciones/AudreyText-BoldWEB.woff2") format("woff2");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        @font-face {
            font-family: "Audrey Display";
            src: url("/assets/donaciones/AudreyDisplay-BoldWEB.woff2") format("woff2");
            font-weight: 700;
            font-style: normal;
            font-display: swap;
        }

        :root {
            --cream: #fffde9;
            --red: #ed1c29;
            --black: #050505;
            --muted: #666;
            --line: #cfcfc4;
            --font-text: "Audrey Text", Arial, sans-serif;
            --font-display: "Audrey Display", "Audrey Text", Arial, sans-serif;
            --container: 1510px;
            --gutter: clamp(20px, 3vw, 58px);
            --container-gutter: clamp(18px, 3.2vw, 64px);
            --lavender: #cac4ff;
            --fs-button: 22px;
            --fs-footer-feature: 24px;
            --fs-footer-heading: 18px;
            --fs-footer-link: 15px;
            --fs-legal: 12px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--cream);
            color: var(--black);
            font-family: var(--font-text);
            letter-spacing: 0;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        img {
            display: block;
            max-width: 100%;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .checkout-header {
            width: min(calc(100% - (var(--gutter) * 2)), var(--container));
            margin: 0 auto;
            padding: 34px 0 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
        }

        .brand {
            width: clamp(125px, 8vw, 170px);
        }

        .back-link {
            color: var(--red);
            font-size: 14px;
            font-weight: 700;
        }

        .checkout-shell {
            width: min(calc(100% - (var(--gutter) * 2)), var(--container));
            margin: 0 auto;
            padding: 10px 0 70px;
        }

        h1 {
            margin: 0 0 44px;
            font-family: var(--font-display);
            font-size: clamp(38px, 3.8vw, 60px);
            line-height: .95em;
            font-weight: 700;
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.12fr) minmax(330px, .64fr);
            gap: clamp(34px, 4.2vw, 78px);
            align-items: start;
        }

        .checkout-form {
            display: grid;
            gap: 28px;
        }

        .checkout-section {
            display: grid;
            gap: 13px;
        }

        .checkout-section h2,
        .summary-title {
            margin: 0;
            font-family: var(--font-display);
            font-size: 22px;
            line-height: 1.1em;
            font-weight: 700;
        }

        .field-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .field {
            min-height: 52px;
            border: 1px solid #6e6e6e;
            border-radius: 5px;
            background: #fffef2;
            padding: 7px 10px;
            display: grid;
            align-content: center;
            gap: 2px;
        }

        .field.is-wide {
            grid-column: 1 / -1;
        }

        .field-label {
            color: #171717;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.1em;
        }

        .field-value,
        .field-control {
            width: 100%;
            border: 0;
            outline: 0;
            background: transparent;
            color: #2a2a2a;
            font-size: 15px;
            line-height: 1.15em;
        }

        .field-control {
            appearance: none;
            padding: 0;
        }

        select.field-control {
            cursor: pointer;
        }

        .field:focus-within {
            border-color: var(--red);
            box-shadow: 0 0 0 2px rgba(237, 28, 41, .12);
        }

        .payment-note {
            margin: 20px 0;
            color: var(--muted);
            font-size: 13px;
            line-height: 1.4em;
        }

        .payment-card {
            border: 1px solid var(--line);
            border-radius: 6px;
            background: rgba(255, 255, 255, .34);
            padding: 18px;
            display: grid;
            gap: 13px;
        }

        .payment-card-title {
            margin: 20px 0;
            font-family: var(--font-display);
            font-size: 18px;
            line-height: 1.1em;
        }

        .payment-method-selector {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }

        .payment-method-option {
            min-height: 52px;
            border: 1px solid var(--line);
            border-radius: 5px;
            background: #fffef2;
            padding: 10px 12px;
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--muted);
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .payment-method-option input {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: var(--red);
            flex: 0 0 auto;
        }

        .payment-method-option:has(input:checked) {
            border-color: var(--red);
            color: var(--black);
            box-shadow: 0 0 0 2px rgba(237, 28, 41, .08);
        }

        .payment-method-panel[hidden] {
            display: none;
        }

        .bank-transfer-box {
            border: 1px solid var(--line);
            border-radius: 5px;
            background: #fffef2;
            padding: 14px;
            display: grid;
            gap: 10px;
        }

        .bank-transfer-row {
            display: grid;
            grid-template-columns: minmax(110px, .42fr) minmax(0, 1fr);
            gap: 10px;
            font-size: 13px;
            line-height: 1.35em;
        }

        .bank-transfer-row strong {
            font-weight: 700;
        }

        .card-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .card-grid .field.is-wide {
            grid-column: 1 / -1;
        }

        .microform-field {
            display: block;
            width: 100%;
            height: 22px;
            overflow: hidden;
        }

        .microform-field iframe {
            width: 100% !important;
            height: 22px !important;
            border: 0 !important;
            display: block;
        }

        .unified-checkout-container {
            min-height: 74px;
            display: grid;
            align-items: center;
        }

        .saved-payment-block {
            display: grid;
            gap: 13px;
        }

        .saved-payment-block[hidden],
        .saved-card-cvv-field[hidden],
        [data-new-card-area][hidden] {
            display: none;
        }

        .save-payment {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.35em;
        }

        .save-payment input {
            width: 14px;
            height: 14px;
            margin: 1px 0 0;
            accent-color: var(--red);
            flex: 0 0 auto;
        }

        .save-payment strong {
            color: var(--black);
        }

        .payment-status {
            min-height: 16px;
            margin: 0;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.35em;
        }

        .payment-frame {
            display: none;
            width: 100%;
            min-height: 68px;
            border: 0;
        }

        .payment-frame.is-visible {
            display: none;
        }

        .pay-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 5px;
            background: var(--red);
            color: #fff;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .pay-button[hidden] {
            display: none;
        }

        .pay-button-heart {
            display: none;
            width: 16px;
            height: 14px;
            color: #fff7d6;
            flex: 0 0 auto;
        }

        .pay-button.has-heart .pay-button-heart {
            display: block;
        }

        .pay-button:disabled {
            cursor: not-allowed;
            background: #d4d4d4;
            color: #777;
        }

        .gateway-warning {
            margin: 0;
            color: var(--red);
            font-size: 11px;
            font-weight: 700;
            line-height: 1.35em;
        }

        .donate-shape {
            position: relative;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 170px;
            height: 54px;
            padding: 0 24px;
            border: 0;
            background: transparent;
            color: #fff;
            font-size: 24px;
            font-weight: 700;
            line-height: 1;
            z-index: 1;
        }

        .donate-shape::before {
            content: "";
            position: absolute;
            inset: 0;
            background: var(--red);
            clip-path: polygon(1% 6%, 18% 4%, 44% 3%, 70% 3%, 99% 7%, 98% 97%, 70% 94%, 36% 94%, 2% 98%);
            z-index: -1;
        }

        .donate-shape .heart {
            width: 24px;
            height: 21px;
            margin-right: 13px;
            transform: translateY(1px);
        }

        .summary-card {
            position: sticky;
            top: 24px;
            max-height: calc(100vh - 48px);
            border: 1px solid var(--line);
            border-radius: 6px;
            overflow: auto;
            background: rgba(255, 255, 255, .16);
        }

        .summary-block {
            padding: 22px 20px;
            border-bottom: 1px solid var(--line);
        }

        .summary-block:last-child {
            border-bottom: 0;
        }

        .summary-item {
            display: grid;
            grid-template-columns: 64px minmax(0, 1fr) auto;
            gap: 14px;
            align-items: start;
            margin-top: 20px;
        }

        .summary-logo {
            position: relative;
            width: 54px;
        }

        .summary-logo img {
            width: 48px;
        }

        .summary-badge {
            position: absolute;
            top: -9px;
            right: -1px;
            display: grid;
            place-items: center;
            width: 23px;
            height: 23px;
            border-radius: 50%;
            background: #000;
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .summary-name {
            margin: 0 0 6px;
            font-size: 15px;
            line-height: 1.22em;
            font-weight: 700;
        }

        .summary-detail {
            margin: 0;
            font-size: 12px;
            line-height: 1.35em;
        }

        .summary-price {
            font-size: 15px;
            white-space: nowrap;
        }

        .summary-line {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            font-size: 15px;
            line-height: 1.25em;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            gap: 20px;
            font-family: var(--font-display);
            font-size: 22px;
            line-height: 1.2em;
        }

        .site-footer {
            position: relative;
            background: var(--lavender);
            margin-top: 0;
            padding: 136px 52px 56px;
            overflow: hidden;
        }

        .site-footer::before {
            content: "";
            position: absolute;
            top: -1px;
            left: 0;
            width: 100%;
            height: 56px;
            background: var(--cream);
            clip-path: polygon(0 0, 100% 0, 100% 75%, 72% 45%, 47% 38%, 22% 48%, 0 73%);
        }

        .footer-top {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            gap: 48px;
            width: min(calc(100% - (var(--container-gutter) * 2)), 1850px);
            margin: 0 auto 125px;
        }

        .footer-logo {
            width: clamp(260px, 21vw, 430px);
        }

        .quick-links {
            display: grid;
            gap: 14px;
            justify-self: center;
            font-family: var(--font-display);
            font-size: var(--fs-footer-feature);
            line-height: 1.3em;
            font-weight: 700;
        }

        .footer-donate {
            justify-self: end;
        }

        .footer-donate .donate-shape {
            min-width: 190px;
            height: 61px;
            font-size: var(--fs-button);
        }

        .footer-links {
            width: min(calc(100% - (var(--container-gutter) * 2)), 1850px);
            margin: 0 auto;
            display: grid;
            grid-template-columns: 1.1fr 1.05fr 1fr;
            gap: clamp(46px, 7vw, 130px);
        }

        .footer-col {
            display: grid;
            align-content: start;
            gap: 30px;
        }

        .footer-group {
            display: grid;
            gap: 22px;
        }

        .footer-heading {
            margin: 0 0 22px;
            font-family: var(--font-display);
            font-size: var(--fs-footer-heading);
            line-height: 1.3em;
            font-weight: 700;
            letter-spacing: 0;
        }

        .footer-list {
            display: grid;
            gap: 22px;
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: var(--fs-footer-link);
            line-height: 1.3em;
        }

        .legal-row {
            width: min(calc(100% - (var(--container-gutter) * 2)), 1850px);
            margin: 145px auto 0;
            display: grid;
            grid-template-columns: 1fr 1.25fr auto;
            align-items: end;
            gap: 58px;
        }

        .legal {
            margin: 0;
            font-size: var(--fs-legal);
            line-height: 1.3em;
        }

        .badges {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 42px;
        }

        .badges img:first-child {
            width: clamp(190px, 11vw, 300px);
        }

        .badges img:last-child {
            width: clamp(86px, 5.6vw, 132px);
        }

        @media (max-width: 1050px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }

            .summary-card {
                position: static;
                max-height: none;
                overflow: hidden;
            }

            h1 {
                margin-bottom: 44px;
            }

            .footer-top,
            .footer-links,
            .legal-row {
                grid-template-columns: 1fr 1fr;
            }

            .footer-donate {
                justify-self: start;
            }

            .legal-row {
                align-items: start;
            }

            .badges {
                grid-column: 1 / -1;
                justify-content: flex-start;
            }
        }

        @media (max-width: 680px) {
            :root {
                --fs-button: 18px;
                --fs-footer-feature: 19px;
                --fs-footer-heading: 19px;
                --fs-footer-link: 14px;
                --fs-legal: 10px;
            }

            .checkout-header {
                padding-top: 22px;
            }

            .brand {
                width: 116px;
            }

            .back-link {
                font-size: 14px;
            }

            h1 {
                font-size: 34px;
                margin-bottom: 26px;
            }

            .checkout-form {
                gap: 24px;
            }

            .checkout-section h2,
            .summary-title {
                font-size: 18px;
            }

            .field-grid {
                grid-template-columns: 1fr;
                gap: 13px;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }

            .payment-method-selector {
                grid-template-columns: 1fr;
            }

            .bank-transfer-row {
                grid-template-columns: 1fr;
                gap: 2px;
            }

            .field {
                min-height: 50px;
                padding: 7px 10px;
            }

            .field-label {
                font-size: 11px;
            }

            .field-value,
            .field-control {
                font-size: 15px;
            }

            .summary-block {
                padding: 18px 14px;
            }

            .summary-item {
                grid-template-columns: 52px minmax(0, 1fr);
                gap: 14px;
            }

            .summary-price {
                grid-column: 2;
            }

            .summary-logo,
            .summary-logo img {
                width: 52px;
            }

            .summary-badge {
                right: -4px;
            }

            .summary-total {
                font-size: 20px;
            }

            .site-footer {
                padding: 94px 24px 44px;
            }

            .footer-top {
                grid-template-columns: 1fr;
                gap: 34px;
                margin-bottom: 72px;
            }

            .quick-links {
                justify-self: start;
            }

            .footer-links {
                grid-template-columns: 1fr;
                gap: 48px;
            }

            .legal-row {
                grid-template-columns: 1fr;
                gap: 24px;
            }

            .badges {
                gap: 24px;
            }
        }
    </style>
</head>
<body>
    @php
        $amount = number_format((float) $donation->amount, 2, '.', ',');
        $typeLabel = $donation->donation_type === 'monthly' ? 'Donación mensual' : 'Donación única';
        $recurrenceLabel = $donation->donation_type === 'monthly' ? $durationLabel : 'Única';
        $fullName = trim($donation->first_name . ' ' . $donation->first_last_name . ' ' . $donation->second_last_name);
        $currentMonth = (int) date('m');
        $currentYear = (int) date('Y');
        $selectedPaymentMethod = old('payment_method', 'card');
        $selectedSavedPaymentInstrument = old('saved_payment_instrument_id');
    @endphp

    <header class="checkout-header">
        <a href="{{ route('donations.index') }}" class="brand" aria-label="Casa Ronald McDonald Guatemala">
            <img src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">
        </a>
        <a class="back-link" href="{{ route('donations.index') }}">Regresar al formulario</a>
    </header>

    <main class="checkout-shell">
        <h1>Finalizar donación</h1>

        <div class="checkout-grid">
            <form class="checkout-form" method="post" action="{{ route('donations.checkout.pay', [], false) }}" aria-label="Datos de pago">
                @csrf

                <div class="checkout-section">
                    <h2>Información de contacto</h2>
                    <label class="field is-wide">
                        <span class="field-label">Correo electrónico</span>
                        <input class="field-control" name="email" type="email" value="{{ old('email', $donation->email) }}" required>
                    </label>
                </div>

                <div class="checkout-section">
                    <h2>Dirección de facturación</h2>

                    <label class="field is-wide">
                        <span class="field-label">País o región</span>
                        <select class="field-control" name="billing_country" required>
                            @foreach ($countries as $code => $name)
                                <option value="{{ $code }}" @selected(old('billing_country', $donation->billing_country ?: 'GT') === $code)>
                                    {{ $name }}
                                </option>
                            @endforeach
                        </select>
                    </label>

                    <div class="field-grid">
                        <label class="field">
                            <span class="field-label">Nombre</span>
                            <input class="field-control" name="first_name" type="text" value="{{ old('first_name', $donation->first_name) }}" required>
                        </label>

                        <label class="field">
                            <span class="field-label">Primer apellido</span>
                            <input class="field-control" name="first_last_name" type="text" value="{{ old('first_last_name', $donation->first_last_name) }}" required>
                        </label>

                        <label class="field">
                            <span class="field-label">Segundo apellido</span>
                            <input class="field-control" name="second_last_name" type="text" value="{{ old('second_last_name', $donation->second_last_name) }}">
                        </label>

                        <label class="field">
                            <span class="field-label">Departamento</span>
                            <input class="field-control" name="billing_department" type="text" value="{{ old('billing_department', $donation->billing_department ?: 'Guatemala') }}">
                        </label>

                        <label class="field is-wide">
                            <span class="field-label">Dirección</span>
                            <input class="field-control" name="address" type="text" value="{{ old('address', $donation->address) }}" required>
                        </label>

                        <label class="field">
                            <span class="field-label">Ciudad</span>
                            <input class="field-control" name="city" type="text" value="{{ old('city', $donation->city) }}" required>
                        </label>

                        <label class="field">
                            <span class="field-label">Código postal</span>
                            <input class="field-control" name="postal_code" type="text" value="{{ old('postal_code', $donation->postal_code) }}" required>
                        </label>

                        <label class="field">
                            <span class="field-label">Teléfono</span>
                            <input class="field-control" name="phone" type="tel" value="{{ old('phone', $donation->phone) }}" required>
                        </label>
                    </div>
                </div>

                <div class="checkout-section">
                    <h2>Información de pago</h2>

                    <div class="payment-card">
                        @if ($donation->donation_type === 'single')
                            <div class="payment-method-selector" role="radiogroup" aria-label="Método de pago">
                                <label class="payment-method-option">
                                    <input type="radio" name="payment_method" value="card" @checked($selectedPaymentMethod !== 'bank_transfer')>
                                    <span>Pago con tarjeta</span>
                                </label>

                                <label class="payment-method-option">
                                    <input type="radio" name="payment_method" value="bank_transfer" @checked($selectedPaymentMethod === 'bank_transfer')>
                                    <span>Transferencia bancaria</span>
                                </label>
                            </div>
                        @else
                            <input type="hidden" name="payment_method" value="card">
                        @endif

                        <div class="payment-method-panel" data-payment-method-panel="card">
                            @if ($savedCards->isNotEmpty() && $cybersourceCheckoutFlow !== 'secure_acceptance')
                                <div class="saved-payment-block">
                                    <label class="field is-wide">
                                        <span class="field-label">Tarjeta guardada</span>
                                        <select class="field-control" id="saved-payment-instrument" name="saved_payment_instrument_id">
                                            <option value="">Usar una nueva tarjeta</option>
                                            @foreach ($savedCards as $savedCard)
                                                <option value="{{ $savedCard['payment_instrument_id'] }}" @selected($selectedSavedPaymentInstrument === $savedCard['payment_instrument_id'])>
                                                    {{ $savedCard['label'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </label>

                                    <label class="field saved-card-cvv-field" id="saved-card-cvv-field" hidden>
                                        <span class="field-label">Código de seguridad</span>
                                        <input class="field-control" id="saved-card-cvv" name="saved_card_cvv" type="password" inputmode="numeric" autocomplete="cc-csc" placeholder="CVV" maxlength="4">
                                    </label>
                                </div>
                            @endif

                            @if ($cybersourceCheckoutFlow === 'secure_acceptance')
                                <h3 class="payment-card-title">Visa Secure Acceptance</h3>
                                <p class="payment-note">Ingresa los datos de tu tarjeta para procesarlos con Visa / CyberSource. Casa Ronald McDonald Guatemala no almacena números de tarjeta ni códigos de seguridad.</p>

                                <input type="hidden" id="card-type" name="card_type" value="">
                                <input type="hidden" id="card-expiry-date" name="card_expiry_date" value="">

                                <div class="card-grid">
                                    <label class="field is-wide">
                                        <span class="field-label">Número de tarjeta</span>
                                        <input class="field-control" id="card-number-input" name="card_number" type="text" inputmode="numeric" autocomplete="cc-number" placeholder="0000 0000 0000 0000" required>
                                    </label>

                                    <label class="field">
                                        <span class="field-label">Mes de vencimiento</span>
                                        <select class="field-control" id="expiration-month" required>
                                            @for ($month = 1; $month <= 12; $month++)
                                                @php $monthValue = str_pad((string) $month, 2, '0', STR_PAD_LEFT); @endphp
                                                <option value="{{ $monthValue }}" @selected($month === $currentMonth)>
                                                    {{ $monthValue }}
                                                </option>
                                            @endfor
                                        </select>
                                    </label>

                                    <label class="field">
                                        <span class="field-label">Año de vencimiento</span>
                                        <select class="field-control" id="expiration-year" required>
                                            @for ($year = $currentYear; $year <= $currentYear + 15; $year++)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </label>

                                    <label class="field">
                                        <span class="field-label">Código de seguridad</span>
                                        <input class="field-control" id="card-cvn-input" name="card_cvn" type="password" inputmode="numeric" autocomplete="cc-csc" placeholder="CVV" required>
                                    </label>
                                </div>

                                <p class="payment-status" id="payment-status" aria-live="polite">
                                    @if ($cybersourceConfigured)
                                        Pago seguro listo.
                                    @else
                                        Configura Visa Secure Acceptance para habilitar el pago.
                                    @endif
                                </p>

                                <iframe class="payment-frame" id="secure-acceptance-frame" name="secure-acceptance-frame" title="Resultado de Visa Secure Acceptance"></iframe>
                            @elseif ($cybersourceCheckoutFlow === 'unified_checkout')
                                <h3 class="payment-card-title">Pago seguro con Visa</h3>
                                <p class="payment-note">Ingresa los datos de tu tarjeta en el formulario seguro de Visa. Casa Ronald McDonald Guatemala no almacena números de tarjeta ni códigos de seguridad.</p>

                                <input type="hidden" id="transient-token" name="transient_token" value="">

                                @if ($donation->donation_type === 'monthly')
                                    <label class="save-payment" data-new-card-area>
                                        <input type="checkbox" id="save-payment-method" name="save_payment_method" value="yes" required>
                                        <span><strong>Donación mensual:</strong> Para donar mensualmente es necesario guardar la información encriptada de pago para realizar los cobros recurrentes. No almacenamos número de tarjeta ni CVV.</span>
                                    </label>
                                @else
                                    <label class="save-payment" data-new-card-area>
                                        <input type="checkbox" id="save-payment-method" name="save_payment_method" value="yes">
                                        <span>Guardar información tokenizada para futuros pagos. No almacenamos número de tarjeta ni CVV.</span>
                                    </label>
                                @endif

                                <div class="unified-checkout-container" id="buttonPaymentListContainer" data-new-card-area></div>

                                <p class="payment-status" id="payment-status" aria-live="polite">
                                    @if ($cybersourceConfigured)
                                        Preparando Visa Unified Checkout...
                                    @else
                                        Configura CyberSource para habilitar el pago.
                                    @endif
                                </p>
                            @else
                                <h3 class="payment-card-title">Tarjeta Visa o Mastercard</h3>
                                <p class="payment-note">Ingresa los datos de tu tarjeta en los campos seguros de Visa / CyberSource. Casa Ronald McDonald Guatemala no almacena números de tarjeta ni códigos de seguridad.</p>

                                <input type="hidden" id="transient-token" name="transient_token" value="">

                                <div class="card-grid" data-new-card-area>
                                    <label class="field is-wide">
                                        <span class="field-label">Número de tarjeta</span>
                                        <span class="microform-field" id="card-number"></span>
                                    </label>

                                    <label class="field">
                                        <span class="field-label">Mes de vencimiento</span>
                                        <select class="field-control" id="expiration-month" required>
                                            @for ($month = 1; $month <= 12; $month++)
                                                @php $monthValue = str_pad((string) $month, 2, '0', STR_PAD_LEFT); @endphp
                                                <option value="{{ $monthValue }}" @selected($month === $currentMonth)>
                                                    {{ $monthValue }}
                                                </option>
                                            @endfor
                                        </select>
                                    </label>

                                    <label class="field">
                                        <span class="field-label">Año de vencimiento</span>
                                        <select class="field-control" id="expiration-year" required>
                                            @for ($year = $currentYear; $year <= $currentYear + 15; $year++)
                                                <option value="{{ $year }}">{{ $year }}</option>
                                            @endfor
                                        </select>
                                    </label>

                                    <label class="field">
                                        <span class="field-label">Código de seguridad</span>
                                        <span class="microform-field" id="security-code"></span>
                                    </label>
                                </div>

                                <p class="payment-status" id="payment-status" aria-live="polite">
                                    @if ($cybersourceConfigured)
                                        Preparando campos seguros de tarjeta...
                                    @else
                                        Configura CyberSource para habilitar el pago.
                                    @endif
                                </p>
                            @endif
                        </div>

                        @if ($donation->donation_type === 'single')
                            <div class="payment-method-panel" data-payment-method-panel="bank_transfer" hidden>
                                <h3 class="payment-card-title">Transferencia bancaria</h3>
                                <p class="payment-note">Realiza la transferencia al número de cuenta detallado a continuación. La donación quedará pendiente hasta confirmar el depósito.</p>

                                <div class="bank-transfer-box">
                                    <div class="bank-transfer-row">
                                        <strong>Banco</strong>
                                        <span>{{ $bankTransferInstructions['bank_name'] }}</span>
                                    </div>
                                    <div class="bank-transfer-row">
                                        <strong>Tipo de cuenta</strong>
                                        <span>{{ $bankTransferInstructions['account_type'] }}</span>
                                    </div>
                                    <div class="bank-transfer-row">
                                        <strong>No. de cuenta</strong>
                                        <span>{{ $bankTransferInstructions['account_number'] }}</span>
                                    </div>
                                    <div class="bank-transfer-row">
                                        <strong>A nombre de</strong>
                                        <span>{{ $bankTransferInstructions['account_name'] }}</span>
                                    </div>
                                    <div class="bank-transfer-row">
                                        <strong>Moneda</strong>
                                        <span>{{ $bankTransferInstructions['currency'] }}</span>
                                    </div>
                                    <div class="bank-transfer-row">
                                        <strong>Referencia</strong>
                                        <span>{{ $bankTransferInstructions['reference'] }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @php
                            $initialPayButtonUsesSavedCard = $selectedPaymentMethod !== 'bank_transfer' && filled($selectedSavedPaymentInstrument);
                            $initialPayButtonHasHeart = $selectedPaymentMethod === 'bank_transfer' || $initialPayButtonUsesSavedCard;
                            $initialPayButtonLabel = $selectedPaymentMethod === 'bank_transfer' ? 'Finalizar donación' : 'Donar Q'.$amount;
                        @endphp
                        <button class="pay-button @if($initialPayButtonHasHeart) has-heart @endif" id="pay-button" type="submit" data-card-label="Donar Q{{ $amount }}" data-bank-label="Finalizar donación" @disabled($donation->donation_type === 'monthly' && ! $cybersourceConfigured) @if ($cybersourceCheckoutFlow === 'unified_checkout' && $selectedPaymentMethod !== 'bank_transfer' && ! $initialPayButtonUsesSavedCard) hidden @endif>
                            <svg class="pay-button-heart" data-pay-button-heart viewBox="0 0 32 28" fill="currentColor" aria-hidden="true">
                                <path d="M16 27.2 13.8 25.1C6 18.1 1 13.5 1 7.9 1 3.3 4.6 0 9.1 0c2.6 0 5.1 1.2 6.9 3.2C17.8 1.2 20.3 0 22.9 0 27.4 0 31 3.3 31 7.9c0 5.6-5 10.2-12.8 17.2L16 27.2Z"/>
                            </svg>
                            <span data-pay-button-label>{{ $initialPayButtonLabel }}</span>
                        </button>

                        @unless ($cybersourceConfigured)
                            <p class="gateway-warning">CyberSource está en modo {{ $cybersourceEnvironment === 'production' ? 'producción' : 'prueba' }}. Completa las credenciales en `.env` para habilitar pago con tarjeta.</p>
                        @endunless

                        @if ($errors->any())
                            <p class="gateway-warning">Revisa los campos marcados. Todos los datos de facturación requeridos deben estar completos.</p>
                        @endif

                        @if (session('payment_error'))
                            <p class="gateway-warning">{{ session('payment_error') }}</p>
                        @endif

                        @if (session('payment_notice'))
                            <p class="gateway-warning">{{ session('payment_notice') }}</p>
                        @endif
                    </div>
                </div>
            </form>

            <aside class="summary-card" aria-label="Resumen de la donación">
                <div class="summary-block">
                    <h2 class="summary-title">Resumen de la donación</h2>

                    <div class="summary-item">
                        <div class="summary-logo">
                            <img src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">
                            <span class="summary-badge">1</span>
                        </div>

                        <div>
                            <p class="summary-name">Donación Casa Ronald McDonald</p>
                            <p class="summary-detail">Q{{ $amount }}</p>
                            <p class="summary-detail">Tipo de donación: {{ $typeLabel }}</p>
                            <p class="summary-detail">Recurrencia: {{ $recurrenceLabel }}</p>
                            <p class="summary-detail">NIT: {{ $donation->nit }}</p>
                            <p class="summary-detail">Donante: {{ $fullName }}</p>
                        </div>

                        <div class="summary-price">Q{{ $amount }}</div>
                    </div>
                </div>

                <div class="summary-block">
                    <div class="summary-line">
                        <span>Subtotal</span>
                        <span>Q{{ $amount }}</span>
                    </div>
                </div>

                <div class="summary-block">
                    <div class="summary-total">
                        <span>Total</span>
                        <span>Q{{ $amount }}</span>
                    </div>
                </div>
            </aside>
        </div>
    </main>

    <footer class="site-footer" aria-label="Pie de pagina">
        <div class="footer-top">
            <img class="footer-logo" src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">

            <div class="quick-links">
                <a href="https://casaronaldmcdonald.org.gt/contactanos/">Contáctanos</a>
                <a href="https://casaronaldmcdonald.org.gt/historias/">Historias</a>
                <a href="https://casaronaldmcdonald.org.gt/eventos/">Eventos</a>
            </div>

            <div class="footer-donate">
                <a href="https://casaronaldmcdonald.org.gt/donar/" class="donate-shape">
                    <svg class="heart" viewBox="0 0 32 28" fill="currentColor" aria-hidden="true">
                        <path d="M15.9 27.2C8.3 21.3 2 16.2 2 9.7 2 5.3 5.2 2 9.3 2c2.7 0 5.1 1.5 6.6 3.8C17.4 3.5 19.8 2 22.5 2 26.7 2 30 5.3 30 9.7c0 6.5-6.5 11.6-14.1 17.5Z"/>
                    </svg>
                    Donar
                </a>
            </div>
        </div>

        <div class="footer-links">
            <section class="footer-col">
                <div class="footer-group">
                    <h2 class="footer-heading">Sobre Nosotros</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestra-historia/">Nuestra historia</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestro-impacto/">Nuestro impacto</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestros-socios/">Nuestros socios</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestro-personal/">Nuestro personal</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/nuestra-relacion-con-la-comunidad-medica/">Nuestra relación con la Comunidad Médica</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/junta-directiva/">Junta directiva</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/casa-ronald-mcdonald-y-mcdonalds/">Casa Ronald McDonald y McDonald’s</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/centro-de-medios-y-finanzas/">Centro de medios y finanzas</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/sobre-nosotros/preguntas-frecuentes/">Preguntas Frecuentes</a></li>
                    </ul>
                </div>
            </section>

            <section class="footer-col">
                <div class="footer-group">
                    <h2 class="footer-heading">Nuestros Programas</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/casa-ronald-mcdonald/">Casa Ronald McDonald</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/sala-familiar-ronald-mcdonald/">Sala familiar Ronald McDonald</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/pases-por-dia-casa-ronald-mcdonald/">Pases por Día Casa Ronald McDonald</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/carrito-de-la-hospitalidad/">Carrito de la Hospitalidad</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/nuestros-programas/kit-de-higiene/">Kit de higiene</a></li>
                    </ul>
                </div>

                <div class="footer-group">
                    <h2 class="footer-heading">Involúcrate</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/involucrate/voluntariado/">Voluntariado</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/involucrate/voluntariado-corporativo/">Voluntariado Corporativo</a></li>
                    </ul>
                </div>
            </section>

            <section class="footer-col">
                <div class="footer-group">
                    <h2 class="footer-heading">Formas de Donar</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/lista-de-necesidades/">Lista de Necesidades</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/patrocina-una-habitacion/">Patrocina una habitación</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/conviertete-en-un-socio-corporativo/">Conviértete en un socio corporativo</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/formas-de-donar/dona-aqui/">Dona aquí</a></li>
                    </ul>
                </div>

                <div class="footer-group">
                    <h2 class="footer-heading">Eventos</h2>
                    <ul class="footer-list">
                        <li><a href="https://casaronaldmcdonald.org.gt/el-amor-nos-une/">El Amor Nos Une</a></li>
                        <li><a href="https://casaronaldmcdonald.org.gt/mcdia-feliz/">McDía Feliz</a></li>
                    </ul>
                </div>
            </section>
        </div>

        <div class="legal-row">
            <p class="legal">© 2025 Ronald McDonald House Global. Las siguientes marcas registradas pertenecen a McDonald’s Corporation y sus afiliadas: McDonald’s, Ronald McDonald House, el logotipo de Ronald McDonald House, Ronald McDonald Family Room y Ronald McDonald Care Mobile.</p>
            <p class="legal">Ronald McDonald House Global está reconocida como entidad benéfica pública según la sección 509(a) del Código de Rentas Internas y cuenta con estatus 501(c)(3). Las donaciones a Ronald McDonald House Global son deducibles de impuestos. Los donantes deben consultar a su asesor fiscal sobre la deducibilidad. El EIN de Ronald McDonald House Global es 36-2934689.</p>
            <div class="badges">
                <img src="/assets/donaciones/bbb.png" alt="BBB Accredited Charity">
                <img src="/assets/donaciones/charity-navigator.png" alt="Charity Navigator Four-Star 2025">
            </div>
        </div>
    </footer>

    <script>
        (() => {
            const form = document.querySelector(".checkout-form");
            const payButton = document.getElementById("pay-button");
            const payButtonLabel = document.querySelector("[data-pay-button-label]");
            const paymentStatus = document.getElementById("payment-status");
            const methodInputs = Array.from(document.querySelectorAll("input[name='payment_method'][type='radio']"));
            const panels = Array.from(document.querySelectorAll("[data-payment-method-panel]"));
            const savedCardSelect = document.getElementById("saved-payment-instrument");
            const savedCardCvvField = document.getElementById("saved-card-cvv-field");
            const savedCardCvv = document.getElementById("saved-card-cvv");
            const newCardAreas = Array.from(document.querySelectorAll("[data-new-card-area]"));
            const cybersourceConfigured = @json($cybersourceConfigured);
            const usesUnifiedCheckout = @json($cybersourceCheckoutFlow === 'unified_checkout');

            const selectedMethod = () => {
                const checked = methodInputs.find((input) => input.checked);
                return checked?.value || "card";
            };

            const isUsingSavedCard = () => selectedMethod() === "card" && Boolean(savedCardSelect?.value);

            const syncPaymentSource = () => {
                const usingSavedCard = isUsingSavedCard();

                newCardAreas.forEach((area) => {
                    area.hidden = usingSavedCard;
                    area.querySelectorAll("input, select, textarea, button").forEach((control) => {
                        control.disabled = usingSavedCard;
                    });
                });

                if (savedCardCvvField && savedCardCvv) {
                    savedCardCvvField.hidden = !usingSavedCard;
                    savedCardCvv.disabled = !usingSavedCard;
                    savedCardCvv.required = usingSavedCard;
                    if (!usingSavedCard) {
                        savedCardCvv.value = "";
                    }
                }

                if (paymentStatus && usingSavedCard) {
                    paymentStatus.textContent = "Ingresa el CVV de la tarjeta guardada para completar el pago.";
                    paymentStatus.style.color = "var(--muted)";
                }
            };

            const syncPaymentMethod = () => {
                const method = selectedMethod();
                const usingSavedCard = isUsingSavedCard();

                panels.forEach((panel) => {
                    const isActive = panel.dataset.paymentMethodPanel === method;
                    panel.hidden = !isActive;
                    panel.querySelectorAll("input, select, textarea, button").forEach((control) => {
                        control.disabled = !isActive;
                    });
                });

                syncPaymentSource();

                if (payButton) {
                    payButton.hidden = usesUnifiedCheckout && method === "card" && !usingSavedCard;
                    const nextPayLabel = method === "bank_transfer"
                        ? payButton.dataset.bankLabel
                        : payButton.dataset.cardLabel;
                    if (payButtonLabel) {
                        payButtonLabel.textContent = nextPayLabel;
                    }
                    payButton.classList.toggle("has-heart", method === "bank_transfer" || (method === "card" && usingSavedCard));
                    payButton.disabled = !payButton.hidden && method === "card" && !cybersourceConfigured;
                }

                if (paymentStatus && method === "bank_transfer") {
                    paymentStatus.textContent = "Al finalizar, la donación quedará pendiente de confirmación bancaria.";
                    paymentStatus.style.color = "var(--muted)";
                }
            };

            window.checkoutUsesCardPayment = () => selectedMethod() === "card";
            window.checkoutUsesSavedCard = isUsingSavedCard;
            window.syncCheckoutPaymentMethod = syncPaymentMethod;

            methodInputs.forEach((input) => input.addEventListener("change", syncPaymentMethod));
            savedCardSelect?.addEventListener("change", syncPaymentMethod);
            form?.addEventListener("reset", () => window.setTimeout(syncPaymentMethod, 0));
            syncPaymentMethod();
        })();
    </script>

    @if ($cybersourceConfigured && $cybersourceCheckoutFlow === 'secure_acceptance')
        <script>
            const paymentForm = document.querySelector(".checkout-form");
            const payButton = document.getElementById("pay-button");
            const paymentStatus = document.getElementById("payment-status");
            const expirationMonth = document.getElementById("expiration-month");
            const expirationYear = document.getElementById("expiration-year");
            const cardNumberInput = document.getElementById("card-number-input");
            const cardTypeInput = document.getElementById("card-type");
            const cardExpiryDate = document.getElementById("card-expiry-date");
            const paymentFrame = document.getElementById("secure-acceptance-frame");
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const currentMonth = {{ $currentMonth }};
            const currentYear = {{ $currentYear }};
            let secureAcceptanceAnswered = false;
            let secureAcceptanceTimeout;

            const billingFields = [
                "email",
                "first_name",
                "first_last_name",
                "second_last_name",
                "address",
                "city",
                "billing_country",
                "billing_department",
                "postal_code",
                "phone",
            ];

            const setPaymentStatus = (message, isError = false) => {
                paymentStatus.textContent = message;
                paymentStatus.style.color = isError ? "var(--red)" : "var(--muted)";
            };

            const syncExpirationMonths = () => {
                const selectedYear = Number(expirationYear.value);

                Array.from(expirationMonth.options).forEach((option) => {
                    option.disabled = selectedYear === currentYear && Number(option.value) < currentMonth;
                });

                if (expirationMonth.selectedOptions[0]?.disabled) {
                    const firstValidMonth = Array.from(expirationMonth.options).find((option) => !option.disabled);

                    if (firstValidMonth) {
                        expirationMonth.value = firstValidMonth.value;
                    }
                }
            };

            const detectCardType = (cardNumber) => {
                const digits = cardNumber.replace(/\D/g, "");

                if (/^4/.test(digits)) {
                    return "001";
                }

                if (/^(5[1-5]|2[2-7])/.test(digits)) {
                    return "002";
                }

                return "";
            };

            const removeSecureAcceptanceFields = () => {
                paymentForm.querySelectorAll("[data-secure-acceptance-field='true']").forEach((field) => field.remove());
            };

            const appendSecureAcceptanceFields = (fields) => {
                removeSecureAcceptanceFields();

                Object.entries(fields).forEach(([name, value]) => {
                    const input = document.createElement("input");
                    input.type = "hidden";
                    input.name = name;
                    input.value = value ?? "";
                    input.dataset.secureAcceptanceField = "true";
                    paymentForm.appendChild(input);
                });
            };

            const billingPayload = () => {
                const payload = {};

                billingFields.forEach((name) => {
                    payload[name] = paymentForm.elements[name]?.value ?? "";
                });

                return payload;
            };

            cardNumberInput.addEventListener("input", () => {
                const digits = cardNumberInput.value.replace(/\D/g, "").slice(0, 19);
                cardNumberInput.value = digits.replace(/(.{4})/g, "$1 ").trim();
            });

            window.addEventListener("message", (event) => {
                if (event.origin !== window.location.origin || event.data?.type !== "secureAcceptanceResult") {
                    return;
                }

                secureAcceptanceAnswered = true;
                window.clearTimeout(secureAcceptanceTimeout);
                const isApproved = event.data.status === "approved";
                setPaymentStatus(event.data.message || (isApproved ? "Pago aprobado." : "No se pudo procesar el pago."), !isApproved);
                payButton.disabled = isApproved;
            });

            paymentFrame.addEventListener("load", () => {
                window.clearTimeout(secureAcceptanceTimeout);

                secureAcceptanceTimeout = window.setTimeout(() => {
                    if (secureAcceptanceAnswered) {
                        return;
                    }

                    payButton.disabled = false;
                    setPaymentStatus("Visa Secure Acceptance rechazó la solicitud antes de procesarla. Revisa que las credenciales sean de Secure Acceptance, no solo REST API.", true);
                }, 900);
            });

            paymentForm.addEventListener("submit", async (event) => {
                if (!window.checkoutUsesCardPayment?.()) {
                    return;
                }

                event.preventDefault();

                if (!paymentForm.reportValidity()) {
                    return;
                }

                const cardType = detectCardType(cardNumberInput.value);

                if (!cardType) {
                    setPaymentStatus("Ingresa una tarjeta Visa o Mastercard válida.", true);
                    return;
                }

                payButton.disabled = true;
                setPaymentStatus("Preparando pago seguro...");

                try {
                    const response = await fetch("{{ route('donations.secure-acceptance.prepare', [], false) }}", {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify(billingPayload()),
                    });

                    const payload = await response.json();

                    if (!response.ok) {
                        throw new Error(payload.message || "No se pudo preparar el pago seguro.");
                    }

                    cardTypeInput.value = cardType;
                    cardNumberInput.value = cardNumberInput.value.replace(/\D/g, "");
                    cardExpiryDate.value = `${expirationMonth.value}-${expirationYear.value}`;
                    appendSecureAcceptanceFields(payload.fields);

                    secureAcceptanceAnswered = false;
                    window.clearTimeout(secureAcceptanceTimeout);
                    paymentFrame.classList.add("is-visible");
                    paymentForm.action = payload.endpoint;
                    paymentForm.method = "post";
                    paymentForm.target = "secure-acceptance-frame";
                    setPaymentStatus("Procesando pago con Visa Secure Acceptance...");
                    paymentForm.submit();
                } catch (error) {
                    payButton.disabled = false;
                    setPaymentStatus(error.message || "No se pudo preparar el pago seguro.", true);
                }
            });

            expirationYear.addEventListener("change", syncExpirationMonths);
            syncExpirationMonths();
        </script>
    @endif

    @if ($cybersourceConfigured && $cybersourceCheckoutFlow === 'unified_checkout')
        <script>
            const paymentForm = document.querySelector(".checkout-form");
            const payButton = document.getElementById("pay-button");
            const paymentStatus = document.getElementById("payment-status");
            const transientToken = document.getElementById("transient-token");
            const savePaymentMethod = document.getElementById("save-payment-method");
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

            let unifiedCheckoutReady = false;
            let unifiedCheckoutLoadId = 0;

            const setPaymentStatus = (message, isError = false) => {
                paymentStatus.textContent = message;
                paymentStatus.style.color = isError ? "var(--red)" : "var(--muted)";
            };

            const loadScript = (src) => new Promise((resolve, reject) => {
                if (window.Accept) {
                    resolve();
                    return;
                }

                const script = document.createElement("script");
                script.src = src || "{{ $cybersourceUnifiedCheckoutUrl }}";
                script.onload = resolve;
                script.onerror = () => reject(new Error("No se pudo cargar Visa Unified Checkout."));
                document.head.appendChild(script);
            });

            const checkoutBillingPayload = () => {
                const formData = new FormData(paymentForm);

                return {
                    email: formData.get("email"),
                    first_name: formData.get("first_name"),
                    first_last_name: formData.get("first_last_name"),
                    second_last_name: formData.get("second_last_name"),
                    address: formData.get("address"),
                    city: formData.get("city"),
                    billing_country: formData.get("billing_country"),
                    billing_department: formData.get("billing_department"),
                    postal_code: formData.get("postal_code"),
                    phone: formData.get("phone"),
                    save_payment_method: formData.get("save_payment_method"),
                };
            };

            const paymentMethodConsentRequired = () => savePaymentMethod?.required === true;
            const hasPaymentMethodConsent = () => !paymentMethodConsentRequired() || savePaymentMethod.checked;

            const initializeUnifiedCheckout = async () => {
                if (!window.checkoutUsesCardPayment?.()) {
                    payButton.disabled = false;
                    return;
                }

                if (window.checkoutUsesSavedCard?.()) {
                    payButton.hidden = false;
                    payButton.disabled = !cybersourceConfigured;
                    transientToken.value = "";
                    document.getElementById("buttonPaymentListContainer").innerHTML = "";
                    setPaymentStatus("Ingresa el CVV de la tarjeta guardada para completar el pago.");
                    return;
                }

                const currentLoadId = ++unifiedCheckoutLoadId;
                payButton.disabled = true;
                unifiedCheckoutReady = false;
                transientToken.value = "";
                document.getElementById("buttonPaymentListContainer").innerHTML = "";

                if (!hasPaymentMethodConsent()) {
                    setPaymentStatus("Autoriza guardar la información tokenizada para activar la donación mensual.", true);
                    return;
                }

                try {
                    const response = await fetch("{{ route('donations.checkout.unified-capture-context', [], false) }}", {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify(checkoutBillingPayload()),
                    });

                    const payload = await response.json();

                    if (!response.ok) {
                        throw new Error(payload.message || "No se pudo iniciar Visa Unified Checkout.");
                    }

                    await loadScript(payload.clientLibrary);

                    if (!window.Accept) {
                        throw new Error("Visa Unified Checkout no está disponible.");
                    }

                    setPaymentStatus("Completa los datos de tarjeta en el formulario seguro.");
                    unifiedCheckoutReady = true;

                    const accept = await Accept(payload.captureContext);
                    const unifiedPayments = await accept.unifiedPayments();

                    if (currentLoadId !== unifiedCheckoutLoadId) {
                        return;
                    }

                    const token = await unifiedPayments.show({
                        containers: {
                            paymentSelection: "#buttonPaymentListContainer",
                        },
                    });

                    transientToken.value = typeof token === "string"
                        ? token
                        : (token?.transientToken || token?.transientTokenJwt || token?.token || "");

                    if (currentLoadId !== unifiedCheckoutLoadId) {
                        return;
                    }

                    if (!transientToken.value) {
                        throw new Error("Visa Unified Checkout no devolvió el token seguro.");
                    }

                    setPaymentStatus("Token seguro creado. Procesando donación...");
                    paymentForm.requestSubmit();
                } catch (error) {
                    payButton.disabled = false;
                    setPaymentStatus(error.message || "No se pudo completar Visa Unified Checkout.", true);
                }
            };

            paymentForm.addEventListener("submit", (event) => {
                if (!window.checkoutUsesCardPayment?.()) {
                    return;
                }

                if (window.checkoutUsesSavedCard?.()) {
                    return;
                }

                if (transientToken.value) {
                    return;
                }

                event.preventDefault();

                if (!hasPaymentMethodConsent()) {
                    savePaymentMethod?.reportValidity();
                    setPaymentStatus("Autoriza guardar la información tokenizada para activar la donación mensual.", true);
                    return;
                }

                if (!unifiedCheckoutReady) {
                    setPaymentStatus("Visa Unified Checkout aún se está preparando.", true);
                    return;
                }

                setPaymentStatus("Completa los datos de tarjeta en el formulario seguro de Visa.", true);
            });

            savePaymentMethod?.addEventListener("change", () => {
                initializeUnifiedCheckout();
            });

            document.getElementById("saved-payment-instrument")?.addEventListener("change", () => {
                initializeUnifiedCheckout();
            });

            document.querySelectorAll("input[name='payment_method']").forEach((input) => {
                input.addEventListener("change", initializeUnifiedCheckout);
            });

            initializeUnifiedCheckout();
        </script>
    @endif

    @if ($cybersourceConfigured && $cybersourceCheckoutFlow === 'flex')
        <script>
            const paymentForm = document.querySelector(".checkout-form");
            const payButton = document.getElementById("pay-button");
            const paymentStatus = document.getElementById("payment-status");
            const transientToken = document.getElementById("transient-token");
            const expirationMonth = document.getElementById("expiration-month");
            const expirationYear = document.getElementById("expiration-year");
            const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
            const currentMonth = {{ $currentMonth }};
            const currentYear = {{ $currentYear }};

            let microform;

            const setPaymentStatus = (message, isError = false) => {
                paymentStatus.textContent = message;
                paymentStatus.style.color = isError ? "var(--red)" : "var(--muted)";
            };

            const loadScript = (src) => new Promise((resolve, reject) => {
                if (window.Flex) {
                    resolve();
                    return;
                }

                const script = document.createElement("script");
                script.src = src || "{{ $cybersourceFlexUrl }}";
                script.onload = resolve;
                script.onerror = () => reject(new Error("No se pudo cargar la librería segura de tarjeta."));
                document.head.appendChild(script);
            });

            const syncExpirationMonths = () => {
                const selectedYear = Number(expirationYear.value);

                Array.from(expirationMonth.options).forEach((option) => {
                    option.disabled = selectedYear === currentYear && Number(option.value) < currentMonth;
                });

                if (expirationMonth.selectedOptions[0]?.disabled) {
                    const firstValidMonth = Array.from(expirationMonth.options).find((option) => !option.disabled);

                    if (firstValidMonth) {
                        expirationMonth.value = firstValidMonth.value;
                    }
                }
            };

            const initializeMicroform = async () => {
                payButton.disabled = true;

                try {
                    const response = await fetch("{{ route('donations.checkout.capture-context', [], false) }}", {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },
                        body: JSON.stringify({}),
                    });

                    const payload = await response.json();

                    if (!response.ok) {
                        throw new Error(payload.message || "No se pudo iniciar CyberSource.");
                    }

                    await loadScript(payload.clientLibrary);

                    const flex = new Flex(payload.captureContext);
                    microform = flex.microform("card", {
                        styles: {
                            input: {
                                "font-family": "Arial, sans-serif",
                                "font-size": "15px",
                                color: "#2a2a2a",
                            },
                            ":focus": {
                                color: "#050505",
                            },
                        },
                    });

                    microform.createField("number", {
                        placeholder: "0000 0000 0000 0000",
                    }).load("#card-number");

                    microform.createField("securityCode", {
                        placeholder: "CVV",
                    }).load("#security-code");

                    payButton.disabled = false;
                    setPaymentStatus("Campos seguros listos.");
                } catch (error) {
                    setPaymentStatus(error.message || "No se pudo cargar el pago seguro.", true);
                }
            };

            paymentForm.addEventListener("submit", (event) => {
                if (!window.checkoutUsesCardPayment?.()) {
                    return;
                }

                if (window.checkoutUsesSavedCard?.()) {
                    return;
                }

                if (transientToken.value) {
                    return;
                }

                event.preventDefault();

                if (!microform) {
                    setPaymentStatus("Los campos seguros aún no están listos.", true);
                    return;
                }

                payButton.disabled = true;
                setPaymentStatus("Validando tarjeta de forma segura...");

                microform.createToken({
                    expirationMonth: expirationMonth.value,
                    expirationYear: expirationYear.value,
                }, (error, token) => {
                    if (error) {
                        payButton.disabled = false;
                        setPaymentStatus("Revisa los datos de la tarjeta.", true);
                        return;
                    }

                    transientToken.value = typeof token === "string" ? token : (token?.transientToken || token?.transientTokenJwt || "");

                    if (!transientToken.value) {
                        payButton.disabled = false;
                        setPaymentStatus("CyberSource no devolvió el token de tarjeta.", true);
                        return;
                    }

                    setPaymentStatus("Token seguro creado. Procesando pago...");
                    paymentForm.submit();
                });
            });

            expirationYear.addEventListener("change", syncExpirationMonths);
            syncExpirationMonths();
            initializeMicroform();
        </script>
    @endif
</body>
</html>
