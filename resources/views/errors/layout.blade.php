@extends('layouts.app')

@section('title', $code)

@section('content')
<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-5">
        <div class="card p-5 text-center">
            <i class="bi {{ $icon }} display-3" style="color:var(--gg-accent-2)"></i>
            <div class="display-5 fw-bold mt-2">{{ $code }}</div>
            <h4 class="mt-2">{{ $title }}</h4>
            @if(empty($hideMessage) && !empty($exception?->getMessage()))
                <p class="text-secondary mb-0">{{ __($exception->getMessage()) }}</p>
            @endif
            <div class="mt-4 d-flex gap-2 justify-content-center">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-outline-light">← {{ __('Артқа') }}</a>
                <a href="{{ route('home') }}" class="btn btn-accent">{{ __('Каталогқа өту') }}</a>
            </div>
        </div>
    </div>
</div>
@endsection
