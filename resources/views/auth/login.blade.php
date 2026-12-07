@extends('layouts.app')

@section('title', __('Кіру'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
        <form method="POST" action="{{ route('login') }}" class="card p-4">
            @csrf
            <h3 class="mb-3 text-center">{{ __('Кіру') }}</h3>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Құпия сөз') }}</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="remember" value="1" class="form-check-input" id="remember">
                <label for="remember" class="form-check-label">{{ __('Мені есте сақта') }}</label>
            </div>
            <button class="btn btn-accent w-100">{{ __('Кіру') }}</button>
            <div class="text-center small mt-3">{{ __('Аккаунт жоқ па?') }} <a href="{{ route('register') }}">{{ __('Тіркелу') }}</a></div>
        </form>
    </div>
</div>
@endsection
