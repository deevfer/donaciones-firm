@extends('cms.layout')

@section('title', 'Historial de donaciones')

@section('content')
    @php($displayTimezone = config('app.display_timezone', 'America/Guatemala'))

    <div class="page-head">
        <div>
            <p class="eyebrow">Historial</p>
            <h1>Donaciones</h1>
            <p class="page-copy">Consulta donantes, montos, estados y referencias de pago.</p>
        </div>
    </div>

    <section class="card card-pad">
        <form class="filters" method="get" action="{{ route('cms.donations') }}">
            <div class="field">
                <label for="buscar">Buscar</label>
                <input id="buscar" name="buscar" type="search" value="{{ $search }}" placeholder="Nombre, correo, teléfono o NIT">
            </div>

            <div class="field">
                <label for="estado">Estado</label>
                <select id="estado" name="estado">
                    <option value="">Todos</option>
                    @foreach($statusOptions as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <button class="button" type="submit">Filtrar</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Donante</th>
                        <th>Contacto</th>
                        <th>Tipo</th>
                        <th>Monto</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($donations as $donation)
                        <tr>
                            <td>
                                <strong>{{ trim($donation->first_name . ' ' . $donation->first_last_name . ' ' . $donation->second_last_name) ?: 'Sin nombre' }}</strong><br>
                                <span class="muted">NIT: {{ $donation->nit ?: 'Sin NIT' }}</span>
                            </td>
                            <td>
                                {{ $donation->email ?: 'Sin correo' }}<br>
                                <span class="muted">{{ $donation->phone ?: 'Sin teléfono' }}</span>
                            </td>
                            <td>{{ $donation->donation_type === 'monthly' ? 'Mensual' : 'Única' }}</td>
                            <td>Q{{ number_format((float) $donation->amount, 2) }}</td>
                            <td>
                                <form class="status-form" method="post" action="{{ route('cms.donations.status', $donation) }}">
                                    @csrf
                                    @method('put')
                                    <select class="status-select" name="status" aria-label="Estado de donación">
                                        @foreach($statusOptions as $value => $label)
                                            <option value="{{ $value }}" @selected($donation->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    <button class="status-save" type="submit">Guardar</button>
                                </form>
                            </td>
                            <td>{{ $donation->created_at?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }}</td>
                            <td><a class="ghost-button" href="{{ route('cms.donations.show', $donation) }}">Detalle</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No hay donaciones con esos filtros.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($donations->total() > 0)
            <p class="pagination-summary">
                Mostrando {{ $donations->firstItem() }}-{{ $donations->lastItem() }} de {{ $donations->total() }} donaciones. 10 registros por página.
            </p>
            <div class="pagination">
                {{ $donations->links('vendor.pagination.cms') }}
            </div>
        @endif
    </section>
@endsection
