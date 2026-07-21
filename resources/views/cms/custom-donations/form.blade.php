@extends('cms.layout')

@section('title', $mode === 'edit' ? 'Editar donación personalizada' : 'Crear donación personalizada')

@section('content')
    @php
        $isEdit = $mode === 'edit';
        $selectedType = old('donation_type', $donation->donation_type ?: 'single');
        $selectedMonths = (int) old('recurrence_months', \App\Models\RecurrenceOption::monthsFor($donation->donation_duration) ?? 12);
        $customUrl = $isEdit ? route('donations.custom.link', $donation->custom_token) : null;
    @endphp

    <div class="page-head">
        <div>
            <p class="eyebrow">{{ $isEdit ? 'Editar personalizada' : 'Nueva personalizada' }}</p>
            <h1>{{ $isEdit ? 'Editar donación personalizada' : 'Donación personalizada' }}</h1>
            <p class="page-copy">
                {{ $isEdit ? 'Actualiza la información del formulario personalizado, el link es no único y no se puede editar.' : 'Define el monto, el donante y el tipo de pago para generar un link único de checkout.' }}
            </p>
        </div>
        <a class="ghost-button" href="{{ route('cms.custom-donations') }}">Ver personalizadas</a>
    </div>

    <form class="section-stack custom-donation-form" method="post" action="{{ $isEdit ? route('cms.custom-donations.update', $donation) : route('cms.custom-donations.store') }}">
        @csrf
        @if($isEdit)
            @method('put')
        @endif

        @if($isEdit)
            <section class="card card-pad">
                <h2 class="panel-title">Link único</h2>
                <div class="form-grid">
                    <div class="field full">
                        <label for="custom_link">URL de pago</label>
                        <input id="custom_link" type="text" value="{{ $customUrl }}" readonly>
                    </div>
                </div>
            </section>
        @endif

        <section class="card card-pad">
            <h2 class="panel-title">Resumen</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="amount">Monto</label>
                    <input id="amount" name="amount" type="number" min="1" max="999999.99" step="0.01" inputmode="decimal" value="{{ old('amount', $donation->amount) }}" placeholder="Ej. 25000.00" required>
                </div>

                <div class="field">
                    <label for="donation_type">Tipo</label>
                    <select id="donation_type" name="donation_type" required>
                        <option value="single" @selected($selectedType === 'single')>Pago único</option>
                        <option value="monthly" @selected($selectedType === 'monthly')>Pago recurrente</option>
                    </select>
                </div>

                <div class="field recurrence-field" data-recurrence-field>
                    <label for="recurrence_months">Duración</label>
                    <select id="recurrence_months" name="recurrence_months">
                        @foreach($recurrenceMonths as $month)
                            <option value="{{ $month }}" @selected($selectedMonths === $month)>
                                {{ $month === 1 ? '1 mes' : $month . ' meses' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </section>

        <section class="card card-pad">
            <h2 class="panel-title">Donante</h2>
            <div class="form-grid">
                <div class="field">
                    <label for="first_name">Nombre</label>
                    <input id="first_name" name="first_name" type="text" value="{{ old('first_name', $donation->first_name) }}" required>
                </div>

                <div class="field">
                    <label for="first_last_name">Primer apellido</label>
                    <input id="first_last_name" name="first_last_name" type="text" value="{{ old('first_last_name', $donation->first_last_name) }}" required>
                </div>

                <div class="field">
                    <label for="second_last_name">Segundo apellido</label>
                    <input id="second_last_name" name="second_last_name" type="text" value="{{ old('second_last_name', $donation->second_last_name) }}">
                </div>

                <div class="field">
                    <label for="nit">NIT / CF</label>
                    <input id="nit" name="nit" type="text" value="{{ old('nit', $donation->nit) }}" required>
                </div>

                <div class="field">
                    <label for="email">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email', $donation->email) }}" required>
                </div>

                <div class="field">
                    <label for="phone">Teléfono</label>
                    <input id="phone" name="phone" type="text" value="{{ old('phone', $donation->phone) }}" required>
                </div>

                <div class="field full">
                    <label for="address">Dirección</label>
                    <input id="address" name="address" type="text" value="{{ old('address', $donation->address) }}" required>
                </div>

                <div class="field">
                    <label for="city">Ciudad</label>
                    <input id="city" name="city" type="text" value="{{ old('city', $donation->city ?: 'Guatemala') }}" required>
                </div>

                <div class="field">
                    <label for="billing_department">Departamento</label>
                    <input id="billing_department" name="billing_department" type="text" value="{{ old('billing_department', $donation->billing_department ?: 'Guatemala') }}">
                </div>

                <div class="field">
                    <label for="postal_code">Código postal</label>
                    <input id="postal_code" name="postal_code" type="text" value="{{ old('postal_code', $donation->postal_code ?: '01001') }}" required>
                </div>
            </div>
        </section>

        <div class="form-actions custom-form-actions">
            <a class="ghost-button" href="{{ route('cms.custom-donations') }}">Cancelar</a>
            <button class="button" type="submit">{{ $isEdit ? 'Guardar cambios' : 'Generar link único' }}</button>
        </div>
    </form>

    <style>
        .custom-donation-form .full {
            grid-column: 1 / -1;
        }

        .custom-form-actions {
            align-items: center;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
        }

        @media (max-width: 720px) {
            .custom-donation-form .full {
                grid-column: auto;
            }

            .custom-form-actions {
                align-items: stretch;
                flex-direction: column-reverse;
            }
        }
    </style>

    <script>
        const donationType = document.getElementById('donation_type');
        const recurrenceField = document.querySelector('[data-recurrence-field]');
        const recurrenceSelect = document.getElementById('recurrence_months');

        const syncRecurrence = () => {
            const isMonthly = donationType.value === 'monthly';
            recurrenceField.style.display = isMonthly ? '' : 'none';
            recurrenceSelect.disabled = !isMonthly;
        };

        donationType.addEventListener('change', syncRecurrence);
        syncRecurrence();
    </script>
@endsection
