@extends('layouts.app')

@section('title', __('Тіркелу'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <form method="POST" action="{{ route('register') }}" class="card p-4">
            @csrf
            <h3 class="mb-3 text-center">{{ __('Тіркелу') }}</h3>
            <div class="mb-3">
                <label class="form-label">{{ __('Аты-жөні') }}</label>
                <input name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Телефон') }} <span class="text-secondary small">{{ __('(міндетті емес)') }}</span></label>
                <input name="phone" value="{{ old('phone') }}" class="form-control" placeholder="+7 777 123 45 67">
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Құпия сөз') }}</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('Құпия сөзді растау') }}</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <button class="btn btn-accent w-100">{{ __('Тіркелу') }}</button>
            <div class="text-center small mt-3">{{ __('Аккаунт бар ма?') }} <a href="{{ route('login') }}">{{ __('Кіру') }}</a></div>
        </form>
    </div>
</div>
@endsection
