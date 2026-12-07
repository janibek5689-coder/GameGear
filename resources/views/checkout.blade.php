@extends('layouts.app')

@section('title', __('Тапсырысты рәсімдеу'))

@section('content')
<h2 class="mb-4">{{ __('Тапсырысты рәсімдеу') }}</h2>

<div class="row g-4">
    <div class="col-lg-7">
        <form method="POST" action="{{ route('checkout.store') }}" class="card p-4">
            @csrf
            <div class="mb-3">
                <label class="form-label">{{ __('Аты-жөні') }}</label>
                <input name="user_name" value="{{ old('user_name', auth()->user()->name) }}" class="form-control @error('user_name') is-invalid @enderror">
                @error('user_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Телефон') }}</label>
                <input name="phone" value="{{ old('phone', auth()->user()->phone) }}" placeholder="+7 777 123 45 67" class="form-control @error('phone') is-invalid @enderror">
                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Жеткізу мекенжайы') }}</label>
                <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror" placeholder="{{ __('Қала, көше, үй, пәтер') }}">{{ old('address') }}</textarea>
                @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4">
                <label class="form-label">{{ __('Төлем әдісі') }}</label>
                <select name="payment" class="form-select @error('payment') is-invalid @enderror">
                    <option value="cash" @selected(old('payment') === 'cash')>{{ __('Қолма-қол (курьерге)') }}</option>
                    <option value="card" @selected(old('payment') === 'card')>{{ __('Картамен') }}</option>
                </select>
                @error('payment')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button class="btn btn-accent btn-lg">{{ __('Тапсырысты растау') }}</button>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card p-4">
            <h5>{{ __('Тапсырыс құрамы') }}</h5>
            <ul class="list-unstyled mb-3">
                @foreach($cart as $item)
                    <li class="d-flex justify-content-between border-bottom border-secondary-subtle py-2">
                        <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                        <span>{{ number_format($item['price'] * $item['quantity'], 0, '.', ' ') }} ₸</span>
                    </li>
                @endforeach
            </ul>
            <div class="d-flex justify-content-between fs-5 fw-bold"><span>{{ __('Барлығы') }}</span><span class="price">{{ number_format($total, 0, '.', ' ') }} ₸</span></div>
            <div class="small text-secondary mt-2">{{ __('Соңғы сома сервер жағында дерекқордағы бағамен қайта есептеледі.') }}</div>
        </div>
    </div>
</div>
@endsection
