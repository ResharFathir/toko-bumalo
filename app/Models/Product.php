<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

#[Fillable(['sport', 'color', 'variant_group', 'gallery', 'flash_start', 'flash_end', 'flash_price', 'name', 'brand', 'category', 'price', 'compare_at_price', 'stock', 'sizes', 'description', 'image', 'is_active'])]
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

    public const SPORTS = ['Running', 'Futsal', 'Basket', 'Training', 'Lifestyle'];

    public const FLASH_SQL = 'flash_price > 0 AND flash_price < price AND flash_start <= ? AND flash_end > ?';

    public function flashActive(): bool
    {
        return $this->flash_price > 0 && $this->flash_price < $this->price && $this->flash_start?->lessThanOrEqualTo(now()) && $this->flash_end?->isFuture();
    }

    public function sellingPrice(): float
    {
        return (float) ($this->flashActive() ? $this->flash_price : $this->price);
    }

    public function originalPrice(): float
    {
        return max((float) $this->price, (float) $this->compare_at_price);
    }

    public function displayName(): string
    {
        return $this->name.($this->color ? ' · '.$this->color : '');
    }

    public function galleryUrls(): array
    {
        $images = array_map(fn ($file) => asset('storage/'.$file), $this->gallery ?? []);
        $first = $this->imageUrl();

        return [$first, ...array_diff($images, [$first])];
    }

    public function availableSizes(): array
    {
        return array_column(array_filter($this->sizeStockOptions(), fn ($row) => $row['stock'] > 0), 'size');
    }

    public static function sales(): Builder
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', 'completed')->where('orders.payment_status', 'paid')
            ->selectRaw("product_id, SUM(quantity - CASE WHEN return_status = 'Selesai' THEN return_qty ELSE 0 END) as sold")
            ->groupBy('product_id');
    }

    public function isDiscounted(): bool
    {
        return $this->sellingPrice() < $this->originalPrice();
    }

    public function discountPercentage(): int
    {
        if (! $this->isDiscounted()) {
            return 0;
        }

        return (int) round((1 - $this->sellingPrice() / $this->originalPrice()) * 100);
    }

    /**
     * Only replace legacy demo images. Store uploads always take priority.
     *
     * @return array{file: string, model: string, source: string, reference: bool}|null
     */
    public function catalogPhoto(): ?array
    {
        if ($this->gallery || $this->color) {
            return null;
        }
        if ($this->image && ! preg_match('~^assets/images/(men|women|kid|single-product)-\d+\.jpg$~', $this->image)) {
            return null;
        }

        static $catalog;
        $catalog ??= json_decode(file_get_contents(resource_path('shoe-photos.json')), true, flags: JSON_THROW_ON_ERROR);
        $brand = str_replace(' ', '-', strtolower(trim((string) $this->brand)));
        $exact = $catalog['matches'][$this->name] ?? null;
        if (! $exact) {
            foreach ($catalog['photos'] as $key => $photo) {
                if ($photo['brand'] === $brand && strcasecmp(trim($this->name), trim($photo['model'])) === 0) {
                    $exact = $key;
                    break;
                }
            }
        }
        $known = $exact && $catalog['photos'][$exact]['brand'] === $brand;
        if (! isset($catalog['brands'][$brand]) || ((! $known || in_array($exact, $catalog['series'], true)) && ! config('services.store_demo'))) {
            return null;
        }
        $pool = $catalog['brands'][$brand];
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
        if ($this->gallery && (! $this->image || str_starts_with($this->image, 'assets/images/'))) {
            return asset('storage/'.$this->gallery[0]);
        }
        if ($photo = $this->catalogPhoto()) {
            return asset($photo['file']);
        }

        if (! $this->image || preg_match('~^assets/images/(men|women|kid|single-product)-\d+\.jpg$~', $this->image)) {
            return asset('assets/images/no-photo.svg');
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
            'gallery' => 'array', 'flash_start' => 'datetime', 'flash_end' => 'datetime', 'flash_price' => 'decimal:2', 'price' => 'decimal:2',
            'compare_at_price' => 'decimal:2',
            'stock' => 'integer',
            'sizes' => 'array',
            'is_active' => 'boolean',
        ];
    }
}
