@extends('cms.layout')

@section('title', $mode === 'create' ? 'Crear recurrencia' : 'Editar recurrencia')

@section('content')
    @php($isProtected = (bool) $recurrence->is_protected)

    <div class="page-head">
        <div>
            <p class="eyebrow">Recurrencias</p>
            <h1>{{ $mode === 'create' ? 'Crear recurrencia' : 'Editar recurrencia' }}</h1>
            <p class="page-copy">
                {{ $isProtected ? 'Esta opción es fija para donaciones mensuales y solo permite cambiar su nombre.' : 'Define una duración para mostrarla en el formulario mensual.' }}
            </p>
        </div>
        <a class="ghost-button" href="{{ route('cms.recurrences') }}">Regresar</a>
    </div>

    <section class="card card-pad">
        <form method="post" action="{{ $mode === 'create' ? route('cms.recurrences.store') : route('cms.recurrences.update', $recurrence) }}">
            @csrf
            @if($mode === 'edit')
                @method('put')
            @endif

            <div class="form-grid">
                <div class="field">
                    <label for="name">Nombre</label>
                    <input id="name" name="name" value="{{ old('name', $recurrence->name) }}" required>
                </div>

                @if($isProtected)
                    <div class="field">
                        <label>Frecuencia</label>
                        <input value="{{ $recurrence->frequencyText() }}" disabled>
                    </div>
                @else
                    <div class="field">
                        <label for="months">Finaliza después de meses</label>
                        <input id="months" name="months" type="number" min="1" max="120" value="{{ old('months', $recurrence->months) }}" placeholder="Vacío = hasta cancelar">
                    </div>

                    <div class="field">
                        <label for="interval_count">Cobrar cada</label>
                        <input id="interval_count" name="interval_count" type="number" min="1" max="10080" value="{{ old('interval_count', $recurrence->interval_count ?? 1) }}" required>
                    </div>

                    <div class="field">
                        <label for="interval_unit">Unidad de frecuencia</label>
                        <select id="interval_unit" name="interval_unit" required>
                            <option value="months" @selected(old('interval_unit', $recurrence->interval_unit ?? 'months') === 'months')>Meses</option>
                            <option value="minutes" @selected(old('interval_unit', $recurrence->interval_unit ?? 'months') === 'minutes')>Minutos</option>
                        </select>
                    </div>

                    <div class="field">
                        <label for="sort_order">Orden</label>
                        <input id="sort_order" name="sort_order" type="number" min="0" max="999" value="{{ old('sort_order', $recurrence->sort_order ?? 0) }}">
                    </div>
                @endif
            </div>

            @if($isProtected)
                <p class="page-copy" style="margin-top: 14px;">La opción protegida no se puede eliminar ni convertir en una recurrencia con fecha final.</p>
            @endif

            <div class="form-actions">
                <button class="button" type="submit">{{ $mode === 'create' ? 'Crear recurrencia' : 'Guardar cambios' }}</button>
                <a class="ghost-button" href="{{ route('cms.recurrences') }}">Cancelar</a>
            </div>
        </form>
    </section>
@endsection
