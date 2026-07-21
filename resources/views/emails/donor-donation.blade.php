<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $isRecurringCharge ? 'Resumen de tu cobro recurrente' : 'Gracias por tu donación' }}</title>
    @include('emails.partials.styles')
</head>
<body>
    <div class="email-shell">
        <div class="receipt">
            <div class="email-header">
                <img class="email-logo" src="{{ asset('/assets/donaciones/logo-guatemala.png') }}" alt="Casa Ronald McDonald Guatemala">
                <h1>{{ $isRecurringCharge ? 'Cobro recurrente procesado' : 'Gracias por tu donación' }}</h1>
                <p class="intro">Tu apoyo ayuda a mantener a las familias cerca del hospital cuando más lo necesitan.</p>
            </div>

            <div class="email-body">
                <hr class="divider">

                <h2 class="section-title">Detalles del pago</h2>
                <table class="detail-table" role="presentation">
                    <tr><th>Monto</th><td class="colon">:</td><td><span class="amount">{{ $summary['amount'] }} {{ $summary['currency'] }}</span></td></tr>
                    <tr><th>Estado</th><td class="colon">:</td><td><span class="status-pill">{{ $summary['status'] }}</span></td></tr>
                    <tr><th>Método</th><td class="colon">:</td><td>{{ $summary['payment_method'] }}</td></tr>
                    @if($cardSummary)
                        <tr><th>Tarjeta</th><td class="colon">:</td><td>{{ $cardSummary }}</td></tr>
                    @endif
                    <tr><th>Referencia</th><td class="colon">:</td><td>{{ $summary['reference'] }}</td></tr>
                    <tr><th>Fecha</th><td class="colon">:</td><td>{{ $summary['date'] }}</td></tr>
                </table>

                <hr class="divider">

                <h2 class="section-title">Detalles de la donación</h2>
                <table class="detail-table" role="presentation">
                    <tr><th>Tipo</th><td class="colon">:</td><td>{{ $summary['type'] }}</td></tr>
                    <tr><th>Duración</th><td class="colon">:</td><td>{{ $summary['duration'] }}</td></tr>
                    <tr><th>Donante</th><td class="colon">:</td><td>{{ $summary['donor_name'] }}</td></tr>
                    <tr><th>NIT / CF</th><td class="colon">:</td><td>{{ $summary['nit'] }}</td></tr>
                </table>

                @if($cancelRecurringUrl)
                    <a class="button button-danger" href="{{ $cancelRecurringUrl }}">Cancelar cobros automáticos</a>
                @endif

                <p class="footer-note">Casa Ronald McDonald Guatemala no almacena números completos de tarjeta ni códigos de seguridad.</p>
            </div>
            <div class="receipt-bottom"></div>
        </div>
    </div>
</body>
</html>
