@extends('cms.layout')

@section('title', 'Dashboard')

@section('content')
    @php($displayTimezone = config('app.display_timezone', 'America/Guatemala'))

    <div class="page-head">
        <div>
            <p class="eyebrow">Panel principal</p>
            <h1>Dashboard</h1>
            <p class="page-copy">Resumen operativo de donaciones, recurrencias y actividad de pago.</p>
        </div>
        <a class="button" href="{{ route('cms.custom-donations.create') }}">Donaciones personalizadas</a>
    </div>

    <div class="stats-grid">
        <article class="card stat">
            <div class="stat-head">
                <span>Donado hoy</span>
                <strong>Q{{ number_format((float) $totalToday, 2) }}</strong>
            </div>
        </article>
        <article class="card stat">
            <div class="stat-head">
                <span>Donado esta semana</span>
                <strong>Q{{ number_format((float) $totalWeek, 2) }}</strong>
            </div>
        </article>
        <article class="card stat">
            <div class="stat-head">
                <span>Donado este mes</span>
                <strong>Q{{ number_format((float) $totalMonth, 2) }}</strong>
            </div>
        </article>
    </div>

    <div class="dashboard-grid">
        <section class="chart-panel">
            <div class="card card-pad">
                <div class="chart-card-head">
                    <div>
                        <h2 class="panel-title with-icon">
                            <span class="title-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 3v18h18"></path>
                                    <path d="m7 14 4-4 3 3 5-7"></path>
                                </svg>
                            </span>
                            Donaciones
                        </h2>
                        <div class="chart-total">
                            <strong>Q{{ number_format((float) $chartTotal, 2) }}</strong>
                            <span>Promedio Q{{ number_format((float) $chartAverage, 2) }}</span>
                        </div>
                    </div>

                    <form class="chart-filter" method="get" action="{{ route('cms.dashboard') }}">
                        <select name="grafico" aria-label="Filtrar gráfico de donaciones" onchange="this.form.submit()">
                            @foreach($chartRanges as $value => $label)
                                <option value="{{ $value }}" @selected($chartRange === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </form>
                </div>

                <div class="chart-wrap">
                    <div class="bar-chart" role="img" aria-label="Donaciones por día" style="--average-height: {{ $chartAverageHeight }}%;">
                        <span class="average-line" aria-hidden="true"></span>
                        @foreach($chartBars as $row)
                            <div class="bar-col" style="--bar-height: {{ $row['height'] }}%;">
                                <div class="bar @if($row['is_peak']) is-peak @endif" style="height: {{ $row['height'] }}%;"></div>
                                <span class="bar-tooltip">{{ $row['label'] }} · Q{{ number_format((float) $row['total'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="chart-labels" style="--chart-label-count: {{ max(1, $chartBars->filter(fn ($row, $index) => $index % $chartLabelStep === 0 || $index === $chartBars->count() - 1)->count()) }};">
                        @foreach($chartBars as $index => $row)
                            @if($index % $chartLabelStep === 0 || $index === $chartBars->count() - 1)
                                <span>{{ $row['label'] }}</span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="split-grid">
                <article class="card card-pad">
                    <h2 class="panel-title with-icon">
                        <span class="title-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M4 19V5"></path>
                                <path d="M8 19v-8"></path>
                                <path d="M12 19V9"></path>
                                <path d="M16 19v-5"></path>
                                <path d="M20 19V7"></path>
                            </svg>
                        </span>
                        Resumen
                    </h2>
                    <ul class="mini-list summary-list">
                        <li>
                            <span class="mini-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.8 8.7c0 5.1-8.8 10.2-8.8 10.2S3.2 13.8 3.2 8.7A4.7 4.7 0 0 1 12 6.3a4.7 4.7 0 0 1 8.8 2.4Z"></path>
                                </svg>
                            </span>
                            <span><strong>{{ $totalDonations }}</strong> donaciones registradas</span>
                        </li>
                        <li>
                            <span class="mini-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M21 12a9 9 0 1 1-2.6-6.4"></path>
                                    <path d="M21 3v6h-6"></path>
                                </svg>
                            </span>
                            <span><strong>{{ $recurringCount }}</strong> donaciones recurrentes</span>
                        </li>
                        <li>
                            <span class="mini-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"></path>
                                    <path d="M12 9v4"></path>
                                    <path d="M12 17h.01"></path>
                                </svg>
                            </span>
                            <span><strong>{{ $recurringRetryCount }}</strong> recurrencias con error o reintento</span>
                        </li>
                        <li>
                            <span class="mini-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 10h18"></path>
                                    <path d="m5 10 7-5 7 5"></path>
                                    <path d="M5 10v8M9 10v8M15 10v8M19 10v8"></path>
                                    <path d="M3 18h18"></path>
                                </svg>
                            </span>
                            <span><strong>{{ $bankPending }}</strong> transferencias pendientes</span>
                        </li>
                    </ul>
                </article>

                <article class="card card-pad">
                    <h2 class="panel-title with-icon">
                        <span class="title-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M8 21h8"></path>
                                <path d="M12 17v4"></path>
                                <path d="M7 4h10v4a5 5 0 0 1-10 0V4Z"></path>
                                <path d="M5 6H3a3 3 0 0 0 3 3h1"></path>
                                <path d="M19 6h2a3 3 0 0 1-3 3h-1"></path>
                            </svg>
                        </span>
                        Top donantes
                    </h2>
                    <ul class="mini-list donor-list">
                        @forelse($topDonors as $donor)
                            <li>
                                <span class="mini-icon" aria-hidden="true">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M20.8 8.7c0 5.1-8.8 10.2-8.8 10.2S3.2 13.8 3.2 8.7A4.7 4.7 0 0 1 12 6.3a4.7 4.7 0 0 1 8.8 2.4Z"></path>
                                    </svg>
                                </span>
                                <span>
                                    <strong>{{ $donor->donor_name ?: 'Donante sin nombre' }}</strong><br>
                                    <span class="muted">{{ $donor->email }} · Q{{ number_format((float) $donor->total, 2) }}</span>
                                </span>
                            </li>
                        @empty
                            <li class="muted">Aún no hay donaciones registradas.</li>
                        @endforelse
                    </ul>
                </article>
            </div>
        </section>

        <aside class="card card-pad recent-activity-card">
            <h2 class="panel-title">Actividad reciente</h2>
            <ul class="activity-list">
                @forelse($recentActivities as $activity)
                    <li class="activity-item">
                        <span class="activity-icon" aria-hidden="true">
                            @if($activity->provider === 'bank_transfer')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M3 10h18"></path>
                                    <path d="m5 10 7-5 7 5"></path>
                                    <path d="M5 10v8M9 10v8M15 10v8M19 10v8"></path>
                                    <path d="M3 18h18M4 21h16"></path>
                                </svg>
                            @elseif($activity->provider === 'cms_manual_status')
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 20h9"></path>
                                    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5Z"></path>
                                </svg>
                            @else
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="5" width="18" height="14" rx="2"></rect>
                                    <path d="M3 10h18M7 15h4"></path>
                                </svg>
                            @endif
                        </span>
                        <span class="activity-content">
                            <strong>
                                @if($activity->provider === 'cybersource_recurring' && $activity->status === 'failed')
                                    Cobro recurrente rechazado
                                @elseif($activity->provider === 'cybersource_recurring')
                                    Cobro recurrente
                                @elseif($activity->provider === 'bank_transfer')
                                    Transferencia bancaria
                                @elseif($activity->provider === 'cms_manual_status')
                                    Actualización manual
                                @else
                                    Pago con tarjeta
                                @endif
                            </strong>
                            <span>
                                {{ $activity->donation?->first_name }} {{ $activity->donation?->first_last_name }}
                                · Q{{ number_format((float) $activity->amount, 2) }}
                            </span>
                            @if($activity->provider === 'cybersource_recurring' && $activity->status === 'failed')
                                <span class="muted">{{ $activity->response_message }}</span>
                            @endif
                            <small>{{ ($activity->processed_at ?: $activity->created_at)?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }} GT</small>
                        </span>
                    </li>
                @empty
                    <li class="muted">Sin actividad todavía.</li>
                @endforelse
            </ul>
        </aside>

        <section class="card card-pad latest-donations-card">
            <h2 class="panel-title with-icon">
                <span class="title-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M8 6h13"></path>
                        <path d="M8 12h13"></path>
                        <path d="M8 18h13"></path>
                        <path d="M3 6h.01"></path>
                        <path d="M3 12h.01"></path>
                        <path d="M3 18h.01"></path>
                    </svg>
                </span>
                Últimas donaciones
            </h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Donante</th>
                            <th>Tipo</th>
                            <th>Monto</th>
                            <th>Estado</th>
                            <th>Fecha</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestDonations as $donation)
                            <tr>
                                <td>
                                    <strong>{{ trim($donation->first_name . ' ' . $donation->first_last_name) ?: 'Sin nombre' }}</strong><br>
                                    <span class="muted">{{ $donation->email }}</span>
                                </td>
                                <td>
                                    <span class="table-icon-text">
                                        <span class="row-icon" aria-hidden="true">
                                            @if($donation->donation_type === 'monthly')
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M21 12a9 9 0 1 1-2.6-6.4"></path>
                                                    <path d="M21 3v6h-6"></path>
                                                </svg>
                                            @else
                                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <path d="M20.8 8.7c0 5.1-8.8 10.2-8.8 10.2S3.2 13.8 3.2 8.7A4.7 4.7 0 0 1 12 6.3a4.7 4.7 0 0 1 8.8 2.4Z"></path>
                                                </svg>
                                            @endif
                                        </span>
                                        {{ $donation->donation_type === 'monthly' ? 'Mensual' : 'Única' }}
                                    </span>
                                </td>
                                <td>Q{{ number_format((float) $donation->amount, 2) }}</td>
                                <td><span class="status {{ $donation->status }}">{{ str_replace('_', ' ', $donation->status) }}</span></td>
                                <td>{{ $donation->created_at?->copy()->timezone($displayTimezone)->format('d/m/Y H:i') }}</td>
                                <td><a class="ghost-button" href="{{ route('cms.donations.show', $donation) }}">Ver</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6">Aún no hay donaciones.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
