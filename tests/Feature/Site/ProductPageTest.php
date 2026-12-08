<?php

declare(strict_types=1);

namespace Tests\Feature\Site;

use App\Http\Controllers\Site\ProductController;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class ProductPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_page_shows_summary_description_specifications_and_share_links(): void
    {
        $product = Product::factory()->create([
            'name' => 'Gauging Pig',
            'slug' => 'gauging-pig',
            'short_description' => 'Proves the bore is clear.',
            'description' => "Intro text.\n\n## Key Features\n\n- Calibrated plate",
            'meta_title' => 'Gauging Pig For Pipelines',
        ]);
        $product->specifications()->create(['label' => 'Body', 'value' => 'Steel mandrel', 'sort_order' => 1]);

        $this->get(route('products.show', 'gauging-pig'))
            ->assertOk()
            ->assertSee('<h1 class="product-summary__title" id="product-title">Gauging Pig</h1>', false)
            ->assertSee('Proves the bore is clear.')
            ->assertSee('<h2>Key Features</h2>', false)
            ->assertSee('<th scope="row">Body</th>', false)
            ->assertSee('Steel mandrel')
            ->assertSee('<title>Gauging Pig For Pipelines', false)
            ->assertSee('https://www.facebook.com/sharer/sharer.php?u='.urlencode(route('products.show', 'gauging-pig')), false)
            ->assertSee('https://wa.me/?text=', false)
            ->assertSee('name="product" value="gauging-pig"', false)
            ->assertSee($product->category->name);
    }

    public function test_hidden_products_and_products_in_hidden_categories_return_404(): void
    {
        Product::factory()->inactive()->create(['slug' => 'hidden-pig']);
        Product::factory()->for(ProductCategory::factory()->create(['is_active' => false]), 'category')->create(['slug' => 'orphan-pig']);

        $this->get('/products/hidden-pig')->assertNotFound();
        $this->get('/products/orphan-pig')->assertNotFound();
        $this->get('/products/does-not-exist')->assertNotFound();
        $this->get('/products/'.urlencode("x' OR 1=1"))->assertNotFound();
    }

    public function test_description_html_is_escaped(): void
    {
        Product::factory()->create(['slug' => 'safe-pig', 'description' => "<script>alert(1)</script>\n\n[bad](javascript:alert(1))"]);

        $this->get('/products/safe-pig')
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('href="javascript:', false);
    }

    public function test_related_products_prefer_the_same_category_and_exclude_the_product_itself(): void
    {
        $foam = ProductCategory::factory()->create();
        $other = ProductCategory::factory()->create();
        $product = Product::factory()->for($foam, 'category')->create(['name' => 'Main Foam Pig', 'slug' => 'main-foam-pig']);
        Product::factory()->for($other, 'category')->count(3)->sequence(fn ($s) => ['name' => 'Other Pig '.$s->index, 'sort_order' => $s->index])->create();
        Product::factory()->for($foam, 'category')->create(['name' => 'Sibling Foam Pig', 'sort_order' => 50]);
        Product::factory()->for($foam, 'category')->inactive()->create(['name' => 'Hidden Sibling']);

        $html = $this->get($product->url())->assertOk()->getContent();
        $related = substr($html, (int) strpos($html, 'related-heading'));
        $related = substr($related, 0, (int) strpos($related, '</section>'));

        $this->assertSame(ProductController::RELATED_LIMIT, substr_count($related, 'class="product-card__name"'));
        $this->assertLessThan(strpos($related, 'Other Pig 0'), strpos($related, 'Sibling Foam Pig'));
        $this->assertStringNotContainsString('Main Foam Pig', $related);
        $this->assertStringNotContainsString('Hidden Sibling', $related);
    }

    public function test_product_cards_link_to_their_pages(): void
    {
        $product = Product::factory()->create(['slug' => 'foam-pig']);

        $this->get(route('products.index'))->assertSee('href="'.$product->url().'"', false);
        $this->get(route('home'))->assertSee('href="'.$product->url().'"', false);
    }

    public function test_enquiry_from_the_product_page_is_saved_and_the_dialog_shows_the_result(): void
    {
        $product = Product::factory()->create(['slug' => 'foam-pig']);

        $this->from($product->url())
            ->post(route('enquiries.store'), ['product' => 'foam-pig', 'name' => 'Buyer', 'phone' => '+91 98765 43210'])
            ->assertRedirect($product->url());

        $this->assertSame($product->id, Enquiry::query()->sole()->product_id);

        $this->get($product->url())
            ->assertSee('data-open-on-load', false)
            ->assertSee('Your enquiry has been sent');
    }

    public function test_invalid_enquiry_reopens_the_dialog_with_errors(): void
    {
        $product = Product::factory()->create(['slug' => 'foam-pig']);

        $this->from($product->url())
            ->post(route('enquiries.store'), ['product' => 'foam-pig', 'name' => '', 'phone' => 'abc'])
            ->assertRedirect($product->url())
            ->assertSessionHasErrors(['name', 'phone']);

        $this->get($product->url())
            ->assertSee('data-open-on-load', false)
            ->assertSee('Please check the highlighted fields.');
        $this->assertDatabaseCount('enquiries', 0);
    }
}
