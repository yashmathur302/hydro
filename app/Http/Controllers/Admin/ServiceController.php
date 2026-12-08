<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SaveServiceRequest;
use App\Models\Service;
use App\Services\Images\WebpImageProcessor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

final class ServiceController extends Controller
{
    private const IMAGE_DIRECTORY = 'services';

    private const IMAGE_MAX_WIDTH = 900;

    public function __construct(private readonly WebpImageProcessor $images) {}

    public function index(): View
    {
        return view('admin.services.index', ['services' => Service::query()->ordered()->get()]);
    }

    public function create(): View
    {
        return view('admin.services.form', [
            'service' => new Service(['is_active' => true, 'sort_order' => ((int) Service::query()->max('sort_order')) + 10]),
        ]);
    }

    public function store(SaveServiceRequest $request): RedirectResponse
    {
        $service = new Service($request->serviceAttributes());

        if ($image = $request->file('image')) {
            $service->image_path = $this->images->storeSingle($image, self::IMAGE_DIRECTORY, self::IMAGE_MAX_WIDTH);
        }

        $service->save();

        return redirect()->route('admin.services.index')->with('status', "Service \"{$service->name}\" added.");
    }

    public function edit(Service $service): View
    {
        return view('admin.services.form', ['service' => $service]);
    }

    public function update(SaveServiceRequest $request, Service $service): RedirectResponse
    {
        $previousImage = $service->image_path;
        $service->fill($request->serviceAttributes());

        if ($image = $request->file('image')) {
            $service->image_path = $this->images->storeSingle($image, self::IMAGE_DIRECTORY, self::IMAGE_MAX_WIDTH);
        } elseif ($request->boolean('remove_image')) {
            $service->image_path = null;
        }

        $service->save();

        if ($previousImage !== null && $previousImage !== $service->image_path) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()->route('admin.services.index')->with('status', "Service \"{$service->name}\" saved.");
    }

    public function destroy(Service $service): RedirectResponse
    {
        $service->delete();

        if ($service->image_path !== null) {
            Storage::disk('public')->delete($service->image_path);
        }

        return redirect()->route('admin.services.index')->with('status', "Service \"{$service->name}\" deleted.");
    }
}
