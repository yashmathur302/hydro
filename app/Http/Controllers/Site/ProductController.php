<?php

declare(strict_types=1);

namespace App\Http\Controllers\Site;

use App\Enums\ProductsPageSection;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Services\PageSectionService;
use App\Support\Content\MarkdownRenderer;
use App\Support\Seo\SeoMetaFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

final class ProductController extends Controller
{
    public const RELATED_LIMIT = 4;

    /**
     * Products page: banner, heading and every active product of an active
     * category, ordered by category and then by product sort order.
     */
    public function index(SeoMetaFactory $seo, PageSectionService $pageSections): View
    {
        $banner = $pageSections->section(ProductsPageSection::Banner);

        $products = Product::query()
            ->published()
            ->with('primaryImage')
            ->orderBy(
                ProductCategory::query()
                    ->select('sort_order')
                    ->whereColumn('product_categories.id', 'products.product_category_id'),
            )
            ->ordered()
            ->get();

        return view('site.products.index', [
            'seo' => $seo->make(title: $banner['title'], imageUrl: $banner['background_image_url']),
            'banner' => $banner,
            'intro' => $pageSections->section(ProductsPageSection::Intro),
            'products' => $products,
        ]);
    }

    /**
     * One product: gallery, summary with share links, description,
     * specifications and related products. Hidden products (or products in a
     * hidden category) return 404, so they cannot be reached by guessing the URL.
     */
    public function show(
        string $slug,
        SeoMetaFactory $seo,
        PageSectionService $pageSections,
        MarkdownRenderer $markdown,
    ): View {
        $product = Product::query()
            ->published()
            ->where('slug', $slug)
            ->with(['category', 'images', 'specifications'])
            ->firstOrFail();

        $banner = $pageSections->section(ProductsPageSection::Banner);
        $mainImage = $product->images->first();

        return view('site.products.show', [
            'seo' => $seo->make(
                title: $product->meta_title ?: $product->name,
                description: $product->meta_description ?: $product->short_description,
                keywords: $product->meta_keywords,
                imageUrl: $mainImage?->url(),
                canonicalUrl: $product->url(),
            ),
            'banner' => $banner,
            'product' => $product,
            'description' => $markdown->render($product->description),
            'related' => $this->relatedProducts($product),
        ]);
    }

    /**
     * Up to RELATED_LIMIT other products: same category first, then others.
     *
     * @return Collection<int, Product>
     */
    private function relatedProducts(Product $product): Collection
    {
        return Product::query()
            ->published()
            ->whereKeyNot($product->getKey())
            ->with('primaryImage')
            ->orderByRaw('CASE WHEN product_category_id = ? THEN 0 ELSE 1 END', [$product->product_category_id])
            ->ordered()
            ->limit(self::RELATED_LIMIT)
            ->get();
    }
}
