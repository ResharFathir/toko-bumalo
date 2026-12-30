<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use App\Services\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        });

        if ($request->filled('category')) {
            $products->where('category', $request->string('category')->toString());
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

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $sizeStocks = $this->sizeStockData($validated['size_stocks']);
        $data = $this->productData($validated);
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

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

        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        DB::transaction(function () use ($product, $data, $sizeStocks): void {
            $product = Product::lockForUpdate()->findOrFail($product->id);
            Store::log('Stok '.$product->name.' • '.$product->stock.' → '.$data['stock']);
            $product->update($data);
            $product->sizeStocks()->delete();
            $product->sizeStocks()->createMany($sizeStocks);
        });

        return redirect()->route('admin.products.index')->with('status', 'Produk berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $this->deleteUploadedImage($product->image);
        $product->delete();

        return back()->with('status', 'Produk berhasil dihapus.');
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
