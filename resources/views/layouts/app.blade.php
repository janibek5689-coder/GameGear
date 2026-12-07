<!doctype html>
<html lang="{{ app()->getLocale() }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GameGear') {{ __('— геймерлік перифериялар') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --gg-accent: #00e0a4; --gg-accent-2: #7c5cff; }
        body { background: #0d0f14; min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }
        .navbar { background: #12151d !important; border-bottom: 1px solid #222838; }
        .brand-logo { font-weight: 800; letter-spacing: .5px; }
        .brand-logo span { color: var(--gg-accent); }
        .btn-accent { background: var(--gg-accent); color: #0d0f14; font-weight: 600; border: 0; }
        .btn-accent:hover { background: #00c08c; color: #0d0f14; }
        .card { background: #151924; border-color: #232a3a; }
        .product-card { transition: transform .15s, border-color .15s; }
        .product-card:hover { transform: translateY(-3px); border-color: var(--gg-accent); }
        .product-thumb { height: 170px; display: flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #1b2030, #10131b); border-radius: .5rem; overflow: hidden; }
        .product-thumb img { max-height: 100%; max-width: 100%; object-fit: contain; }
        .product-thumb i { font-size: 4rem; color: var(--gg-accent-2); opacity: .85; }
        .price { color: var(--gg-accent); font-weight: 700; }
        .hero { background: radial-gradient(circle at 20% 20%, rgba(124,92,255,.25), transparent 50%),
                radial-gradient(circle at 80% 0%, rgba(0,224,164,.18), transparent 45%), #12151d;
                border: 1px solid #232a3a; border-radius: 1rem; }
        .admin-sidebar .nav-link { color: #aab2c5; border-radius: .5rem; }
        .admin-sidebar .nav-link.active, .admin-sidebar .nav-link:hover { background: #1d2333; color: #fff; }
        .stat-card .value { font-size: 1.6rem; font-weight: 700; }
        .table { --bs-table-bg: transparent; }
    </style>
    @stack('styles')
</head>
<body>
<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
        <a class="navbar-brand brand-logo" href="{{ route('home') }}"><i class="bi bi-joystick"></i> Game<span>Gear</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <form class="d-flex mx-lg-4 my-2 my-lg-0 flex-grow-1" action="{{ route('home') }}" method="GET">
                <input class="form-control" type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('Тауар немесе бренд іздеу...') }}">
            </form>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <li class="nav-item">
                    <div class="btn-group btn-group-sm" role="group">
                        <a href="{{ route('lang.switch', 'kk') }}" class="btn {{ app()->getLocale() === 'kk' ? 'btn-light' : 'btn-outline-light' }}">ҚАЗ</a>
                        <a href="{{ route('lang.switch', 'ru') }}" class="btn {{ app()->getLocale() === 'ru' ? 'btn-light' : 'btn-outline-light' }}">РУС</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a class="nav-link position-relative" href="{{ route('cart.index') }}">
                        <i class="bi bi-cart3 fs-5"></i> {{ __('Себет') }}
                        @if(($cartCount ?? 0) > 0)
                            <span class="badge rounded-pill bg-success">{{ $cartCount }}</span>
                        @endif
                    </a>
                </li>
                @auth
                    @can('admin')
                        <li class="nav-item"><a class="nav-link text-warning" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> {{ __('Әкімші панелі') }}</a></li>
                    @endcan
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }}</a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('orders.index') }}"><i class="bi bi-bag"></i> {{ __('Менің тапсырыстарым') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right"></i> {{ __('Шығу') }}</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">{{ __('Кіру') }}</a></li>
                    <li class="nav-item"><a class="btn btn-accent btn-sm" href="{{ route('register') }}">{{ __('Тіркелу') }}</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="@yield('container', 'container')">
        @include('partials.flash')
        @yield('content')
    </div>
</main>

<footer class="border-top border-secondary-subtle py-3 text-center text-secondary small">
    GameGear © {{ date('Y') }} {{ __('— Laravel оқу жобасы') }}
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
