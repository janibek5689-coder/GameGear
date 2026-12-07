@extends('layouts.app')

@section('title', __('Менің тапсырыстарым'))

@section('content')
<h2 class="mb-4">{{ __('Менің тапсырыстарым') }}</h2>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>№</th><th>{{ __('Күні') }}</th><th>{{ __('Тауар жолдары') }}</th><th>{{ __('Сома') }}</th><th>{{ __('Мәртебе') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $order->items_count }}</td>
                    <td class="price">{{ number_format($order->total, 0, '.', ' ') }} ₸</td>
                    <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></td>
                    <td><a href="{{ route('orders.show', $order) }}" class="btn btn-outline-light btn-sm">{{ __('Толығырақ') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('Әзірге тапсырыс жоқ.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
