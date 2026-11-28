<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Enums\ClientsPageSection;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateClientsPageRequest;
use App\Services\PageSectionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

final class ClientsPageController extends Controller
{
    public function edit(PageSectionService $pageSections): View
    {
        return view('admin.clients-page.edit', [
            'banner' => $pageSections->section(ClientsPageSection::Banner),
        ]);
    }

    public function update(UpdateClientsPageRequest $request, PageSectionService $pageSections): RedirectResponse
    {
        foreach (ClientsPageSection::cases() as $section) {
            $pageSections->save(
                $section,
                $request->textFor($section),
                $request->uploadsFor($section),
                $request->removalsFor($section),
            );
        }

        return redirect()->route('admin.clients-page.edit')->with('status', 'Clients page banner saved.');
    }
}
