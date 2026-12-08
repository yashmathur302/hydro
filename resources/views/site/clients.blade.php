{{-- Clients page: banner and every active client logo. --}}
<x-site.layout :seo="$seo">
    <x-site.page-banner :title="$banner['title']" :eyebrow="$banner['eyebrow']" :image-url="$banner['background_image_url']" />

    <section class="clients clients--page section" aria-label="All clients">
        <div class="container">
            @if ($clients->isEmpty())
                <p class="clients__empty">Our client list will be published here soon.</p>
            @else
                <ul class="client-grid">
                    @foreach ($clients as $client)
                        <li><x-site.client-logo :client="$client" /></li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>
</x-site.layout>
