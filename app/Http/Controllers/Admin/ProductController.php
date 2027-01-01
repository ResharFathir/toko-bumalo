<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\RestockNotifier;
use App\Services\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $products = Product::query()->when($request->filled('q'), function ($query) use ($request): void {
            $search = $request->string('q')->trim()->toString();
            $query->where(function ($query) use ($search): void {
                if (preg_match('/^BM-(\d+)$/i', $search, $match)) {
                    $query->whereKey((int) $match[1]);

                    return;
                }
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        });

        if ($request->filled('category')) {
            $products->where('category', $request->string('category')->toString());
        }

        if ($request->boolean('needs_sport')) {
            $products->whereNull('sport');
        }
        if ($request->boolean('flash')) {
            $products->whereNotNull('flash_price')->orderByDesc('flash_end');
        }
        if ($request->boolean('needs_photo')) {
            $products->where(fn ($q) => $q->whereNull('image')->orWhere('image', 'like', 'assets/images/%'));
        }

        if ($request->input('stock') === 'out') {
            $products->where('stock', 0);
        } elseif ($request->input('stock') === 'low') {
            $products->whereBetween('stock', [1, 5]);
        } elseif ($request->input('stock') === 'available') {
            $products->where('stock', '>', 5);
        }

        return view('admin.products.index', [
            'products' => $products->with('sizeStocks')->latest()->paginate(10)->onEachSide(1)->withQueryString(),
            'categories' => Product::query()->distinct()->orderBy('category')->pluck('category'),
        ]);
    }

    public function assignSport(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'sport' => ['required', Rule::in(Product::SPORTS)],
            'ids' => ['required', 'array', 'min:1', 'max:10'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:products,id'],
        ], ['ids.required' => 'Pilih produk yang akan dikelompokkan.']);

        $count = Product::whereKey($data['ids'])->whereNull('sport')->update(['sport' => $data['sport']]);
        $message = $count.' produk dikelompokkan ke '.$data['sport'].'.';
        Store::log($message);

        $filters = array_filter($request->only('q', 'category', 'stock', 'needs_photo', 'flash'), 'is_string');

        return redirect()->route('admin.products.index', ['needs_sport' => 1] + $filters)->with('status', $message);
    }

    public function photos(Request $request): RedirectResponse
    {
        $request->validate(['photos' => 'required|array|min:1|max:20', 'photos.*' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $photos = [];
        foreach ($request->file('photos') as $photo) {
            if (! preg_match('/^BM-([0-9]{1,12})\.(jpe?g|png|webp)$/iD', $photo->getClientOriginalName(), $matches) || isset($photos[(int) $matches[1]])) {
                return back()->withErrors(['photos' => 'Gunakan satu foto per SKU, misalnya BM-00042.jpg.']);
            }
            $photos[(int) $matches[1]] = $photo;
        }
        $saved = [];
        try {
            DB::transaction(function () use ($photos, &$saved): void {
                $products = Product::whereKey(array_keys($photos))->orderBy('id')->lockForUpdate()->get();
                if ($products->count() !== count($photos)) {
                    throw ValidationException::withMessages(['photos' => 'Ada SKU yang tidak ditemukan. Tidak ada perubahan.']);
                }
                foreach ($products as $product) {
                    if ($product->image && ! str_starts_with($product->image, 'assets/images/')) {
                        throw ValidationException::withMessages(['photos' => $product->name.' sudah memiliki foto. Ganti melalui Edit.']);
                    }
                    $path = $photos[$product->id]->store('products', 'public');
                    abort_unless($path, 500);
                    $saved[] = $path;
                    $product->update(['image' => $path]);
                }
                Store::log(count($products).' foto produk diperbarui berdasarkan SKU.');
            });
        } catch (\Throwable $error) {
            Storage::disk('public')->delete($saved);
            throw $error;
        }

        return back()->with('status', count($saved).' foto berhasil dipasang.');
    }

    public function create(Request $request): View
    {
        $product = new Product;
        if ($request->filled('variant')) {
            $source = Product::findOrFail($request->integer('variant'));
            abort_unless($source->variant_group, 422);
            $product->fill($source->only('name', 'variant_group', 'sport', 'brand', 'category', 'price', 'description'));
        }

        return view('admin.products.form', compact('product'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $sizeStocks = $this->sizeStockData($validated['size_stocks']);
        $data = $this->productData($validated);
        $data = $this->media($request, $data);
        $data['is_active'] = $request->boolean('is_active', true);

        DB::transaction(function () use ($data, $sizeStocks): void {
            $product = Product::create($data);
            $product->sizeStocks()->createMany($sizeStocks);
        });

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $product->load('sizeStocks');

        return view('admin.products.form', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();
        $sizeStocks = $this->sizeStockData($validated['size_stocks']);
        $data = $this->productData($validated);
        $data['is_active'] = $request->boolean('is_active');

        $oldMedia = [$product->image, ...($product->gallery ?? [])];
        $data = $this->media($request, $data, $product);
        DB::transaction(function () use ($product, $data, $sizeStocks): void {
            $product = Product::lockForUpdate()->findOrFail($product->id);
            Store::log('Stok '.$product->name.' • '.$product->stock.' → '.$data['stock']);
            $product->update($data);
            $product->sizeStocks()->delete();
            $product->sizeStocks()->createMany($sizeStocks);
        });

        $product->refresh();
        foreach (array_diff($oldMedia, [$product->image, ...($product->gallery ?? [])]) as $file) {
            $this->deleteUploadedImage($file);
        }
        app(RestockNotifier::class)->send($product->id);

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();
        foreach ([$product->image, ...($product->gallery ?? [])] as $file) {
            $this->deleteUploadedImage($file);
        }

        return back()->with('status', 'Produk berhasil dihapus.');
    }

    private function media(Request $request, array $data, ?Product $product = null): array
    {
        $gallery = array_values(array_diff_key($product?->gallery ?? [], array_flip($data['remove_photos'] ?? [])));
        unset($data['remove_photos'],$data['gallery']);
        $uploads = $request->file('gallery', []);
        if (count($gallery) + count($uploads) > 6) {
            throw ValidationException::withMessages(['gallery' => 'Maksimal enam foto tambahan.']);
        }
        foreach (['flash_start', 'flash_end'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $request->date($field, null, 'Asia/Jakarta')?->setTimezone(config('app.timezone'));
            }
        }
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
            abort_unless($data['image'], 500);
        }
        foreach ($uploads as $upload) {
            $path = $upload->store('products', 'public');
            abort_unless($path, 500);
            $gallery[] = $path;
        }
        $data['gallery'] = $gallery;

        return $data;
    }

    private function productData(array $data): array
    {
        $sizeStocks = $this->sizeStockData($data['size_stocks']);
        $data['sizes'] = array_column($sizeStocks, 'size');
        $data['stock'] = array_sum(array_column($sizeStocks, 'stock'));
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        unset($data['image']);
        unset($data['size_stocks']);

        return $data;
    }

    private function sizeStockData(array $sizeStocks): array
    {
        return array_map(fn (array $sizeStock): array => [
            'size' => trim($sizeStock['size']),
            'stock' => (int) $sizeStock['stock'],
        ], $sizeStocks);
    }

    private function deleteUploadedImage(?string $image): void
    {
        if ($image !== null && str_starts_with($image, 'products/')) {
            Storage::disk('public')->delete($image);
        }
    }
}
