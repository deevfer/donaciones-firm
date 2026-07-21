@extends('cms.layout')

@section('title', 'Donaciones personalizadas')

@section('content')
    @php($displayTimezone = config('app.display_timezone', 'America/Guatemala'))

    <div class="page-head">
        <div>
            <p class="eyebrow">Links únicos</p>
            <h1>Donaciones personalizadas</h1>
            <p class="page-copy">Crea y comparte enlaces de pago con monto, donante y recurrencia personalizada.</p>
        </div>
        <a class="button" href="{{ route('cms.custom-donations.create') }}">Crear personalizada</a>
    </div>

    <section class="card card-pad">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Donante</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Link único</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $donation)
                        @php($customUrl = route('donations.custom.link', $donation->custom_token))
                        <tr>
                            <td>
                                <strong>{{ trim($donation->first_name . ' ' . $donation->first_last_name . ' ' . $donation->second_last_name) ?: 'Sin nombre' }}</strong><br>
                                <span class="muted">{{ $donation->email ?: 'Sin correo' }}</span>
                            </td>
                            <td>
                                {{ $donation->donation_type === 'monthly' ? 'Recurrente' : 'Única' }}<br>
                                <span class="muted">{{ \App\Models\RecurrenceOption::labelFor($donation->donation_duration) }}</span>
                            </td>
                            <td>Q{{ number_format((float) $donation->amount, 2) }}</td>
                            <td>{{ $statusOptions[$donation->status] ?? $donation->status }}</td>
                            <td>
                                <div class="link-stack">
                                    <input class="link-input" type="text" value="{{ $customUrl }}" readonly aria-label="Link único de donación personalizada">
                                    <a class="ghost-button" href="{{ $customUrl }}" target="_blank" rel="noopener">Abrir</a>
                                </div>
                            </td>
                            <td>{{ $donation->created_at?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }}</td>
                            <td>
                                <div class="row-actions">
                                    <a class="ghost-button" href="{{ route('cms.custom-donations.edit', $donation) }}">Editar</a>
                                    <a class="ghost-button" href="{{ route('cms.donations.show', $donation) }}">Detalle</a>
                                    <form method="post" action="{{ route('cms.custom-donations.destroy', $donation) }}" onsubmit="return confirm('¿Eliminar este formulario personalizado? El link dejará de estar disponible.');">
                                        @csrf
                                        @method('delete')
                                        <button class="ghost-button danger" type="submit">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Aún no hay donaciones personalizadas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($donations->total() > 0)
            <p class="pagination-summary">
                Mostrando {{ $donations->firstItem() }}-{{ $donations->lastItem() }} de {{ $donations->total() }} donaciones personalizadas. 10 registros por página.
            </p>
            <div class="pagination">
                {{ $donations->links('vendor.pagination.cms') }}
            </div>
        @endif
    </section>

    <style>
        .link-stack {
            display: grid;
            gap: 8px;
            min-width: 280px;
        }

        .link-input {
            border: 1px solid var(--line);
            border-radius: 8px;
            color: var(--muted);
            font: inherit;
            min-height: 38px;
            padding: 8px 10px;
            width: 100%;
        }

        .row-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: flex-end;
        }
    </style>
@endsection
