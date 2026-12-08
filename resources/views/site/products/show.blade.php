{{--
    Product page: gallery and summary (share links, enquiry, brochure),
    description and specifications, then related products.
--}}
@php
    use App\Http\Requests\Site\SubmitProductEnquiryRequest;

    $images = $product->images;
    $mainImage = $images->first();
    $shareUrl = urlencode($product->url());
    $shareText = urlencode($product->name);
    $shareLinks = [
        ['icon' => 'facebook', 'label' => 'Facebook', 'url' => "https://www.facebook.com/sharer/sharer.php?u={$shareUrl}"],
        ['icon' => 'x', 'label' => 'X (Twitter)', 'url' => "https://twitter.com/intent/tweet?url={$shareUrl}&text={$shareText}"],
        ['icon' => 'pinterest', 'label' => 'Pinterest', 'url' => "https://pinterest.com/pin/create/button/?url={$shareUrl}&description={$shareText}".($mainImage ? '&media='.urlencode($mainImage->url()) : '')],
        ['icon' => 'linkedin', 'label' => 'LinkedIn', 'url' => "https://www.linkedin.com/sharing/share-offsite/?url={$shareUrl}"],
        ['icon' => 'whatsapp', 'label' => 'WhatsApp', 'url' => "https://wa.me/?text={$shareText}%20{$shareUrl}"],
    ];
    $enquiryOpen = session('enquiry_status') || $errors->any();
@endphp

<x-site.layout :seo="$seo">
    <x-site.page-banner :title="$banner['title']" :eyebrow="$banner['eyebrow']" :image-url="$banner['background_image_url']" title-tag="p" />

    <section class="product-detail section" aria-labelledby="product-title">
        <div class="container product-detail__grid">
            <div class="product-gallery" data-product-gallery>
                <div @class(['product-gallery__main', 'product-gallery__main--cutout' => $mainImage?->hasPlainBackground()]) data-gallery-frame>
                    @if ($mainImage)
                        <img class="product-gallery__image" src="{{ $mainImage->url() }}" alt="{{ $mainImage->alt_text ?: $product->name }}" fetchpriority="high" decoding="async" data-gallery-image>
                    @else
                        <x-site.icon name="image" class="product-gallery__placeholder" />
                    @endif
                </div>

                @if ($images->count() > 1)
                    <ul class="product-gallery__thumbs" aria-label="Product photos">
                        @foreach ($images as $image)
                            <li>
                                <a @class(['product-gallery__thumb', 'is-current' => $loop->first])
                                   href="{{ $image->url() }}"
                                   data-gallery-thumb
                                   data-alt="{{ $image->alt_text ?: $product->name }}"
                                   @if ($image->hasPlainBackground()) data-cutout @endif
                                   @if ($loop->first) aria-current="true" @endif>
                                    <img src="{{ $image->thumbnailUrl() }}" alt="Photo {{ $loop->iteration }} of {{ $images->count() }}" loading="lazy" decoding="async">
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="product-summary">
                <h1 class="product-summary__title" id="product-title">{{ $product->name }}</h1>

                @if ($product->short_description)
                    <p class="product-summary__text">{{ $product->short_description }}</p>
                @endif

                <div class="product-summary__actions">
                    <a class="btn btn--accent" href="{{ route('contact') }}#contact-form" data-enquiry-open aria-haspopup="dialog">Enquire Now</a>
                    @if ($brochureUrl = $product->brochureUrl())
                        <a class="btn btn--outline" href="{{ $brochureUrl }}" target="_blank" rel="noopener">
                            <x-site.icon name="download" />
                            Brochure
                        </a>
                    @endif
                </div>

                <div class="share">
                    <span class="share__label" id="share-label">Share</span>
                    <ul class="share__list" aria-labelledby="share-label">
                        @foreach ($shareLinks as $link)
                            <li>
                                <a class="share__link share__link--{{ $link['icon'] }}" href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Share on {{ $link['label'] }} (opens in a new tab)">
                                    <x-site.icon :name="$link['icon']" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <p class="product-summary__meta">
                    <span class="product-summary__meta-label">Category :</span>
                    {{ $product->category->name }}
                </p>
            </div>
        </div>
    </section>

    @if ($description->toHtml() !== '' || $product->specifications->isNotEmpty())
        <section class="product-info section" aria-label="Product details">
            <div class="container">
                @if ($description->toHtml() !== '')
                    <h2 class="product-info__title">Description</h2>
                    <div class="prose product-info__prose">{{ $description }}</div>
                @endif

                @if ($product->specifications->isNotEmpty())
                    <h2 class="product-info__title">Specifications</h2>
                    <div class="spec-table__scroll">
                        <table class="spec-table">
                            <caption class="visually-hidden">Specifications of {{ $product->name }}</caption>
                            <tbody>
                                @foreach ($product->specifications as $specification)
                                    <tr>
                                        <th scope="row">{{ $specification->label }}</th>
                                        <td>{{ $specification->value }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>
    @endif

    @if ($related->isNotEmpty())
        <section class="related-products section" aria-labelledby="related-heading">
            <div class="container">
                <h2 class="product-info__title" id="related-heading">Related Products</h2>
                <ul class="product-grid product-grid--related">
                    @foreach ($related as $item)
                        <li><x-site.product-card :product="$item" /></li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Enquiry form in a dialog; reopened after a submit so the visitor sees the result or the errors. --}}
    <dialog class="enquiry-dialog" aria-labelledby="enquiry-title" data-enquiry-dialog @if ($enquiryOpen) data-open-on-load @endif>
        <div class="enquiry-dialog__box">
            <button type="button" class="enquiry-dialog__close" data-enquiry-close aria-label="Close enquiry form">
                <x-site.icon name="close" />
            </button>

            <h2 class="enquiry-dialog__title" id="enquiry-title">Enquire About This Product</h2>
            <p class="enquiry-dialog__product">{{ $product->name }}</p>

            @if (session('enquiry_status'))
                <p class="form-alert form-alert--success" role="status">{{ session('enquiry_status') }}</p>
            @else
                @if ($errors->any())
                    <p class="form-alert form-alert--error" role="alert">Please check the highlighted fields.</p>
                @endif

                <form class="contact-form" method="POST" action="{{ route('enquiries.store') }}" novalidate>
                    @csrf
                    <input type="hidden" name="product" value="{{ $product->slug }}">

                    {{-- Honeypot: hidden from people, filled in by spam bots. --}}
                    <div class="contact-form__trap" aria-hidden="true">
                        <label for="enquiry-website">Website</label>
                        <input type="text" id="enquiry-website" name="{{ SubmitProductEnquiryRequest::HONEYPOT_FIELD }}" tabindex="-1" autocomplete="off">
                    </div>

                    @foreach ([
                        ['name' => 'name', 'label' => 'Your Name', 'icon' => 'user', 'type' => 'text', 'required' => true, 'autocomplete' => 'name', 'max' => 100],
                        ['name' => 'phone', 'label' => 'Phone Number', 'icon' => 'phone', 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel', 'max' => 30],
                        ['name' => 'email', 'label' => 'Email Address', 'icon' => 'mail', 'type' => 'email', 'required' => false, 'autocomplete' => 'email', 'max' => 191],
                        ['name' => 'company', 'label' => 'Company', 'icon' => 'user', 'type' => 'text', 'required' => false, 'autocomplete' => 'organization', 'max' => 150],
                    ] as $field)
                        <div @class(['contact-field', 'has-error' => $errors->has($field['name'])])>
                            <label class="visually-hidden" for="enquiry-{{ $field['name'] }}">{{ $field['label'] }}{{ $field['required'] ? ' (required)' : '' }}</label>
                            <x-site.icon :name="$field['icon']" class="contact-field__icon" />
                            <input class="contact-field__input" type="{{ $field['type'] }}" id="enquiry-{{ $field['name'] }}" name="{{ $field['name'] }}" value="{{ old($field['name']) }}" placeholder="{{ $field['label'] }}{{ $field['required'] ? '*' : '' }}" maxlength="{{ $field['max'] }}" autocomplete="{{ $field['autocomplete'] }}" @required($field['required']) @error($field['name']) aria-invalid="true" aria-describedby="enquiry-{{ $field['name'] }}-error" @enderror>
                            @error($field['name'])<p class="contact-field__error" id="enquiry-{{ $field['name'] }}-error">{{ $message }}</p>@enderror
                        </div>
                    @endforeach

                    <div @class(['contact-field', 'contact-field--message', 'has-error' => $errors->has('message')])>
                        <label class="visually-hidden" for="enquiry-message">Your requirement</label>
                        <x-site.icon name="pencil" class="contact-field__icon" />
                        <textarea class="contact-field__input" id="enquiry-message" name="message" rows="3" placeholder="Your requirement (size, quantity, pipeline details)" maxlength="3000" @error('message') aria-invalid="true" aria-describedby="enquiry-message-error" @enderror>{{ old('message') }}</textarea>
                        @error('message')<p class="contact-field__error" id="enquiry-message-error">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn btn--accent contact-form__submit">
                        <x-site.icon name="send" />
                        Send Enquiry
                    </button>
                </form>
            @endif
        </div>
    </dialog>
</x-site.layout>
