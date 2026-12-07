@extends('layouts.admin')

@section('title', __('Тауарлар'))

@section('admin')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="mb-0">{{ __('Тауарлар') }}</h3>
    <a href="{{ route('admin.products.create') }}" class="btn btn-accent"><i class="bi bi-plus-lg"></i> {{ __('Жаңа тауар') }}</a>
</div>

<form method="GET" class="card p-3 mb-3">
    <div class="row g-2">
        <div class="col-md-5"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Атауы немесе бренд') }}"></div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">{{ __('Барлық санат') }}</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ __($c->name) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="stock" class="form-select">
                <option value="">{{ __('Кез келген қалдық') }}</option>
                <option value="low" @selected(request('stock') === 'low')>{{ __('Қалдығы аз') }}</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-accent w-100">{{ __('Сүзу') }}</button></div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>ID</th><th>{{ __('Атауы') }}</th><th>{{ __('Санат') }}</th><th>{{ __('Бағасы') }}</th><th>{{ __('Қалдық') }}</th><th>{{ __('Жеткізушілер') }}</th><th>{{ __('Күйі') }}</th><th></th></tr></thead>
            <tbody>
            @forelse($products as $p)
                <tr>
                    <td>{{ $p->id }}</td>
                    <td><div class="fw-semibold">{{ $p->name }}</div><div class="small text-secondary">{{ $p->brand }}</div></td>
                    <td>{{ __($p->category->name) }}</td>
                    <td>{{ number_format($p->price, 0, '.', ' ') }} ₸</td>
                    <td>
                        <span class="{{ $p->isLowStock() ? 'text-danger fw-bold' : '' }}">{{ $p->stock }}</span>
                        <span class="small text-secondary">/ {{ $p->min_stock }}</span>
                    </td>
                    <td>{{ $p->suppliers_count }}</td>
                    <td>{!! $p->is_active ? __('<span class="badge text-bg-success">Белсенді</span>') : __('<span class="badge text-bg-secondary">Жасырын</span>') !!}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-outline-light btn-sm"><i class="bi bi-pencil"></i></a>
                        <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline" onsubmit="return confirm('{{ __('Тауарды жою керек пе?') }}')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">{{ __('Тауар жоқ.') }}</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
