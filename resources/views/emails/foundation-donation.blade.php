<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>{{ $isRecurringCharge ? 'Cobro recurrente registrado' : 'Nueva donación registrada' }}</title>
    @include('emails.partials.styles')
</head>
<body>
    <div class="email-shell">
        <div class="receipt">
            <div class="email-header">
                <img class="email-logo" src="{{ asset('/assets/donaciones/logo-guatemala.png') }}" alt="Casa Ronald McDonald Guatemala">
                <h1>{{ $isRecurringCharge ? 'Cobro recurrente registrado' : 'Nueva donación registrada' }}</h1>
                <p class="intro">Este correo no incluye números de tarjeta, CVV ni datos sensibles de pago.</p>
            </div>

            <div class="email-body">
                <hr class="divider">

                <h2 class="section-title">Detalles del pago</h2>
                <table class="detail-table" role="presentation">
                    <tr><th>Monto</th><td class="colon">:</td><td><span class="amount">{{ $summary['amount'] }} {{ $summary['currency'] }}</span></td></tr>
                    <tr><th>Estado</th><td class="colon">:</td><td><span class="status-pill">{{ $summary['status'] }}</span></td></tr>
                    <tr><th>Método</th><td class="colon">:</td><td>{{ $summary['payment_method'] }}</td></tr>
                    <tr><th>Referencia</th><td class="colon">:</td><td>{{ $summary['reference'] }}</td></tr>
                    <tr><th>Transacción</th><td class="colon">:</td><td>{{ $summary['transaction_id'] }}</td></tr>
                    <tr><th>Fecha</th><td class="colon">:</td><td>{{ $summary['date'] }}</td></tr>
                </table>

                <hr class="divider">

                <h2 class="section-title">Detalles de la donación</h2>
                <table class="detail-table" role="presentation">
                    <tr><th>Tipo</th><td class="colon">:</td><td>{{ $summary['type'] }}</td></tr>
                    <tr><th>Duración</th><td class="colon">:</td><td>{{ $summary['duration'] }}</td></tr>
                    <tr><th>Donante</th><td class="colon">:</td><td>{{ $summary['donor_name'] }}</td></tr>
                    <tr><th>Correo</th><td class="colon">:</td><td>{{ $summary['email'] }}</td></tr>
                    <tr><th>Teléfono</th><td class="colon">:</td><td>{{ $summary['phone'] }}</td></tr>
                    <tr><th>NIT / CF</th><td class="colon">:</td><td>{{ $summary['nit'] }}</td></tr>
                    <tr><th>Dirección</th><td class="colon">:</td><td>{{ $summary['address'] }}</td></tr>
                </table>

                <p class="footer-note">Casa Ronald McDonald Guatemala - Notificación interna de donaciones.</p>
            </div>
            <div class="receipt-bottom"></div>
        </div>
    </div>
</body>
</html>
