@extends('layouts.admin')

@section('title', $supplier->exists ? __('Жеткізушіні өңдеу') : __('Жаңа жеткізуші'))

@section('admin')
<h3 class="mb-3">{{ $supplier->exists ? __('Жеткізушіні өңдеу') : __('Жаңа жеткізуші') }}</h3>

<div class="row g-3">
    <div class="col-lg-6">
        <form method="POST" class="card p-4"
              action="{{ $supplier->exists ? route('admin.suppliers.update', $supplier) : route('admin.suppliers.store') }}">
            @csrf
            @if($supplier->exists) @method('PUT') @endif
            @foreach(['name' => __('Атауы'), 'contact_name' => __('Байланыс тұлға'), 'phone' => __('Телефон'), 'email' => 'Email', 'city' => __('Қала')] as $field => $label)
                <div class="mb-3">
                    <label class="form-label">{{ __($label) }}</label>
                    <input name="{{ $field }}" value="{{ old($field, $supplier->$field) }}" class="form-control" @if($field === 'name') required @endif>
                </div>
            @endforeach
            <div class="d-flex gap-2">
                <button class="btn btn-accent">{{ __('Сақтау') }}</button>
                <a href="{{ route('admin.suppliers.index') }}" class="btn btn-outline-secondary">{{ __('Болдырмау') }}</a>
            </div>
        </form>
    </div>
    @if($supplier->exists)
        <div class="col-lg-6">
            <div class="card p-4">
                <h6>{{ __('Жеткізетін тауарлары') }}</h6>
                <table class="table table-sm mb-0">
                    <thead><tr><th>{{ __('Тауар') }}</th><th>{{ __('Сатып алу бағасы') }}</th><th>{{ __('Мерзімі') }}</th></tr></thead>
                    <tbody>
                    @forelse($supplier->products as $p)
                        <tr><td>{{ $p->name }}</td><td>{{ number_format($p->pivot->purchase_price, 0, '.', ' ') }} ₸</td><td>{{ $p->pivot->lead_days }} {{ __('күн') }}</td></tr>
                    @empty
                        <tr><td colspan="3" class="text-secondary">{{ __('Тауар байланыстырылмаған (тауарды өңдеу бетінде қосылады).') }}</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection
