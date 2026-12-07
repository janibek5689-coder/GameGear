@extends('layouts.admin')

@section('title', __('Санаттар'))

@section('admin')
<h3 class="mb-3">{{ __('Санаттар') }}</h3>

<form method="POST" action="{{ route('admin.categories.store') }}" class="card p-3 mb-3">
    @csrf
    <div class="row g-2">
        <div class="col-md-5"><input name="name" class="form-control" placeholder="{{ __('Жаңа санат атауы') }}" required></div>
        <div class="col-md-4"><input name="icon" class="form-control" placeholder="{{ __('Белгіше, мыс: bi-headset') }}"></div>
        <div class="col-md-3"><button class="btn btn-accent w-100">{{ __('Қосу') }}</button></div>
    </div>
    <div class="small text-secondary mt-2">{{ __('Белгішелер тізімі: icons.getbootstrap.com') }}</div>
</form>

<div class="card">
    <table class="table align-middle mb-0">
        <thead><tr><th></th><th>{{ __('Атауы / белгіше') }}</th><th>{{ __('Тауарлар') }}</th><th></th></tr></thead>
        <tbody>
        @foreach($categories as $c)
            <tr>
                <td><i class="bi {{ $c->icon }} fs-4"></i></td>
                <td>
                    <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="d-flex gap-2">
                        @csrf
                        @method('PUT')
                        <input name="name" value="{{ $c->name }}" class="form-control form-control-sm">
                        <input name="icon" value="{{ $c->icon }}" class="form-control form-control-sm" style="max-width:160px">
                        <button class="btn btn-outline-light btn-sm"><i class="bi bi-check-lg"></i></button>
                    </form>
                </td>
                <td>{{ $c->products_count }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('{{ __('Санатты жою керек пе?') }}')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
