<x-admin.layout title="Services">
    <x-slot:header>
        <x-admin.page-header title="Services" description="The services you offer, shown as photo cards on the home page. The heading above them is set in Home page › Services.">
            <x-admin.button :href="route('admin.services.create')" icon="plus">Add service</x-admin.button>
        </x-admin.page-header>
    </x-slot:header>

    <div class="card">
        @if ($services->isEmpty())
            <x-admin.empty-state icon="tools" title="No services yet" text="Add the services you offer, such as Hydro Testing or Pigging. The home page section stays hidden until at least one is active.">
                <x-admin.button :href="route('admin.services.create')" icon="plus">Add service</x-admin.button>
            </x-admin.empty-state>
        @else
            <div class="table-responsive-stack">
                <table class="table table-hover mb-0 data-table">
                    <thead>
                        <tr>
                            <th scope="col">Service</th>
                            <th scope="col">Status</th>
                            <th scope="col">Order</th>
                            <th scope="col"><span class="visually-hidden">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($services as $service)
                            <tr>
                                <td data-label="Service">
                                    <a class="item-cell" href="{{ route('admin.services.edit', $service) }}">
                                        <span class="item-cell__thumb">
                                            @if ($imageUrl = $service->imageUrl())
                                                <img src="{{ $imageUrl }}" alt="" loading="lazy">
                                            @else
                                                <x-admin.icon name="image" class="icon-20" />
                                            @endif
                                        </span>
                                        <span class="item-cell__text">
                                            <span class="item-cell__title">{{ $service->name }}</span>
                                            <span class="item-cell__meta">{{ $service->imageUrl() ? $service->description : 'No photo yet' }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td data-label="Status">
                                    @if ($service->is_active)
                                        <x-admin.badge variant="success">Active</x-admin.badge>
                                    @else
                                        <x-admin.badge>Hidden</x-admin.badge>
                                    @endif
                                </td>
                                <td data-label="Order">{{ $service->sort_order }}</td>
                                <td class="data-table__actions">
                                    <a class="btn btn-sm btn-icon btn-soft-primary" href="{{ route('admin.services.edit', $service) }}" title="Edit" aria-label="Edit {{ $service->name }}"><x-admin.icon name="edit" class="icon-18" /></a>
                                    <x-admin.delete-button :action="route('admin.services.destroy', $service)" confirm-title="Delete this service?" confirm="“{{ $service->name }}” will be removed from the website. This cannot be undone." label="Delete {{ $service->name }}" icon-only />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</x-admin.layout>
