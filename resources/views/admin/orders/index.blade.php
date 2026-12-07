@extends('layouts.admin')

@section('title', __('Тапсырыстар'))

@section('admin')
<h3 class="mb-3">{{ __('Тапсырыстарды басқару') }}</h3>

<form method="GET" class="card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('№, клиент аты немесе телефон') }}"></div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">{{ __('Барлық мәртебе') }}</option>
                @foreach(\App\Models\Order::STATUSES as $key => [$label])
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ __($label) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-accent flex-fill">{{ __('Сүзу') }}</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">✕</a>
        </div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>ID</th><th>{{ __('Клиент') }}</th><th>{{ __('Телефон') }}</th><th>{{ __('Күні') }}</th><th>{{ __('Жолдар') }}</th><th>{{ __('Сома') }}</th><th>{{ __('Мәртебе') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? $order->user_name }}</td>
                    <td>{{ $order->phone }}</td>
                    <td>{{ $order->created_at->format('d.m.Y H:i') }}</td>
                    <td>{{ $order->items_count }}</td>
                    <td>{{ number_format($order->total, 0, '.', ' ') }} ₸</td>
                    <td><span class="badge text-bg-{{ $order->statusColor() }}">{{ $order->statusLabel() }}</span></td>
                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-outline-light btn-sm">{{ __('Ашу') }}</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">{{ __('Тапсырыс табылмады.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
