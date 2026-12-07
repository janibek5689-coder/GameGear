@extends('layouts.app')

@section('title', $product->name)

@section('content')
<nav class="small mb-3">
    <a href="{{ route('home') }}" class="text-secondary">{{ __('Каталог') }}</a> /
    <a href="{{ route('home', ['category' => $product->category_id]) }}" class="text-secondary">{{ __($product->category->name) }}</a> /
    <span>{{ $product->name }}</span>
</nav>

<div class="row g-4">
    <div class="col-md-5">
        <div class="card p-3">@include('partials.thumb', ['product' => $product, 'height' => '340px'])</div>
    </div>
    <div class="col-md-7">
        <div class="text-secondary">{{ $product->brand }}</div>
        <h2 class="fw-bold">{{ $product->name }}</h2>
        <div class="price fs-2 my-3">{{ number_format($product->price, 0, '.', ' ') }} ₸</div>

        @if($product->stock > 5)
            <span class="badge text-bg-success mb-3">{{ __('Қоймада бар') }}</span>
        @elseif($product->stock > 0)
            <span class="badge text-bg-warning mb-3">{{ __('Аз қалды:') }} {{ $product->stock }} {{ __('дана') }}</span>
        @else
            <span class="badge text-bg-secondary mb-3">{{ __('Қоймада жоқ') }}</span>
        @endif

        <p class="text-secondary">{{ $product->description }}</p>

        @if($product->stock > 0)
            <form method="POST" action="{{ route('cart.add', $product) }}">
                @csrf
                <button class="btn btn-accent btn-lg"><i class="bi bi-cart-plus"></i> {{ __('Себетке қосу') }}</button>
            </form>
        @endif
    </div>
</div>

@if($similar->isNotEmpty())
    <h5 class="mt-5 mb-3">{{ __('Ұқсас тауарлар') }}</h5>
    <div class="row row-cols-2 row-cols-md-4 g-3">
        @foreach($similar as $s)
            <div class="col">
                <a href="{{ route('products.show', $s) }}" class="card product-card p-2 h-100 text-decoration-none text-light">
                    @include('partials.thumb', ['product' => $s, 'height' => '120px'])
                    <div class="small mt-2">{{ $s->name }}</div>
                    <div class="price">{{ number_format($s->price, 0, '.', ' ') }} ₸</div>
                </a>
            </div>
        @endforeach
    </div>
@endif
@endsection
