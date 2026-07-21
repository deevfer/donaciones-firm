<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gracias por tu donación | Casa Ronald McDonald Guatemala</title>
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
            --lavender: #cac4ff;
            --font-text: "Audrey Text", Arial, sans-serif;
            --font-display: "Audrey Display", "Audrey Text", Arial, sans-serif;
            --container: 1510px;
            --gutter: clamp(20px, 3vw, 58px);
            --container-gutter: clamp(18px, 3.2vw, 64px);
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

        .thank-header {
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

        .back-home {
            min-width: 214px;
            font-size: 18px;
        }

        .thank-shell {
            width: min(calc(100% - (var(--gutter) * 2)), var(--container));
            margin: 0 auto;
            padding: 30px 0 92px;
        }

        .thank-hero {
            display: grid;
            grid-template-columns: minmax(0, .95fr) minmax(330px, .55fr);
            gap: clamp(34px, 4.2vw, 78px);
            align-items: start;
        }

        h1 {
            margin: 0 0 22px;
            font-family: var(--font-display);
            font-size: clamp(38px, 3.8vw, 60px);
            line-height: .95em;
            font-weight: 700;
        }

        .intro {
            max-width: 800px;
            margin: 0 0 30px;
            color: var(--muted);
            font-size: 18px;
            line-height: 1.35em;
        }

        .notice {
            margin: 0 0 22px;
            color: var(--red);
            font-size: 14px;
            font-weight: 700;
            line-height: 1.35em;
        }

        .summary-panel,
        .next-panel {
            border: 1px solid var(--line);
            border-radius: 6px;
            background: rgba(255, 255, 255, .34);
        }

        .summary-panel {
            padding: 28px;
            display: grid;
            gap: 22px;
        }

        .summary-title,
        .next-title {
            margin: 0;
            font-family: var(--font-display);
            font-size: 22px;
            line-height: 1.1em;
            font-weight: 700;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 13px;
        }

        .summary-row {
            min-height: 52px;
            border: 1px solid #6e6e6e;
            border-radius: 5px;
            background: #fffef2;
            padding: 7px 10px;
            display: grid;
            align-content: center;
            gap: 2px;
        }

        .summary-row.is-wide {
            grid-column: 1 / -1;
        }

        .summary-label {
            color: #171717;
            font-size: 11px;
            font-weight: 700;
            line-height: 1.1em;
        }

        .summary-value {
            color: #2a2a2a;
            font-size: 15px;
            line-height: 1.15em;
            overflow-wrap: anywhere;
        }

        .summary-value.is-strong {
            color: var(--red);
            font-weight: 700;
        }

        .next-panel {
            padding: 24px;
            display: grid;
            gap: 18px;
        }

        .bank-list {
            display: grid;
            gap: 10px;
            margin: 0;
            padding: 0;
            list-style: none;
            font-size: 14px;
            line-height: 1.35em;
        }

        .bank-list strong {
            font-weight: 700;
        }

        .action-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 6px;
        }

        .secondary-link {
            min-height: 48px;
            border: 1px solid var(--line);
            border-radius: 5px;
            padding: 0 18px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fffef2;
            color: var(--black);
            font-size: 15px;
            font-weight: 700;
        }

        .secondary-link.is-danger {
            border-color: rgba(237, 28, 41, .42);
            color: var(--red);
        }

        .secondary-link.is-danger:hover {
            background: rgba(237, 28, 41, .08);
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
            .thank-hero,
            .footer-top,
            .footer-links,
            .legal-row {
                grid-template-columns: 1fr;
            }

            .footer-donate,
            .quick-links {
                justify-self: start;
            }

            .legal-row {
                align-items: start;
            }

            .badges {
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

            .thank-header {
                padding-top: 22px;
            }

            .brand {
                width: 116px;
            }

            .back-home {
                min-width: 176px;
                height: 48px;
                padding: 0 16px;
                font-size: 15px;
            }

            .thank-shell {
                padding: 26px 0 70px;
            }

            h1 {
                font-size: 34px;
                margin-bottom: 18px;
            }

            .intro {
                font-size: 15px;
            }

            .summary-panel,
            .next-panel {
                padding: 18px 14px;
            }

            .summary-title,
            .next-title {
                font-size: 18px;
            }

            .summary-grid {
                grid-template-columns: 1fr;
            }

            .summary-row {
                min-height: 50px;
            }

            .site-footer {
                padding: 94px 24px 44px;
            }

            .footer-top {
                gap: 34px;
                margin-bottom: 72px;
            }

            .footer-links {
                gap: 48px;
            }

            .legal-row {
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
        $isBankTransfer = $transaction?->provider === 'bank_transfer';
        $paymentMethodLabel = $isBankTransfer ? 'Transferencia bancaria' : 'Tarjeta Visa o Mastercard';
        $reference = $transaction?->reference_code ?: $transaction?->transaction_id ?: 'Pendiente';
        $displayTimezone = config('app.display_timezone', 'America/Guatemala');
        $statusLabel = match ($donation->status) {
            'paid' => 'Pagado',
            'pending_bank_transfer' => 'Pendiente de transferencia',
            'payment_failed' => 'Pago rechazado',
            default => 'Pendiente',
        };
        $addressLine = trim(implode(', ', array_filter([
            $donation->address,
            $donation->city,
            $countryName,
            $donation->postal_code,
        ])));
    @endphp

    <header class="thank-header">
        <a href="{{ route('donations.index') }}" class="brand" aria-label="Casa Ronald McDonald Guatemala">
            <img src="/assets/donaciones/logo-guatemala.png" alt="Casa Ronald McDonald Guatemala">
        </a>
        <a class="donate-shape back-home" href="https://casaronaldmcdonald.org.gt/">Regresar al inicio</a>
    </header>

    <main class="thank-shell">
        @if (session('payment_notice'))
            <p class="notice">{{ session('payment_notice') }}</p>
        @endif

        <div class="thank-hero">
            <section aria-labelledby="thank-title">
                <h1 id="thank-title">Gracias por tu donación</h1>
                <p class="intro">
                    Tu apoyo ayuda a mantener a las familias cerca del hospital cuando más lo necesitan.
                    Aquí tienes el resumen de la donación registrada.
                </p>

                <div class="summary-panel">
                    <h2 class="summary-title">Resumen de la donación</h2>

                    <div class="summary-grid">
                        <div class="summary-row">
                            <span class="summary-label">Monto donado</span>
                            <span class="summary-value is-strong">Q{{ $amount }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Estado</span>
                            <span class="summary-value">{{ $statusLabel }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Tipo</span>
                            <span class="summary-value">{{ $typeLabel }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Duración</span>
                            <span class="summary-value">{{ $recurrenceLabel }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Método de pago</span>
                            <span class="summary-value">{{ $paymentMethodLabel }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Referencia</span>
                            <span class="summary-value">{{ $reference }}</span>
                        </div>

                        <div class="summary-row is-wide">
                            <span class="summary-label">Donante</span>
                            <span class="summary-value">{{ $fullName }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Correo</span>
                            <span class="summary-value">{{ $donation->email }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Teléfono</span>
                            <span class="summary-value">{{ $donation->phone }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">NIT / CF</span>
                            <span class="summary-value">{{ $donation->nit }}</span>
                        </div>

                        <div class="summary-row">
                            <span class="summary-label">Fecha</span>
                            <span class="summary-value">{{ ($transaction?->processed_at ?: now())->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }} GT</span>
                        </div>

                        <div class="summary-row is-wide">
                            <span class="summary-label">Dirección</span>
                            <span class="summary-value">{{ $addressLine }}</span>
                        </div>
                    </div>
                </div>
            </section>

            <aside class="next-panel" aria-label="Siguientes pasos">
                <h2 class="next-title">{{ $isBankTransfer ? 'Datos para transferencia' : 'Donación recibida' }}</h2>

                @if ($isBankTransfer)
                    <ul class="bank-list">
                        <li><strong>Banco:</strong> {{ $bankTransferInstructions['bank_name'] }}</li>
                        <li><strong>Tipo de cuenta:</strong> {{ $bankTransferInstructions['account_type'] }}</li>
                        <li><strong>No. de cuenta:</strong> {{ $bankTransferInstructions['account_number'] }}</li>
                        <li><strong>A nombre de:</strong> {{ $bankTransferInstructions['account_name'] }}</li>
                        <li><strong>Moneda:</strong> {{ $bankTransferInstructions['currency'] }}</li>
                        <li><strong>Referencia:</strong> {{ $bankTransferInstructions['reference'] }}</li>
                    </ul>
                @else
                    <p class="intro">
                        Hemos registrado el pago de tu donación. Casa Ronald McDonald Guatemala no almacena números de tarjeta ni códigos de seguridad.
                    </p>
                @endif

                <div class="action-row">
                    <a class="secondary-link" href="{{ route('donations.index', ['nueva' => 1]) }}">Hacer otra donación</a>
                    <a class="secondary-link" href="https://casaronaldmcdonald.org.gt/">Visitar Casa Ronald</a>
                    @if($cancelRecurringUrl)
                        <a class="secondary-link is-danger" href="{{ $cancelRecurringUrl }}">Cancelar cobros automáticos</a>
                    @endif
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
</body>
</html>
