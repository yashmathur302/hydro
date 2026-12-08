{{-- Services: centred heading and numbered service cards. --}}
@if (($services['items'] ?? []) !== [])
    <section class="services section home-band" aria-labelledby="services-heading">
        <div class="container">
            <header class="section-head section-head--center">
                @if ($services['eyebrow'])
                    <p class="eyebrow"><x-site.icon name="bolt" />{{ $services['eyebrow'] }}</p>
                @endif
                <h2 class="section-title" id="services-heading">{{ $services['heading'] }}</h2>
            </header>

            <ol class="service-grid">
                @foreach ($services['items'] as $item)
                    <li class="service-card">
                        <div class="service-card__top">
                            @if (\App\Enums\FeatureIcon::tryFrom($item['icon'] ?? ''))
                                <span class="service-card__icon-box">
                                    <x-site.feature-icon :name="$item['icon']" class="service-card__icon" />
                                </span>
                            @endif
                            <span class="service-card__number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <h3 class="service-card__title">{{ $item['title'] }}</h3>
                        @if (filled($item['text'] ?? null))
                            <p class="service-card__text">{{ $item['text'] }}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
