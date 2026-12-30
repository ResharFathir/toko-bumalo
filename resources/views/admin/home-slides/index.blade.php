@extends('admin.layouts.app')

@section('title', 'Slider beranda')
@section('heading', 'Slider beranda')

@section('content')
    <div class="admin-page-head">
        <div><h2>Produk pilihan di beranda</h2><p>Pilih produk, atur urutannya, dan tentukan slide yang aktif.</p></div>
        <a href="{{ route('admin.home-slides.create') }}" class="btn btn-primary">＋ Tambah slide</a>
    </div>

    <section class="card admin-section">
        <div class="table-summary"><h3>{{ $slides->total() }} slide</h3><span>Halaman {{ $slides->currentPage() }} dari {{ max(1, $slides->lastPage()) }}</span></div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Produk</th><th>Urutan</th><th>Status slide</th><th>Status produk</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($slides as $slide)
                        <tr>
                            <td>
                                <div class="product-primary">
                                    <img class="product-thumb" src="{{ $slide->product->imageUrl() }}" alt="{{ $slide->product->name }}">@if($slide->product->isReferencePhoto())<small>Foto referensi</small>@endif
                                    <div><p class="font-medium text-default">{{ $slide->product->name }}</p><p class="text-xs text-subtle">{{ $slide->product->brand }} · {{ $slide->product->category }}</p></div>
                                </div>
                            </td>
                            <td>{{ $slide->sort_order }}</td>
                            <td><span class="badge {{ $slide->is_active ? 'badge-subtle-success' : 'badge-subtle-warning' }}">{{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td><span class="badge {{ $slide->product->is_active ? 'badge-subtle-success' : 'badge-subtle-warning' }}">{{ $slide->product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td>
                                <div class="product-actions">
                                    <a class="btn btn-subtle-neutral" href="{{ route('admin.home-slides.edit', $slide) }}">Edit</a>
                                    <form method="POST" action="{{ route('admin.home-slides.destroy', $slide) }}" onsubmit="return confirm('Hapus slide ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-subtle-neutral text-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty-state"><strong>Belum ada slide</strong><br><span>Tambahkan produk untuk menampilkannya pada slider beranda.</span></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($slides->hasPages())<div class="admin-pagination">{{ $slides->links() }}</div>@endif
    </section>
@endsection
