{{-- One client logo on a white tile; links to the client's website when one is set. --}}
@props(['client'])

<div {{ $attributes->class('client-logo') }}>
    @if ($client->website_url)
        <a class="client-logo__link" href="{{ $client->website_url }}" @unless (\App\Support\SiteLink::isPlaceholder($client->website_url)) target="_blank" rel="noopener noreferrer nofollow" @endunless>
            <img class="client-logo__image" src="{{ $client->logoUrl() }}" alt="{{ $client->name }}" loading="lazy" decoding="async">
        </a>
    @else
        <img class="client-logo__image" src="{{ $client->logoUrl() }}" alt="{{ $client->name }}" loading="lazy" decoding="async">
    @endif
</div>
