<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomeSlide;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HomeSlideController extends Controller
{
    public function index(): View
    {
        return view('admin.home-slides.index', [
            'slides' => HomeSlide::query()
                ->with('product')
                ->orderBy('sort_order')
                ->orderBy('id')
                ->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.home-slides.form', [
            'slide' => new HomeSlide,
            'products' => $this->availableProducts(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        $validated['is_active'] = $request->boolean('is_active');
        HomeSlide::create($validated);

        return redirect()->route('admin.home-slides.index')->with('status', 'Slider beranda berhasil ditambahkan.');
    }

    public function edit(HomeSlide $homeSlide): View
    {
        return view('admin.home-slides.form', [
            'slide' => $homeSlide->load('product'),
            'products' => $this->availableProducts(),
        ]);
    }

    public function update(Request $request, HomeSlide $homeSlide): RedirectResponse
    {
        $validated = $request->validate($this->rules($homeSlide));
        $validated['is_active'] = $request->boolean('is_active');
        $homeSlide->update($validated);

        return redirect()->route('admin.home-slides.index')->with('status', 'Slider beranda berhasil diperbarui.');
    }

    public function destroy(HomeSlide $homeSlide): RedirectResponse
    {
        $homeSlide->delete();

        return redirect()->route('admin.home-slides.index')->with('status', 'Slider beranda berhasil dihapus.');
    }

    private function rules(?HomeSlide $homeSlide = null): array
    {
        $productRules = [
            'required',
            'integer',
            Rule::exists('products', 'id')->where('is_active', true),
        ];

        $productRules[] = $homeSlide
            ? Rule::unique('home_slides', 'product_id')->ignore($homeSlide)
            : Rule::unique('home_slides', 'product_id');

        return [
            'product_id' => $productRules,
            'sort_order' => ['required', 'integer', 'min:0', 'max:1000000'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    private function availableProducts(): Collection
    {
        return Product::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'brand', 'category']);
    }
}
