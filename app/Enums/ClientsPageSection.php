<?php

declare(strict_types=1);

namespace App\Enums;

use App\Contracts\EditablePageSection;

/**
 * Editable sections of the Clients page (the logos themselves are managed in
 * Admin > Clients).
 */
enum ClientsPageSection: string implements EditablePageSection
{
    case Banner = 'banner';

    public function page(): string
    {
        return 'clients';
    }

    public function label(): string
    {
        return match ($this) {
            self::Banner => 'Banner',
        };
    }

    /**
     * @return array<string, string>
     */
    public function defaults(): array
    {
        return match ($this) {
            self::Banner => [
                'eyebrow' => 'Trusted By Leading Companies',
                'title' => 'Our Clients',
            ],
        };
    }

    /**
     * @return array<string, int>
     */
    public function imageSlots(): array
    {
        return match ($this) {
            self::Banner => [
                'background_image' => 1920,
            ],
        };
    }
}
