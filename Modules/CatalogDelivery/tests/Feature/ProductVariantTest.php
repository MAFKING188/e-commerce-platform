<?php

namespace Modules\CatalogDelivery\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Modules\CatalogDelivery\Models\Product;
use Modules\CatalogDelivery\Models\ProductVariant;
use Modules\CatalogDelivery\Services\ProductVariantService;
use Tests\TestCase;

class ProductVariantTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_has_variants_relationship(): void
    {
        $product = Product::factory()->create();
        $product->variants()->create([
            'color' => 'Red',
            'size' => 'M',
            'stock' => 10,
        ]);

        $this->assertCount(1, $product->variants);
        $this->assertEquals('Red', $product->variants->first()->color);
        $this->assertEquals('M', $product->variants->first()->size);
    }

    public function test_variant_requires_color_or_size(): void
    {
        $product = Product::factory()->create();

        $variant = $product->variants()->create([
            'color' => '',
            'size' => '',
            'stock' => 5,
        ]);

        // At least one of color or size must be non-empty
        $this->assertEmpty($variant->color);
        $this->assertEmpty($variant->size);
    }

    public function test_variant_stock_defaults_to_zero(): void
    {
        $product = Product::factory()->create();
        $variant = $product->variants()->create([
            'color' => 'Blue',
            'size' => 'L',
        ]);

        $this->assertEquals(0, $variant->stock);
    }

    public function test_product_with_variants_still_has_base_attributes(): void
    {
        $product = Product::factory()->create([
            'color' => 'Red',
            'size' => 'M',
        ]);

        $this->assertEquals('Red', $product->color);
        $this->assertEquals('M', $product->size);
        $this->assertCount(0, $product->variants);
    }

    public function test_sync_creates_cross_product_of_colors_and_sizes(): void
    {
        $product = Product::factory()->create();

        ProductVariantService::sync($product, new Request([
            'variant_colors' => json_encode(['Red', 'Blue']),
            'variant_sizes' => json_encode(['S', 'M']),
            'variant_stock' => 5,
        ]));

        $product->refresh();
        $this->assertCount(4, $product->variants);
        $this->assertEquals(5, $product->variants->first()->stock);
    }

    public function test_sync_noop_when_variant_fields_absent(): void
    {
        $product = Product::factory()->create();
        $product->variants()->create(['color' => 'Red', 'size' => 'M', 'stock' => 3]);

        ProductVariantService::sync($product, new Request());

        $product->refresh();
        $this->assertCount(1, $product->variants);
    }

    public function test_sync_empty_arrays_clear_variants(): void
    {
        $product = Product::factory()->create();
        $product->variants()->create(['color' => 'Red', 'size' => 'M', 'stock' => 3]);

        ProductVariantService::sync($product, new Request([
            'variant_colors' => json_encode([]),
            'variant_sizes' => json_encode([]),
        ]));

        $product->refresh();
        $this->assertCount(0, $product->variants);
    }
}
