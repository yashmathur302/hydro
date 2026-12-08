<?php

declare(strict_types=1);

namespace App\Enums;

use App\Contracts\EditablePageSection;

/**
 * Editable sections of the home page: their text fields, default content and
 * image slots. Defaults are shown until the admin saves the section.
 */
enum HomeSection: string implements EditablePageSection
{
    case Hero = 'hero';
    case About = 'about';
    case Products = 'products';
    case Services = 'services';
    case Industries = 'industries';
    case Stats = 'stats';
    case WhyUs = 'why_us';
    case Certificates = 'certificates';
    case Clients = 'clients';

    public const MAX_ABOUT_POINTS = 5;

    public const STAT_COUNT = 4;

    public const MAX_WHY_ITEMS = 6;

    public const MAX_SERVICE_ITEMS = 9;

    public function page(): string
    {
        return 'home';
    }

    public function label(): string
    {
        return match ($this) {
            self::Hero => 'Banner',
            self::About => 'About us',
            self::Products => 'Products',
            self::Services => 'Services',
            self::Industries => 'Industries',
            self::Stats => 'Counters',
            self::WhyUs => 'Why choose us',
            self::Certificates => 'Certificates',
            self::Clients => 'Clients',
        };
    }

    /**
     * Default text content.
     *
     * @return array<string, string|list<string>|list<array<string, string>>>
     */
    public function defaults(): array
    {
        return match ($this) {
            self::Hero => [
                'eyebrow' => 'Pipeline Pigging Solutions',
                'heading' => 'Precision Pigging & Gauging Equipment',
                'text' => 'We design and manufacture gauging pigs, brush pigs and pipeline cleaning equipment that keep pipelines clean, safe and running at full capacity.',
                'button_label' => 'All Products',
                'button_url' => '/products',
            ],
            self::About => [
                'eyebrow' => 'Trusted Pipeline Partner',
                'heading' => 'Pigging Products Built To Perform In Every Pipeline',
                'intro' => 'We manufacture pigging and gauging equipment for oil, gas and water pipelines, engineered for reliable cleaning, inspection and commissioning.',
                'subheading' => 'Serving Pipeline Projects Across Industries And Regions.',
                'points' => [
                    'Gauging, Brush And Cleaning Pigs For Every Line Size',
                    'Built To Project Specifications And Standards',
                    'Quick Support From Enquiry To Delivery',
                ],
                'button_label' => 'Know More',
                'button_url' => '/about-us',
            ],
            self::Products => [
                'eyebrow' => 'Our Products',
                'heading' => 'Pigging Equipment For Every Pipeline',
                'link_label' => 'View All Products',
            ],
            self::Services => [
                'eyebrow' => 'Our Services',
                'heading' => 'Pipeline Testing, Pigging And Commissioning Services',
                'items' => [
                    ['icon' => 'hydro-test', 'title' => 'All Type Hydro Testing With Swabbing', 'text' => 'Hydrostatic testing of pipelines with swabbing to clean the line and remove water after the test.'],
                    ['icon' => 'pigging', 'title' => 'Pigging Services', 'text' => 'Cleaning, gauging and dewatering runs with the right pig for every line size and condition.'],
                    ['icon' => 'vacuum-drying', 'title' => 'Vacuum Drying Services', 'text' => 'Drying pipelines under vacuum to remove remaining moisture before they go into service.'],
                    ['icon' => 'nitrogen', 'title' => 'N2 Purging & Commissioning Services', 'text' => 'Nitrogen purging and inerting to make pipelines safe and ready for commissioning.'],
                    ['icon' => 'pneumatic', 'title' => 'Pneumatic Testing', 'text' => 'Pressure testing with air or nitrogen where water cannot be used in the line.'],
                    ['icon' => 'leak-test', 'title' => 'Leak Testing', 'text' => 'Finding and confirming leaks in pipelines and joints before commissioning.'],
                ],
            ],
            self::Industries => [
                'eyebrow' => 'Industries We Serve',
                'heading' => 'Pigging Solutions For The Industries We Serve',
            ],
            self::Stats => [
                'word' => 'Hydro',
                'subtitle' => 'Pigging equipment that goes beyond the benchmark',
                'items' => [
                    ['value' => '25+', 'label' => 'Years of experience'],
                    ['value' => '500+', 'label' => 'Projects delivered'],
                    ['value' => '20+', 'label' => 'Product types'],
                    ['value' => '98%', 'label' => 'Client satisfaction'],
                ],
            ],
            self::WhyUs => [
                'eyebrow' => 'Why Choose Us',
                'heading' => 'Why Industries Trust Our Pigging Solutions',
                'items' => [
                    ['icon' => 'quality', 'title' => 'Precision Engineered Products'],
                    ['icon' => 'custom', 'title' => 'Custom Sizes And Designs'],
                    ['icon' => 'certificate', 'title' => 'Tested And Certified'],
                    ['icon' => 'delivery', 'title' => 'On-Time Delivery'],
                    ['icon' => 'support', 'title' => 'Expert Technical Support'],
                ],
            ],
            self::Certificates => [
                'eyebrow' => 'Quality You Can Verify',
                'heading' => 'Certified To Recognised Standards',
                'link_label' => 'View All Certificates',
            ],
            self::Clients => [
                'eyebrow' => 'Our Clients',
                'heading' => 'Trusted By Leading Companies',
                'link_label' => 'View All Clients',
            ],
        };
    }

    /**
     * Image slots with the maximum stored width in pixels.
     *
     * @return array<string, int>
     */
    public function imageSlots(): array
    {
        return match ($this) {
            self::Hero => [
                'background_image' => 1920,
            ],
            self::About => [
                'image_main' => 900,
                'image_top' => 600,
                'image_bottom' => 700,
                'decoration_image' => 700,
            ],
            self::Products, self::Services, self::Industries, self::WhyUs, self::Certificates, self::Clients => [],
            self::Stats => [
                'word_image' => 1600,
            ],
        };
    }
}
