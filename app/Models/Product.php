<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'brand', 'category', 'price', 'compare_at_price', 'stock', 'sizes', 'description', 'image', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    public function sizeStocks(): HasMany
    {
        return $this->hasMany(ProductSize::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function stockAlerts(): HasMany
    {
        return $this->hasMany(StockAlert::class);
    }

    public function homeSlides(): HasMany
    {
        return $this->hasMany(HomeSlide::class);
    }

    public function isDiscounted(): bool
    {
        return $this->compare_at_price !== null && (float) $this->compare_at_price > (float) $this->price;
    }

    public function discountPercentage(): int
    {
        if (! $this->isDiscounted()) {
            return 0;
        }

        return (int) round((1 - (float) $this->price / (float) $this->compare_at_price) * 100);
    }

    public function imageUrl(): string
    {
        if ($this->image === null || $this->image === '') {
            return asset('assets/images/single-product-01.jpg');
        }

        return str_starts_with($this->image, 'assets/')
            ? asset($this->image)
            : asset('storage/'.$this->image);
    }

    /**
     * @return array<int, array{size: string, stock: int}>
     */
    public function sizeStockOptions(): array
    {
        $this->loadMissing('sizeStocks');

        if ($this->sizeStocks->isNotEmpty()) {
            return $this->sizeStocks
                ->map(fn (ProductSize $sizeStock): array => ['size' => $sizeStock->size, 'stock' => $sizeStock->stock])
                ->all();
        }

        return array_map(
            fn (string $size, int $index): array => ['size' => $size, 'stock' => $index === 0 ? $this->stock : 0],
            $this->sizes ?? [],
            array_keys($this->sizes ?? []),
        );
    }

    public function availableStockForSize(string $size): int
    {
        foreach ($this->sizeStockOptions() as $sizeStock) {
            if ($sizeStock['size'] === $size) {
                return $sizeStock['stock'];
            }
        }

        return 0;
    }

    public function ensureSizeStocksExist(): void
    {
        if ($this->sizeStocks()->exists()) {
            return;
        }

        $sizeStocks = $this->sizeStockOptions();

        if ($sizeStocks === []) {
            return;
        }

        $this->sizeStocks()->createMany($sizeStocks);
        $this->load('sizeStocks');
    }

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'stock' => 'integer',
            'sizes' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
