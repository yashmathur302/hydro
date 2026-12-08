@php($isEdit = $service->exists)

<x-admin.layout :title="$isEdit ? 'Edit service' : 'Add service'">
    <x-slot:header>
        <x-admin.page-header :title="$isEdit ? $service->name : 'Add service'">
            <x-admin.button :href="route('admin.services.index')" variant="secondary">Back to services</x-admin.button>
        </x-admin.page-header>
    </x-slot:header>

    <form method="POST" action="{{ $isEdit ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data" class="editor-layout" novalidate>
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="editor-layout__main">
            <x-admin.error-summary />

            <x-admin.card title="Details">
                <div class="form-stack">
                    <x-admin.form.input name="name" label="Service name" :value="$service->name" required maxlength="100" />
                    <x-admin.form.textarea name="description" label="Short text" :value="$service->description" maxlength="300" counter rows="3" hint="One or two short lines under the title." />
                    <x-admin.form.image-upload name="image" label="Photo" :current-url="$service->imageUrl()" accept="image/jpeg,image/png,image/webp" remove-name="remove_image" hint="Landscape photo of this service on site, about 900 × 600 px. Converted to WebP automatically." />
                </div>
            </x-admin.card>
        </div>

        <aside class="editor-layout__side">
            <x-admin.card title="Publishing">
                <div class="form-stack">
                    <x-admin.form.toggle name="is_active" label="Show on website" :checked="$service->is_active" />
                    <x-admin.form.input name="sort_order" type="number" label="Sort order" :value="$service->sort_order ?? 0" min="0" max="100000" hint="Lower numbers appear first." />
                </div>
                <x-slot:footer>
                    <x-admin.button type="submit" icon="check" block>{{ $isEdit ? 'Save service' : 'Add service' }}</x-admin.button>
                </x-slot:footer>
            </x-admin.card>
        </aside>
    </form>
</x-admin.layout>
