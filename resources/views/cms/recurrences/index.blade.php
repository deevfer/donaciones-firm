@extends('cms.layout')

@section('title', 'Recurrencias')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Donaciones mensuales</p>
            <h1>Recurrencias</h1>
            <p class="page-copy">Controla las recurrencias disponibles en formulario de donaciones mensuales.</p>
        </div>
        <a class="button" href="{{ route('cms.recurrences.create') }}">Crear recurrencia</a>
    </div>

    <section class="card card-pad">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Frecuencia</th>
                        <th>Finalización</th>
                        <th>Llave</th>
                        <th>Orden</th>
                        <th>Protección</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recurrences as $recurrence)
                        <tr>
                            <td>
                                <strong>{{ $recurrence->name }}</strong>
                                @if($recurrence->key === 'until_cancelled')
                                    <br><span class="muted">Opción predeterminada del formulario mensual</span>
                                @endif
                            </td>
                            <td>{{ $recurrence->frequencyText() }}</td>
                            <td>{{ $recurrence->endingText() }}</td>
                            <td>{{ $recurrence->key }}</td>
                            <td>{{ $recurrence->sort_order }}</td>
                            <td>
                                <span class="status {{ $recurrence->is_protected ? 'pending' : 'approved' }}">
                                    {{ $recurrence->is_protected ? 'No eliminable' : 'Editable' }}
                                </span>
                            </td>
                            <td>
                                <div class="form-actions" style="margin-top: 0;">
                                    <a class="ghost-button" href="{{ route('cms.recurrences.edit', $recurrence) }}">Editar</a>
                                    @unless($recurrence->is_protected)
                                        <form method="post" action="{{ route('cms.recurrences.destroy', $recurrence) }}" onsubmit="return confirm('¿Eliminar esta recurrencia?');">
                                            @csrf
                                            @method('delete')
                                            <button class="ghost-button danger" type="submit">Eliminar</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No hay recurrencias registradas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $recurrences->links('vendor.pagination.cms') }}
        </div>
    </section>
@endsection
