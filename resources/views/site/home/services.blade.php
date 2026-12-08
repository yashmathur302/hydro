{{-- Services: centred heading and photo cards (Admin › Services). --}}
@if ($services->isNotEmpty())
    <section class="services section home-band" aria-labelledby="services-heading">
        <div class="container">
            <header class="section-head section-head--center">
                @if ($servicesSection['eyebrow'])
                    <p class="eyebrow"><x-site.icon name="bolt" />{{ $servicesSection['eyebrow'] }}</p>
                @endif
                <h2 class="section-title" id="services-heading">{{ $servicesSection['heading'] }}</h2>
            </header>

            <ol class="service-grid">
                @foreach ($services as $service)
                    <li class="service-card">
                        <div @class(['service-card__media', 'service-card__media--empty' => ! $service->image_path])>
                            @if ($imageUrl = $service->imageUrl())
                                <img class="service-card__image" src="{{ $imageUrl }}" alt="" width="900" height="600" loading="lazy" decoding="async">
                            @endif
                            <span class="service-card__number" aria-hidden="true">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="service-card__body">
                            <h3 class="service-card__title">{{ $service->name }}</h3>
                            @if (filled($service->description))
                                <p class="service-card__text">{{ $service->description }}</p>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>
@endif
