<?php

declare(strict_types=1);

namespace Tests\Feature\Site;

use App\Enums\ClientsPageSection;
use App\Models\Admin;
use App\Models\Client;
use App\Services\PageSectionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

final class ClientsPageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_clients_page_lists_every_active_logo(): void
    {
        Client::factory()->count(Client::HOME_LIMIT + 2)->sequence(fn ($s) => ['name' => 'Client '.$s->index, 'sort_order' => $s->index])->create();
        Client::factory()->create(['name' => 'Hidden Client', 'is_active' => false]);

        $html = $this->get(route('clients'))
            ->assertOk()
            ->assertSee('<h1 class="page-banner__title" id="page-title">Our Clients</h1>', false)
            ->assertDontSee('alt="Hidden Client"', false)
            ->getContent();

        $this->assertSame(Client::HOME_LIMIT + 2, substr_count($html, 'class="client-logo__image"'));
    }

    public function test_home_and_about_show_only_the_first_logos_and_link_to_the_clients_page(): void
    {
        Client::factory()->count(Client::HOME_LIMIT + 1)->sequence(fn ($s) => ['name' => 'Client '.$s->index, 'sort_order' => $s->index])->create();

        foreach ([route('home'), route('about')] as $url) {
            $html = $this->get($url)
                ->assertOk()
                ->assertSee('Trusted By Leading Companies')
                ->assertSee('href="'.route('clients').'"', false)
                ->assertDontSee('alt="Client '.Client::HOME_LIMIT.'"', false)
                ->getContent();

            $this->assertSame(Client::HOME_LIMIT, substr_count($html, 'class="client-logo__image"'));
        }
    }

    public function test_view_all_button_is_hidden_when_every_logo_already_fits(): void
    {
        Client::factory()->count(2)->create();

        $this->get(route('home'))->assertOk()->assertDontSee('View All Clients');
    }

    public function test_clients_are_in_the_default_menu(): void
    {
        $this->get(route('home'))->assertSee('href="'.url('/clients').'"', false);
    }

    public function test_admin_can_edit_the_clients_page_banner_and_guests_cannot(): void
    {
        $this->get(route('admin.clients-page.edit'))->assertRedirect(route('admin.login'));
        $this->put(route('admin.clients-page.update'), [])->assertRedirect(route('admin.login'));

        $this->actingAs(Admin::factory()->create())
            ->put(route('admin.clients-page.update'), ['banner' => ['eyebrow' => 'Partners', 'title' => 'Who We Work With']])
            ->assertRedirect(route('admin.clients-page.edit'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Who We Work With', app(PageSectionService::class)->section(ClientsPageSection::Banner)['title']);
        $this->get(route('clients'))->assertSee('Who We Work With');
    }
}
