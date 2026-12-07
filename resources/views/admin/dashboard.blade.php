@extends('layouts.admin')

@section('title', __('Басқару тақтасы'))

@section('admin')
<h3 class="mb-4">{{ __('Басқару тақтасы') }}</h3>

<div class="row g-3 mb-4">
    @php
        $cards = [
            [__('Жалпы тапсырыстар'), $stats['orders'], 'bi-receipt', 'primary'],
            [__('Жеткізілгендер сомасы'), number_format($stats['revenue'], 0, '.', ' ').' ₸', 'bi-cash-stack', 'success'],
            [__('Клиенттер'), $stats['customers'], 'bi-people', 'info'],
            [__('Тауарлар'), $stats['products'], 'bi-box-seam', 'secondary'],
            [__('Жаңа (күтуде)'), $stats['pending'], 'bi-hourglass-split', 'warning'],
            [__('Қалдығы аз'), $stats['low_stock'], 'bi-exclamation-triangle', 'danger'],
        ];
    @endphp
    @foreach($cards as [$label, $value, $icon, $color])
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card p-3 h-100">
                <div class="text-{{ $color }}"><i class="bi {{ $icon }} fs-4"></i></div>
                <div class="value">{{ $value }}</div>
                <div class="small text-secondary">{{ __($label) }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-xl-8">
        <div class="card p-3 h-100">
            <h6>{{ __('Соңғы 7 күндегі сатылым') }}</h6>
            <canvas id="salesChart" height="110"></canvas>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card p-3 h-100">
            <h6>{{ __('Тапсырыс мәртебелері') }}</h6>
            <canvas id="statusChart"></canvas>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-xl-6">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0"><i class="bi bi-cpu text-info"></i> {{ __('ИИ: жабдықтау ұсыныстары') }}</h6>
                <a href="{{ route('admin.restock') }}" class="small">{{ __('Барлығы →') }}</a>
            </div>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>{{ __('Тауар') }}</th><th>{{ __('Қалдық') }}</th><th>{{ __('Ұсыныс') }}</th><th>{{ __('Басымдық') }}</th></tr></thead>
                <tbody>
                @forelse($restock as $r)
                    <tr>
                        <td>{{ $r->product->name }}</td>
                        <td>{{ $r->product->stock }}</td>
                        <td>+{{ $r->qty }} {{ __('дана') }}</td>
                        <td><span class="badge text-bg-{{ $r->priority[1] }}">{{ __($r->priority[0]) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-secondary">{{ __('Барлық тауар жеткілікті.') }}</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-xl-6">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0">{{ __('Соңғы тапсырыстар') }}</h6>
                <a href="{{ route('admin.orders.index') }}" class="small">{{ __('Барлығы →') }}</a>
            </div>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>№</th><th>{{ __('Клиент') }}</th><th>{{ __('Күні') }}</th><th>{{ __('Сома') }}</th><th>{{ __('Күйі') }}</th></tr></thead>
                <tbody>
                @foreach($recentOrders as $o)
                    <tr>
                        <td><a href="{{ route('admin.orders.show', $o) }}">#{{ $o->id }}</a></td>
                        <td>{{ $o->user_name }}</td>
                        <td>{{ $o->created_at->format('d.m.Y') }}</td>
                        <td>{{ number_format($o->total, 0, '.', ' ') }} ₸</td>
                        <td><span class="badge text-bg-{{ $o->statusColor() }}">{{ $o->statusLabel() }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-12">
        <div class="card p-3">
            <h6>{{ __('Ең көп сатылған тауарлар (ТОП-5)') }}</h6>
            <table class="table table-sm mb-0">
                <thead><tr><th>{{ __('Тауар') }}</th><th>{{ __('Сатылды (дана)') }}</th><th>{{ __('Түсім') }}</th></tr></thead>
                <tbody>
                @foreach($topProducts as $t)
                    <tr><td>{{ $t->name }}</td><td>{{ $t->qty }}</td><td>{{ number_format($t->revenue, 0, '.', ' ') }} ₸</td></tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    Chart.defaults.color = '#aab2c5';
    Chart.defaults.borderColor = '#232a3a';

    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: @json($salesLabels),
            datasets: [
                { label: @json(__('Сатылым (₸)')), data: @json($salesTotals), backgroundColor: '#00e0a4', yAxisID: 'y' },
                { label: @json(__('Тапсырыстар саны')), data: @json($salesCounts), type: 'line', borderColor: '#7c5cff', backgroundColor: '#7c5cff', tension: .3, yAxisID: 'y1' }
            ]
        },
        options: {
            scales: {
                y: { beginAtZero: true, position: 'left' },
                y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { precision: 0 } }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($statusLabels),
            datasets: [{ data: @json($statusData),
                backgroundColor: ['#6c757d', '#0dcaf0', '#0d6efd', '#ffc107', '#198754', '#dc3545'] }]
        },
        options: { plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endpush
