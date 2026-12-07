@extends('layouts.admin')

@section('title', __('Тапсырыс №').$order->id)

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('Тапсырыс №') }}{{ $order->id }}</h3>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary btn-sm">{{ __('← Тізімге') }}</a>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <table class="table align-middle mb-0">
                <thead><tr><th>{{ __('Тауар') }}</th><th>{{ __('Бағасы') }}</th><th>{{ __('Саны') }}</th><th>{{ __('Сома') }}</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr><td>{{ $item->name }}</td><td>{{ number_format($item->price, 0, '.', ' ') }} ₸</td><td>{{ $item->quantity }}</td><td>{{ number_format($item->subtotal, 0, '.', ' ') }} ₸</td></tr>
                @endforeach
                </tbody>
                <tfoot><tr><th colspan="3" class="text-end">{{ __('Барлығы:') }}</th><th class="price">{{ number_format($order->total, 0, '.', ' ') }} ₸</th></tr></tfoot>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-3 mb-3">
            <h6>{{ __('Клиент') }}</h6>
            <div>{{ $order->user_name }} @if($order->user)<span class="text-secondary small">({{ $order->user->email }})</span>@endif</div>
            <div>{{ $order->phone }}</div>
            <div>{{ $order->address }}</div>
            <div>{{ __('Төлем:') }} {{ $order->payment === 'card' ? __('Картамен') : __('Қолма-қол') }}</div>
        </div>
        <div class="card p-3">
            <h6>{{ __('Мәртебе:') }} <span class="badge text-bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></h6>
            @php $next = \App\Models\Order::allowedNext($order->status); @endphp
            @if($next)
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="d-flex gap-2 mt-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="form-select">
                        @foreach($next as $s)
                            <option value="{{ $s }}">{{ __(\App\Models\Order::STATUSES[$s][0]) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-accent">{{ __('Сақтау') }}</button>
                </form>
            @else
                <div class="small text-secondary mt-2">{{ __('Бұл тапсырыстың мәртебесін енді өзгертуге болмайды.') }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
