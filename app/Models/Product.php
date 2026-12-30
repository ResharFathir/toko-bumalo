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

    /**
     * Only replace legacy demo images. Store uploads always take priority.
     *
     * @return array{file: string, model: string, source: string, reference: bool}|null
     */
    public function catalogPhoto(): ?array
    {
        if ($this->image && ! preg_match('~^assets/images/(men|women|kid|single-product)-\d+\.jpg$~', $this->image)) {
            return null;
        }

        static $catalog;
        $catalog ??= json_decode(file_get_contents(resource_path('shoe-photos.json')), true, flags: JSON_THROW_ON_ERROR);
        $brand = str_replace(' ', '-', strtolower(trim((string) $this->brand)));
        $exact = $catalog['matches'][$this->name] ?? null;
        $known = $exact && $catalog['photos'][$exact]['brand'] === $brand;
        $pool = $catalog['brands'][$brand] ?? $catalog['brands']['nike'];
        $file = $known ? $exact : ($catalog['slots'][$brand][$this->id] ?? $pool[abs((int) $this->id) % count($pool)]);
        $entry = $catalog['photos'][$file];

        return [
            'file' => 'assets/shoes/'.$file.'.webp',
            'model' => $entry['model'],
            'source' => $entry['source'],
            'reference' => ! $known || in_array($file, $catalog['series'], true),
        ];
    }

    public function isReferencePhoto(): bool
    {
        return $this->catalogPhoto()['reference'] ?? false;
    }

    public function imageUrl(): string
    {
        if ($photo = $this->catalogPhoto()) {
            return asset($photo['file']);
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
