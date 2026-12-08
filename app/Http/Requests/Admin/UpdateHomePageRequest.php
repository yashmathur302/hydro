<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Enums\FeatureIcon;
use App\Enums\HomeSection;
use App\Http\Requests\Admin\Concerns\CleansRepeatedRows;
use App\Http\Requests\Admin\Concerns\HandlesPageSectionImages;
use App\Support\SiteLink;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validates the home page editor. Text fields arrive as section[field]
 * (e.g. hero[heading]); images as <section>_<slot> (e.g. hero_background_image).
 */
final class UpdateHomePageRequest extends FormRequest
{
    use CleansRepeatedRows;
    use HandlesPageSectionImages;

    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        $link = ['nullable', 'string', 'max:255', 'regex:'.SiteLink::PATTERN];

        $rules = [
            'hero.eyebrow' => ['nullable', 'string', 'max:80'],
            'hero.heading' => ['required', 'string', 'max:120'],
            'hero.text' => ['nullable', 'string', 'max:400'],
            'hero.button_label' => ['nullable', 'string', 'max:40'],
            'hero.button_url' => $link,

            'about.eyebrow' => ['nullable', 'string', 'max:80'],
            'about.heading' => ['required', 'string', 'max:120'],
            'about.intro' => ['nullable', 'string', 'max:600'],
            'about.subheading' => ['nullable', 'string', 'max:160'],
            'about.points' => ['nullable', 'array', 'max:'.HomeSection::MAX_ABOUT_POINTS],
            'about.points.*' => ['nullable', 'string', 'max:120'],
            'about.button_label' => ['nullable', 'string', 'max:40'],
            'about.button_url' => $link,

            'industries.eyebrow' => ['nullable', 'string', 'max:80'],
            'industries.heading' => ['required', 'string', 'max:120'],

            'stats.word' => ['nullable', 'string', 'max:100'],
            'stats.subtitle' => ['nullable', 'string', 'max:160'],
            'stats.items' => ['nullable', 'array', 'max:'.HomeSection::STAT_COUNT],
            'stats.items.*.value' => ['nullable', 'string', 'max:12', 'required_with:stats.items.*.label'],
            'stats.items.*.label' => ['nullable', 'string', 'max:60'],

            'why_us.eyebrow' => ['nullable', 'string', 'max:80'],
            'why_us.heading' => ['required', 'string', 'max:120'],
            'why_us.items' => ['nullable', 'array', 'max:'.HomeSection::MAX_WHY_ITEMS],
            'why_us.items.*.icon' => ['nullable', Rule::enum(FeatureIcon::class)],
            'why_us.items.*.title' => ['nullable', 'string', 'max:60'],

            'products.eyebrow' => ['nullable', 'string', 'max:80'],
            'products.heading' => ['required', 'string', 'max:120'],
            'products.link_label' => ['nullable', 'string', 'max:40'],

            'services.eyebrow' => ['nullable', 'string', 'max:80'],
            'services.heading' => ['required', 'string', 'max:120'],
            'services.items' => ['nullable', 'array', 'max:'.HomeSection::MAX_SERVICE_ITEMS],
            'services.items.*.icon' => ['nullable', Rule::enum(FeatureIcon::class)],
            'services.items.*.title' => ['nullable', 'string', 'max:80'],
            'services.items.*.text' => ['nullable', 'string', 'max:200'],

            'certificates.eyebrow' => ['nullable', 'string', 'max:80'],
            'certificates.heading' => ['required', 'string', 'max:120'],
            'certificates.link_label' => ['nullable', 'string', 'max:40'],

            'clients.eyebrow' => ['nullable', 'string', 'max:80'],
            'clients.heading' => ['required', 'string', 'max:120'],
            'clients.link_label' => ['nullable', 'string', 'max:40'],
        ];

        $rules += $this->imageRules(HomeSection::cases());

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'hero.button_url.regex' => 'Use a page path such as /products, a full https:// link, or # for now.',
            'about.button_url.regex' => 'Use a page path such as /about-us, a full https:// link, or # for now.',
            'stats.items.*.value.required_with' => 'Enter the number for this counter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'hero.heading' => 'banner heading',
            'about.heading' => 'about heading',
            'products.heading' => 'products heading',
            'services.heading' => 'services heading',
            'industries.heading' => 'industries heading',
            'why_us.heading' => 'why choose us heading',
            'certificates.heading' => 'certificates heading',
            'clients.heading' => 'clients heading',
        ];
    }

    /**
     * Validated text fields of one section; empty list items are dropped.
     *
     * @return array<string, string|list<string>|null>
     */
    public function textFor(HomeSection $section): array
    {
        $text = $this->validated($section->value, []);

        if ($section === HomeSection::About) {
            $text['points'] = array_values(array_filter(
                $text['points'] ?? [],
                static fn ($point): bool => is_string($point) && trim($point) !== '',
            ));
        }

        if ($section === HomeSection::Stats) {
            $text['items'] = $this->filledRows($text['items'] ?? [], 'value', ['value', 'label']);
        }

        if ($section === HomeSection::WhyUs) {
            $text['items'] = $this->filledRows($text['items'] ?? [], 'title', ['icon', 'title']);
        }

        if ($section === HomeSection::Services) {
            $text['items'] = $this->filledRows($text['items'] ?? [], 'title', ['icon', 'title', 'text']);
        }

        return $text;
    }
}
