{{-- Clients (home and About Us): the first few logos and a link to the Clients page. Hidden when there are none. --}}
@if ($clients->isNotEmpty())
    <section class="clients section home-band" aria-labelledby="clients-heading">
        <div class="container">
            <header class="section-head section-head--center">
                @if ($clientsSection['eyebrow'])
                    <p class="eyebrow"><x-site.icon name="bolt" />{{ $clientsSection['eyebrow'] }}</p>
                @endif
                <h2 class="section-title" id="clients-heading">{{ $clientsSection['heading'] }}</h2>
            </header>

            <ul class="client-grid">
                @foreach ($clients as $client)
                    <li><x-site.client-logo :client="$client" /></li>
                @endforeach
            </ul>

            @if ($clientsSection['link_label'] && $hasMoreClients)
                <p class="clients__more">
                    <a class="btn btn--accent" href="{{ route('clients') }}">{{ $clientsSection['link_label'] }}</a>
                </p>
            @endif
        </div>
    </section>
@endif
