@extends('layouts.app')

@section('title', __('Тапсырыс №').$order->id)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">{{ __('Тапсырыс №') }}{{ $order->id }}</h2>
    <span class="badge fs-6 text-bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card">
            <table class="table align-middle mb-0">
                <thead><tr><th>{{ __('Тауар') }}</th><th>{{ __('Бағасы') }}</th><th>{{ __('Саны') }}</th><th>{{ __('Сома') }}</th></tr></thead>
                <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ number_format($item->price, 0, '.', ' ') }} ₸</td>
                        <td>{{ $item->quantity }}</td>
                        <td>{{ number_format($item->subtotal, 0, '.', ' ') }} ₸</td>
                    </tr>
                @endforeach
                </tbody>
                <tfoot><tr><th colspan="3" class="text-end">{{ __('Барлығы:') }}</th><th class="price">{{ number_format($order->total, 0, '.', ' ') }} ₸</th></tr></tfoot>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card p-4">
            <h6>{{ __('Жеткізу мәліметтері') }}</h6>
            <div><i class="bi bi-person"></i> {{ $order->user_name }}</div>
            <div><i class="bi bi-telephone"></i> {{ $order->phone }}</div>
            <div><i class="bi bi-geo-alt"></i> {{ $order->address }}</div>
            <div><i class="bi bi-credit-card"></i> {{ $order->payment === 'card' ? __('Картамен') : __('Қолма-қол') }}</div>
            <div class="text-secondary small mt-2">{{ $order->created_at->format('d.m.Y H:i') }}</div>
        </div>
        <a href="{{ route('home') }}" class="btn btn-outline-light w-100 mt-3">{{ __('Сатып алуды жалғастыру') }}</a>
    </div>
</div>
@endsection
