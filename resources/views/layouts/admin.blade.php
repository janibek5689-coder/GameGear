@extends('layouts.app')

@section('container', 'container-fluid px-lg-4')

@section('content')
<div class="row g-4">
    <aside class="col-lg-2">
        <div class="card p-2 admin-sidebar">
            <div class="small text-secondary px-2 pt-1 pb-2">{{ __('ӘКІМШІ ПАНЕЛІ') }}</div>
            <nav class="nav flex-column gap-1">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> {{ __('Басқару тақтасы') }}</a>
                <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}"><i class="bi bi-receipt"></i> {{ __('Тапсырыстар') }}</a>
                <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}"><i class="bi bi-box-seam"></i> {{ __('Тауарлар') }}</a>
                <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags"></i> {{ __('Санаттар') }}</a>
                <div class="small text-secondary px-2 pt-3 pb-1">{{ __('ЖАБДЫҚТАУ') }}</div>
                <a class="nav-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}" href="{{ route('admin.suppliers.index') }}"><i class="bi bi-truck"></i> {{ __('Жеткізушілер') }}</a>
                <a class="nav-link {{ request()->routeIs('admin.supplies.*') ? 'active' : '' }}" href="{{ route('admin.supplies.index') }}"><i class="bi bi-boxes"></i> {{ __('Жабдықтау') }}</a>
                <a class="nav-link {{ request()->routeIs('admin.restock') ? 'active' : '' }}" href="{{ route('admin.restock') }}"><i class="bi bi-cpu"></i> {{ __('ИИ-ұсыныстар') }}</a>
            </nav>
        </div>
    </aside>
    <section class="col-lg-10">
        @yield('admin')
    </section>
</div>
@endsection
