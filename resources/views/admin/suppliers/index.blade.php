@extends('layouts.admin')

@section('title', __('Жеткізушілер'))

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('Жеткізушілер') }}</h3>
    <a href="{{ route('admin.suppliers.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> {{ __('Жаңа жеткізуші') }}</a>
</div>

<form method="GET" class="card p-3 mb-3 d-flex flex-row gap-2">
    <input name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Атауы немесе қала') }}">
    <button class="btn btn-accent">{{ __('Іздеу') }}</button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>{{ __('Атауы') }}</th><th>{{ __('Байланыс') }}</th><th>{{ __('Қала') }}</th><th>{{ __('Тауарлар') }}</th><th>{{ __('Жабдықтаулар') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($suppliers as $s)
                <tr>
                    <td class="fw-semibold">{{ $s->name }}</td>
                    <td>{{ $s->contact_name }}<div class="small text-secondary">{{ $s->phone }} {{ $s->email }}</div></td>
                    <td>{{ $s->city }}</td>
                    <td>{{ $s->products_count }}</td>
                    <td>{{ $s->supplies_count }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.suppliers.edit', $s) }}" class="btn btn-outline-light btn-sm"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.suppliers.destroy', $s) }}" class="d-inline" onsubmit="return confirm('{{ __('Жеткізушіні жою керек пе?') }}')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">{{ __('Жеткізуші жоқ.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $suppliers->links() }}</div>
@endsection
