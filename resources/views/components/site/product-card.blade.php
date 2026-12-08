{{-- One product tile linking to its page: photo (cut-out shots get a plain frame) and name. --}}
@props(['product', 'lazy' => true, 'headingLevel' => 3])

@php($image = $product->primaryImage)

<article {{ $attributes->class('product-card') }}>
    <a class="product-card__link" href="{{ $product->url() }}">
        <div @class(['product-card__frame', 'product-card__frame--cutout' => $image?->hasPlainBackground()])>
            @if ($image)
                <img class="product-card__image" src="{{ $image->thumbnailUrl() }}" alt="" @if ($lazy) loading="lazy" @endif decoding="async">
            @else
                <x-site.icon name="image" class="product-card__placeholder" />
            @endif
        </div>
        <h{{ $headingLevel }} class="product-card__name">{{ $product->name }}</h{{ $headingLevel }}>
    </a>
</article>
