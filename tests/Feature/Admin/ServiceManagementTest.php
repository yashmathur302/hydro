<?php

declare(strict_types=1);

namespace Tests\Feature\Admin;

use App\Models\Admin;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class ServiceManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_the_six_starting_services_are_created_by_the_migration(): void
    {
        $this->assertSame([
            'All Type Hydro Testing With Swabbing',
            'Pigging Services',
            'Vacuum Drying Services',
            'N2 Purging & Commissioning Services',
            'Pneumatic Testing',
            'Leak Testing',
        ], Service::query()->ordered()->pluck('name')->all());
    }

    public function test_guests_cannot_manage_services(): void
    {
        $this->get(route('admin.services.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.services.store'), ['name' => 'X'])->assertRedirect(route('admin.login'));
    }

    public function test_services_list_and_forms_render(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin)->get(route('admin.services.index'))->assertOk()->assertSee('Pigging Services');
        $this->actingAs($admin)->get(route('admin.services.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.services.edit', Service::query()->first()))->assertOk();
    }

    public function test_service_can_be_created_with_a_photo(): void
    {
        $this->actingAs(Admin::factory()->create())
            ->post(route('admin.services.store'), [
                'name' => 'Caliper Pigging',
                'description' => 'Geometry inspection runs.',
                'is_active' => '1',
                'sort_order' => '70',
                'image' => UploadedFile::fake()->image('site.jpg', 2000, 1400),
            ])
            ->assertRedirect(route('admin.services.index'));

        $service = Service::query()->where('name', 'Caliper Pigging')->sole();
        $this->assertTrue($service->is_active);
        $this->assertStringEndsWith('.webp', $service->image_path);
        $this->assertSame(900, getimagesizefromstring(Storage::disk('public')->get($service->image_path))[0]);
    }

    public function test_name_is_required_and_text_is_limited(): void
    {
        $this->actingAs(Admin::factory()->create())
            ->post(route('admin.services.store'), ['name' => '', 'description' => str_repeat('a', 301)])
            ->assertSessionHasErrors(['name', 'description']);
    }

    public function test_replacing_and_deleting_remove_old_photos(): void
    {
        $admin = Admin::factory()->create();
        $service = Service::factory()->create();

        $this->actingAs($admin)->put(route('admin.services.update', $service), [
            'name' => $service->name, 'is_active' => '1', 'image' => UploadedFile::fake()->image('a.jpg'),
        ]);
        $first = $service->refresh()->image_path;

        $this->actingAs($admin)->put(route('admin.services.update', $service), [
            'name' => $service->name, 'is_active' => '1', 'image' => UploadedFile::fake()->image('b.jpg'),
        ]);
        $second = $service->refresh()->image_path;

        Storage::disk('public')->assertMissing($first);
        Storage::disk('public')->assertExists($second);

        $this->actingAs($admin)->delete(route('admin.services.destroy', $service))->assertRedirect(route('admin.services.index'));

        Storage::disk('public')->assertMissing($second);
        $this->assertModelMissing($service);
    }
}
