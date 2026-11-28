<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Enums\ClientsPageSection;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Services\PageSectionService;
use App\Support\Seo\SeoMetaFactory;
use Illuminate\View\View;

final class ClientsController extends Controller
{
    public function __invoke(SeoMetaFactory $seo, PageSectionService $pageSections): View
    {
        $banner = $pageSections->section(ClientsPageSection::Banner);

        return view('site.clients', [
            'seo' => $seo->make(title: $banner['title'], imageUrl: $banner['background_image_url']),
            'banner' => $banner,
            'clients' => Client::query()->active()->ordered()->get(),
        ]);
    }
}
