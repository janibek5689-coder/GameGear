<div class="product-thumb" style="{{ isset($height) ? 'height:'.$height : '' }}">
    @if($product->image)
        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}">
    @else
        <i class="bi {{ $product->category->icon ?? 'bi-controller' }}"></i>
    @endif
</div>
