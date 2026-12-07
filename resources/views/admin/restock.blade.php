@extends('layouts.admin')

@section('title', __('ИИ: жабдықтау ұсыныстары'))

@section('admin')
<h3 class="mb-2"><i class="bi bi-cpu text-info"></i> {{ __('Ақылды жабдықтау (rule-based ИИ)') }}</h3>
<p class="text-secondary small mb-4">
    {{ __('Жүйе соңғы 30 күндегі сатылымды талдап, әр тауардың орташа күндік сатылымын, қор неше күнге жететінін') }}
    {{ __('және жеткізу мерзімін есептейді. Қалдық тапсырыс нүктесінен (ROP = күндік сатылым × жеткізу күні + ең аз қалдық)') }}
    {{ __('төмен болса, тапсырыс беру ұсынылады және ең арзан жеткізуші таңдалады.') }}
</p>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
            <tr>
                <th>{{ __('Тауар') }}</th><th>{{ __('Қалдық / мин.') }}</th><th>{{ __('30 күнде сатылды') }}</th><th>{{ __('Күніне') }}</th>
                <th>{{ __('Қор жетеді') }}</th><th>ROP</th><th>{{ __('Ұсыныс') }}</th><th>{{ __('Жеткізуші') }}</th><th>{{ __('Басымдық') }}</th><th></th>
            </tr>
            </thead>
            <tbody>
            @forelse($recommendations as $r)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $r->product->name }}</div>
                        <div class="small text-secondary">{{ $r->reason }}</div>
                    </td>
                    <td>{{ $r->product->stock }} / {{ $r->product->min_stock }}</td>
                    <td>{{ $r->sold30 }}</td>
                    <td>{{ $r->avgDaily }}</td>
                    <td>{{ $r->daysLeft === null ? '—' : $r->daysLeft.__(' күн') }}</td>
                    <td>{{ $r->reorderPoint }}</td>
                    <td class="fw-bold">+{{ $r->qty }}</td>
                    <td>
                        @if($r->supplier)
                            {{ $r->supplier->name }}
                            <div class="small text-secondary">{{ number_format($r->supplier->pivot->purchase_price, 0, '.', ' ') }} ₸ · {{ $r->supplier->pivot->lead_days }} {{ __('күн') }}</div>
                        @else
                            <span class="text-danger small">{{ __('Жеткізуші жоқ') }}</span>
                        @endif
                    </td>
                    <td><span class="badge text-bg-{{ $r->priority[1] }}">{{ __($r->priority[0]) }}</span></td>
                    <td>
                        @if($r->supplier)
                            <a class="btn btn-accent btn-sm" href="{{ route('admin.supplies.create', ['product' => $r->product->id, 'supplier' => $r->supplier->id, 'qty' => $r->qty]) }}">{{ __('Тапсырыс беру') }}</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="10" class="text-center text-secondary py-4">{{ __('Қазір барлық тауардың қоры жеткілікті 👍') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
