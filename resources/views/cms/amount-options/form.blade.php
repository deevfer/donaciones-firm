@extends('cms.layout')

@section('title', 'Editar monto predefinido')

@section('content')
    <div class="page-head">
        <div>
            <p class="eyebrow">Montos</p>
            <h1>Editar monto</h1>
            <p class="page-copy">Puedes cambiar el monto, el orden, el texto de impacto y el ícono. El texto visible se genera automáticamente al ingresar el valor del monto.</p>
        </div>
        <a class="ghost-button" href="{{ route('cms.amount-options') }}">Regresar</a>
    </div>

    <section class="card card-pad">
        @php
            $currentAmount = old('amount', $amountOption->amount);
            $currentLabel = \App\Models\DonationAmountOption::labelFromAmount($currentAmount);
        @endphp

        <form method="post" action="{{ route('cms.amount-options.update', $amountOption) }}" enctype="multipart/form-data">
            @csrf
            @method('put')

            <div class="form-grid">
                <div class="field">
                    <label for="key">Llave</label>
                    <input id="key" value="{{ $amountOption->key }}" disabled>
                </div>

                <div class="field">
                    <label for="amount">Monto</label>
                    <input id="amount" name="amount" type="number" min="1" max="999999.99" step="0.01" value="{{ old('amount', $amountOption->amount) }}" required>
                </div>

                <div class="field">
                    <label for="label">Texto visible</label>
                    <input id="label" value="{{ $currentLabel }}" disabled>
                </div>

                <div class="field">
                    <label for="sort_order">Orden</label>
                    <input id="sort_order" name="sort_order" type="number" min="0" max="999" value="{{ old('sort_order', $amountOption->sort_order) }}" required>
                </div>

                <div class="field" style="grid-column: 1 / -1;">
                    <label for="impact_text">Texto de impacto</label>
                    <textarea id="impact_text" name="impact_text" rows="3" maxlength="180" required>{{ old('impact_text', $amountOption->impact_text) }}</textarea>
                </div>

                <div class="field">
                    <label for="icon">Ícono PNG/SVG</label>
                    <input id="icon" name="icon" type="file" accept=".png,.svg,image/png,image/svg+xml">
                    <small class="page-copy">Máximo 256 KB. Se mostrará en 50x50 px.</small>
                </div>

                <div class="field">
                    <label>Ícono actual</label>
                    <div style="display: flex; align-items: center; gap: 12px;">
                        @if($amountOption->icon_path)
                            <img src="{{ $amountOption->icon_path }}" alt="" style="width: 50px; height: 50px; object-fit: contain;">
                        @else
                            <span class="page-copy">Sin ícono configurado.</span>
                        @endif
                    </div>
                </div>
            </div>

            <p class="page-copy" style="margin-top: 14px;">Los montos se pueden editar a nivel de cantidad, orden, texto e ícono. Estos valores no pueden ser eliminados.</p>

            <div class="form-actions">
                <button class="button" type="submit">Guardar cambios</button>
                <a class="ghost-button" href="{{ route('cms.amount-options') }}">Cancelar</a>
            </div>
        </form>
    </section>

    <script>
        const amountInput = document.getElementById('amount');
        const labelInput = document.getElementById('label');

        const formatAmountLabel = (value) => {
            const numeric = Number(value);

            if (!Number.isFinite(numeric) || numeric <= 0) {
                return 'Q0';
            }

            return `Q${numeric.toLocaleString('en-US', {
                minimumFractionDigits: Number.isInteger(numeric) ? 0 : 2,
                maximumFractionDigits: 2,
            })}`;
        };

        amountInput.addEventListener('input', () => {
            labelInput.value = formatAmountLabel(amountInput.value);
        });
    </script>
@endsection
