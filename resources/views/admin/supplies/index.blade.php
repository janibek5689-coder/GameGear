@extends('layouts.admin')

@section('title', __('Жабдықтау'))

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('Жабдықтау (поставкалар)') }}</h3>
    <a href="{{ route('admin.supplies.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> {{ __('Жеткізушіге тапсырыс') }}</a>
</div>

<form method="GET" class="card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">{{ __('Барлық күй') }}</option>
                @foreach(\App\Models\Supply::STATUS_LABELS as $key => [$label])
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ __($label) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <select name="supplier" class="form-select">
                <option value="">{{ __('Барлық жеткізуші') }}</option>
                @foreach($suppliers as $s)
                    <option value="{{ $s->id }}" @selected(request('supplier') == $s->id)>{{ $s->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3"><button class="btn btn-accent w-100">{{ __('Сүзу') }}</button></div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>№</th><th>{{ __('Тауар') }}</th><th>{{ __('Жеткізуші') }}</th><th>{{ __('Саны') }}</th><th>{{ __('Бағасы') }}</th><th>{{ __('Сома') }}</th><th>{{ __('Күйі') }}</th><th>{{ __('Күні') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($supplies as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->product->name }}</td>
                    <td>{{ $s->supplier->name }}</td>
                    <td>{{ $s->quantity }}</td>
                    <td>{{ number_format($s->unit_cost, 0, '.', ' ') }} ₸</td>
                    <td>{{ number_format($s->unit_cost * $s->quantity, 0, '.', ' ') }} ₸</td>
                    <td><span class="badge text-bg-{{ $s->statusColor() }}">{{ $s->statusLabel() }}</span></td>
                    <td class="small">{{ $s->created_at->format('d.m.Y') }}@if($s->received_at)<br>✓ {{ $s->received_at->format('d.m.Y') }}@endif</td>
                    <td class="text-nowrap">
                        @if($s->status === 'ordered')
                            <form method="POST" action="{{ route('admin.supplies.receive', $s) }}" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success btn-sm" title="{{ __('Қоймаға қабылдау') }}"><i class="bi bi-box-arrow-in-down"></i> {{ __('Қабылдау') }}</button>
                            </form>
                            <form method="POST" action="{{ route('admin.supplies.cancel', $s) }}" class="d-inline" onsubmit="return confirm('{{ __('Болдырмау керек пе?') }}')">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-outline-danger btn-sm"><i class="bi bi-x-lg"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="text-center text-secondary py-4">{{ __('Жабдықтау жоқ.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $supplies->links() }}</div>
@endsection
