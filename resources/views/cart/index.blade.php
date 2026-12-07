@extends('layouts.app')

@section('title', __('Себет'))

@section('content')
<h2 class="mb-4"><i class="bi bi-cart3"></i> {{ __('Тауар себеті') }}</h2>

@if(empty($cart))
    <div class="card p-5 text-center">
        <i class="bi bi-cart-x display-4 text-secondary"></i>
        <p class="mt-3 mb-3">{{ __('Себет бос.') }}</p>
        <div><a href="{{ route('home') }}" class="btn btn-accent">{{ __('Каталогқа өту') }}</a></div>
    </div>
@else
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead><tr><th>{{ __('Тауар') }}</th><th>{{ __('Бағасы') }}</th><th style="width:190px">{{ __('Саны') }}</th><th>{{ __('Аралық сома') }}</th><th></th></tr></thead>
                        <tbody>
                        @foreach($cart as $id => $item)
                            <tr>
                                <td><a href="{{ route('products.show', $id) }}" class="text-light">{{ $item['name'] }}</a></td>
                                <td>{{ number_format($item['price'], 0, '.', ' ') }} ₸</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.update', $id) }}" class="d-flex gap-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="quantity" min="1" max="20" value="{{ $item['quantity'] }}" class="form-control form-control-sm" style="width:70px">
                                        <button class="btn btn-outline-light btn-sm" title="{{ __('Санын жаңарту') }}"><i class="bi bi-arrow-repeat"></i></button>
                                    </form>
                                </td>
                                <td class="price">{{ number_format($item['price'] * $item['quantity'], 0, '.', ' ') }} ₸</td>
                                <td>
                                    <form method="POST" action="{{ route('cart.remove', $id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" title="{{ __('Өшіру') }}"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card p-4">
                <div class="d-flex justify-content-between mb-2"><span>{{ __('Тауарлар саны') }}</span><span>{{ collect($cart)->sum('quantity') }}</span></div>
                <div class="d-flex justify-content-between fs-4 fw-bold mb-3"><span>{{ __('Жалпы сома') }}</span><span class="price">{{ number_format($total, 0, '.', ' ') }} ₸</span></div>
                <a href="{{ route('checkout') }}" class="btn btn-accent w-100">{{ __('Тапсырысты рәсімдеу') }}</a>
                @guest<div class="small text-secondary mt-2">{{ __('Рәсімдеу үшін жүйеге кіру керек.') }}</div>@endguest
            </div>
        </div>
    </div>
@endif
@endsection
