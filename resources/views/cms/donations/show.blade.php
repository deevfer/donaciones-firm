@extends('cms.layout')

@section('title', 'Detalle de donación')

@section('content')
    @php
        $displayTimezone = config('app.display_timezone', 'America/Guatemala');
        $fullName = trim($donation->first_name . ' ' . $donation->first_last_name . ' ' . $donation->second_last_name);
        $duration = \App\Models\RecurrenceOption::labelFor($donation->donation_duration);
        $recurringStatusLabels = [
            'active' => 'Activa',
            'retrying' => 'Reintento pendiente',
            'processing' => 'Procesando',
            'completed' => 'Completada',
            'tokenization_failed' => 'Tokenización fallida',
            'cancelled' => 'Cancelada',
        ];
        $canCancelRecurring = $donation->donation_type === 'monthly'
            && in_array($donation->recurring_status, ['active', 'retrying', 'processing'], true);
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">Detalle</p>
            <h1>{{ $fullName ?: 'Donación' }}</h1>
            <p class="page-copy">Información del donante, facturación y transacciones registradas.</p>
        </div>
        <a class="ghost-button" href="{{ route('cms.donations') }}">Regresar</a>
    </div>

    <div class="section-stack">
        <section class="card card-pad">
            <h2 class="panel-title">Resumen</h2>
            <div class="form-grid">
                <div><span class="muted">Monto</span><br><strong>Q{{ number_format((float) $donation->amount, 2) }}</strong></div>
                <div>
                    <span class="muted">Estado</span><br>
                    <form class="status-form" method="post" action="{{ route('cms.donations.status', $donation) }}" style="margin-top: 6px;">
                        @csrf
                        @method('put')
                        <select class="status-select" name="status" aria-label="Estado de donación">
                            @foreach($statusOptions as $value => $label)
                                <option value="{{ $value }}" @selected($donation->status === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <button class="status-save" type="submit">Guardar</button>
                    </form>
                </div>
                <div><span class="muted">Tipo</span><br><strong>{{ $donation->donation_type === 'monthly' ? 'Mensual' : 'Única' }}</strong></div>
                <div>
                    <span class="muted">Duración</span><br>
                    <strong>{{ $duration }}</strong>
                    @if($donation->donation_type === 'monthly')
                        <div class="muted" style="margin-top: 8px; line-height: 1.45em;">
                            Estado recurrente:
                            <strong>{{ $recurringStatusLabels[$donation->recurring_status] ?? ($donation->recurring_status ?: 'Sin agenda') }}</strong><br>
                            @if($recurringSchedule !== [])
                                Próximo cobro: <strong>{{ $recurringSchedule['next_charge']->format('d/m/Y H:i') }} GT</strong><br>
                                Último cobro:
                                <strong>
                                    {{ $recurringSchedule['is_until_cancelled'] ? 'Hasta cancelar' : $recurringSchedule['last_charge']->format('d/m/Y H:i') . ' GT' }}
                                </strong>
                            @endif
                            @if($donation->recurring_last_error)
                                <br>Error: <strong>{{ $donation->recurring_last_error }}</strong>
                            @endif
                            @if($canCancelRecurring)
                                <form method="post" action="{{ route('cms.donations.recurring.cancel', $donation) }}" style="margin-top: 10px;">
                                    @csrf
                                    @method('put')
                                    <button class="ghost-button danger" type="submit">Cancelar recurrencia</button>
                                </form>
                            @endif
                        </div>
                    @endif
                </div>
                <div><span class="muted">Fecha de creación</span><br><strong>{{ $donation->created_at?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }}</strong></div>
                <div><span class="muted">Última actualización</span><br><strong>{{ $donation->updated_at?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }}</strong></div>
            </div>
        </section>

        <section class="card card-pad">
            <h2 class="panel-title">Donante</h2>
            <div class="form-grid">
                <div><span class="muted">Nombre</span><br><strong>{{ $fullName ?: 'Sin nombre' }}</strong></div>
                <div><span class="muted">NIT / CF</span><br><strong>{{ $donation->nit ?: 'Sin NIT' }}</strong></div>
                <div><span class="muted">Correo</span><br><strong>{{ $donation->email ?: 'Sin correo' }}</strong></div>
                <div><span class="muted">Teléfono</span><br><strong>{{ $donation->phone ?: 'Sin teléfono' }}</strong></div>
                <div class="full"><span class="muted">Dirección</span><br><strong>{{ trim(implode(', ', array_filter([$donation->address, $donation->city, $donation->billing_department, $donation->billing_country, $donation->postal_code]))) ?: 'Sin dirección' }}</strong></div>
            </div>
        </section>

        <section class="card card-pad">
            <h2 class="panel-title">Transacciones</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Proveedor</th>
                            <th>Entorno</th>
                            <th>Estado</th>
                            <th>Referencia</th>
                            <th>Transacción</th>
                            <th>Monto</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($donation->transactions as $transaction)
                            <tr>
                                <td>{{ str_replace('_', ' ', $transaction->provider) }}</td>
                                <td>{{ $transaction->environment }}</td>
                                <td><span class="status {{ $transaction->status }}">{{ $transaction->status }}</span></td>
                                <td>{{ $transaction->reference_code ?: 'Sin referencia' }}</td>
                                <td>{{ $transaction->transaction_id ?: 'Sin ID' }}</td>
                                <td>Q{{ number_format((float) $transaction->amount, 2) }} {{ $transaction->currency }}</td>
                                <td>{{ ($transaction->processed_at ?: $transaction->created_at)?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }} GT</td>
                            </tr>
                        @empty
                            <tr><td colspan="7">No hay transacciones registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
