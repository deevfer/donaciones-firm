@extends('cms.layout')

@section('title', 'Montos predefinidos')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Formulario público</p>
            <h1>Montos predefinidos</h1>
            <p class="page-copy">Controla los cuatro montos sugeridos del formulario de donación, junto a su texto de impacto e ícono. El monto libre del donante permanece fijo.</p>
        </div>
    </div>

    <section class="card card-pad">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Texto visible</th>
                        <th>Monto</th>
                        <th>Impacto</th>
                        <th>Llave</th>
                        <th>Orden</th>
                        <th>Protección</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($amountOptions as $amountOption)
                        <tr>
                            <td><strong>{{ $amountOption->label }}</strong></td>
                            <td>Q{{ number_format((float) $amountOption->amount, 2) }}</td>
                            <td>
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    @if($amountOption->icon_path)
                                        <img src="{{ $amountOption->icon_path }}" alt="" style="width: 36px; height: 36px; object-fit: contain;">
                                    @endif
                                    <span>{{ $amountOption->impact_text }}</span>
                                </div>
                            </td>
                            <td>{{ $amountOption->key }}</td>
                            <td>{{ $amountOption->sort_order }}</td>
                            <td>
                                <span class="status {{ $amountOption->is_protected ? 'pending' : 'approved' }}">
                                    {{ $amountOption->is_protected ? 'No eliminable' : 'Editable' }}
                                </span>
                            </td>
                            <td><a class="ghost-button" href="{{ route('cms.amount-options.edit', $amountOption) }}">Editar</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7">No hay montos predefinidos configurados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $amountOptions->links('vendor.pagination.cms') }}
        </div>
    </section>
@endsection
