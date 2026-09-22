<?php

namespace Modules\CatalogDelivery\Services;

use Illuminate\Http\Request;
use Modules\CatalogDelivery\Models\Product;

class ProductVariantService
{
    /**
     * Replace a product's variants from the chip selector inputs.
     *
     * Expects variant_colors / variant_sizes as a JSON array string
     * (e.g. '["Red","Blue"]') and an optional variant_stock integer.
     * No-op when the request carries no variant fields, so clients that
     * predate the selector keep working unchanged.
     */
    public static function sync(Product $product, Request $request): void
    {
        if (!$request->has('variant_colors') && !$request->has('variant_sizes')) {
            return;
        }

        $colors = self::parse($request->input('variant_colors'));
        $sizes = self::parse($request->input('variant_sizes'));
        $stock = max(0, (int) $request->input('variant_stock', 0));

        $product->variants()->delete();

        foreach ($colors ?: [null] as $color) {
            foreach ($sizes ?: [null] as $size) {
                if ($color === null && $size === null) {
                    continue;
                }

                $product->variants()->create([
                    'color' => $color !== null ? mb_substr($color, 0, 50) : null,
                    'size' => $size !== null ? mb_substr($size, 0, 20) : null,
                    'stock' => $stock,
                ]);
            }
        }
    }

    /**
     * Accept either a JSON array string ('["Red","Blue"]') or a plain
     * array of values, and return a clean list of non-empty strings.
     */
    private static function parse(mixed $value): array
    {
        if (is_string($value)) {
            $value = json_decode($value, true) ?: [];
        }

        if (!is_array($value)) {
            return [];
        }

        $items = [];

        foreach ($value as $item) {
            if (is_string($item)) {
                $decoded = json_decode($item, true);
                if (is_array($decoded)) {
                    $item = $decoded;
                }
            }

            foreach ((array) $item as $entry) {
                if (is_string($entry) && trim($entry) !== '') {
                    $items[] = trim($entry);
                }
            }
        }

        return array_values(array_unique($items));
    }
}
