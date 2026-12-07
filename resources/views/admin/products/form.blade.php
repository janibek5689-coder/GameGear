@extends('layouts.admin')

@section('title', $product->exists ? __('Тауарды өңдеу') : __('Жаңа тауар'))

@section('admin')
<h3 class="mb-3">{{ $product->exists ? __('Тауарды өңдеу: ').$product->name : __('Жаңа тауар қосу') }}</h3>

<form method="POST" enctype="multipart/form-data"
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if($product->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card p-4">
                <div class="mb-3">
                    <label class="form-label">{{ __('Атауы') }}</label>
                    <input name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Санат') }}</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ __($c->name) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">{{ __('Бренд') }}</label>
                        <input name="brand" value="{{ old('brand', $product->brand) }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('Сипаттама') }}</label>
                    <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label">{{ __('Бағасы (₸)') }}</label>
                        <input type="number" step="0.01" min="0" name="price" value="{{ old('price', $product->price) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('Қалдық') }}</label>
                        <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">{{ __('Ең аз қалдық') }}</label>
                        <input type="number" min="0" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">{{ __('Сурет (jpg, png, webp, ≤ 2 МБ)') }}</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="form-check">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="is_active" @checked(old('is_active', $product->is_active))>
                    <label for="is_active" class="form-check-label">{{ __('Каталогта көрсету') }}</label>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-4">
                <h6 class="mb-3"><i class="bi bi-truck"></i> {{ __('Жеткізушілер (many-to-many)') }}</h6>
                @php $linked = $product->exists ? $product->suppliers->keyBy('id') : collect(); @endphp
                @forelse($suppliers as $s)
                    @php $pivot = $linked->get($s->id)?->pivot; @endphp
                    <div class="border border-secondary-subtle rounded p-2 mb-2">
                        <div class="form-check">
                            <input type="hidden" name="suppliers[{{ $s->id }}][selected]" value="0">
                            <input type="checkbox" class="form-check-input" id="sup{{ $s->id }}" name="suppliers[{{ $s->id }}][selected]" value="1"
                                   @checked(old("suppliers.$s->id.selected", $pivot ? 1 : 0))>
                            <label class="form-check-label" for="sup{{ $s->id }}">{{ $s->name }} <span class="small text-secondary">{{ $s->city }}</span></label>
                        </div>
                        <div class="row g-2 mt-1">
                            <div class="col-7"><input type="number" step="0.01" min="0" class="form-control form-control-sm" placeholder="{{ __('Сатып алу бағасы') }}"
                                name="suppliers[{{ $s->id }}][purchase_price]" value="{{ old("suppliers.$s->id.purchase_price", $pivot?->purchase_price) }}"></div>
                            <div class="col-5"><input type="number" min="1" class="form-control form-control-sm" placeholder="{{ __('Күн') }}"
                                name="suppliers[{{ $s->id }}][lead_days]" value="{{ old("suppliers.$s->id.lead_days", $pivot?->lead_days) }}"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-secondary small">{{ __('Алдымен жеткізуші қосыңыз.') }}</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-accent">{{ __('Сақтау') }}</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">{{ __('Болдырмау') }}</a>
    </div>
</form>
@endsection
