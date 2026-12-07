@extends('layouts.admin')

@section('title', __('Жеткізушіге тапсырыс'))

@section('admin')
<h3 class="mb-3">{{ __('Жеткізушіге тапсырыс беру') }}</h3>

<div class="row">
    <div class="col-lg-6">
        <form method="POST" action="{{ route('admin.supplies.store') }}" class="card p-4">
            @csrf
            <div class="mb-3">
                <label class="form-label">{{ __('Тауар') }}</label>
                <select name="product_id" class="form-select" required>
                    @foreach($products as $p)
                        <option value="{{ $p->id }}" @selected(old('product_id', $prefill['product_id']) == $p->id)>
                            {{ $p->name }} {{ __('(қалдық:') }} {{ $p->stock }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Жеткізуші') }}</label>
                <select name="supplier_id" class="form-select" required>
                    @foreach($suppliers as $s)
                        <option value="{{ $s->id }}" @selected(old('supplier_id', $prefill['supplier_id']) == $s->id)>{{ $s->name }} — {{ $s->city }}</option>
                    @endforeach
                </select>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-6">
                    <label class="form-label">{{ __('Саны') }}</label>
                    <input type="number" name="quantity" min="1" value="{{ old('quantity', $prefill['quantity']) }}" class="form-control" required>
                </div>
                <div class="col-6">
                    <label class="form-label">{{ __('Бір данасының бағасы (₸)') }}</label>
                    <input type="number" step="0.01" min="0" name="unit_cost" value="{{ old('unit_cost', $prefill['unit_cost']) }}" class="form-control" required>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button class="btn btn-accent">{{ __('Тапсырыс беру') }}</button>
                <a href="{{ route('admin.supplies.index') }}" class="btn btn-outline-secondary">{{ __('Болдырмау') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
