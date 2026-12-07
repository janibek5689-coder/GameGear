@extends('layouts.app')

@section('title', __('Каталог'))

@section('content')
@if(!request()->hasAny(['q', 'category', 'brand', 'min', 'max', 'in_stock', 'sort', 'page']))
    <div class="hero p-4 p-lg-5 mb-4">
        <h1 class="fw-bold mb-2">{{ __('Ойынға дайын бол') }} <span style="color:var(--gg-accent)">🎮</span></h1>
        <p class="text-secondary mb-0">{{ __('Геймерлік құлаққаптар, пернетақталар, тінтуірлер және кілемшелер — бір жерде.') }}</p>
    </div>
@endif

<div class="row g-4">
    {{-- Сүзгілер --}}
    <aside class="col-lg-3">
        <form class="card p-3" method="GET" action="{{ route('home') }}">
            <input type="hidden" name="q" value="{{ request('q') }}">
            <h6 class="mb-3"><i class="bi bi-funnel"></i> {{ __('Сүзгі') }}</h6>

            <label class="form-label small">{{ __('Санат') }}</label>
            <select name="category" class="form-select form-select-sm mb-3">
                <option value="">{{ __('Барлығы') }}</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ __($c->name) }}</option>
                @endforeach
            </select>

            <label class="form-label small">{{ __('Бренд') }}</label>
            <select name="brand" class="form-select form-select-sm mb-3">
                <option value="">{{ __('Барлығы') }}</option>
                @foreach($brands as $b)
                    <option value="{{ $b }}" @selected(request('brand') === $b)>{{ $b }}</option>
                @endforeach
            </select>

            <label class="form-label small">{{ __('Бағасы (₸)') }}</label>
            <div class="d-flex gap-2 mb-3">
                <input type="number" name="min" min="0" class="form-control form-control-sm" placeholder="{{ __('бастап') }}" value="{{ request('min') }}">
                <input type="number" name="max" min="0" class="form-control form-control-sm" placeholder="{{ __('дейін') }}" value="{{ request('max') }}">
            </div>

            <label class="form-label small">{{ __('Сұрыптау') }}</label>
            <select name="sort" class="form-select form-select-sm mb-3">
                <option value="">{{ __('Жаңалары') }}</option>
                <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('Арзанынан') }}</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('Қымбатынан') }}</option>
                <option value="name" @selected(request('sort') === 'name')>{{ __('Атауы бойынша') }}</option>
            </select>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="in_stock" value="1" id="in_stock" @checked(request('in_stock'))>
                <label class="form-check-label small" for="in_stock">{{ __('Тек қоймада барлары') }}</label>
            </div>

            <button class="btn btn-accent btn-sm w-100">{{ __('Қолдану') }}</button>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm w-100 mt-2">{{ __('Тазалау') }}</a>
        </form>
    </aside>

    {{-- Тауарлар --}}
    <section class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">
                @if(request('q')) «{{ request('q') }}{{ __('» бойынша нәтижелер') }} @else {{ __('Тауарлар каталогы') }} @endif
            </h5>
            <span class="text-secondary small">{{ __('Табылды:') }} {{ $products->total() }}</span>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-xl-3 g-3">
            @forelse($products as $product)
                <div class="col">
                    <div class="card product-card h-100 p-3">
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                            @include('partials.thumb', ['product' => $product])
                        </a>
                        <div class="mt-3 small text-secondary">{{ __($product->category->name) }} · {{ $product->brand }}</div>
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-light fw-semibold">{{ $product->name }}</a>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-3">
                            <span class="price fs-5">{{ number_format($product->price, 0, '.', ' ') }} ₸</span>
                            @if($product->stock > 0)
                                <form method="POST" action="{{ route('cart.add', $product) }}">
                                    @csrf
                                    <button class="btn btn-accent btn-sm"><i class="bi bi-cart-plus"></i> {{ __('Себетке') }}</button>
                                </form>
                            @else
                                <span class="badge text-bg-secondary">{{ __('Қоймада жоқ') }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12"><div class="alert alert-secondary">{{ __('Ештеңе табылмады.') }}</div></div>
            @endforelse
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </section>
</div>
@endsection
