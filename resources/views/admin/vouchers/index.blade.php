@extends('admin.layouts.app')

@section('title', 'Voucher promo')
@section('heading', 'Voucher promo')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Kelola kode promo</h2>
            <p>Buat dan atur voucher diskon untuk pelanggan Bumalo.ID.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="notice mb-6 text-sm text-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('admin.vouchers.store') }}" class="card admin-filter-card mb-6">
        @csrf
        <div class="product-form-grid" style="padding: 4px;">
            <label class="product-field">Kode voucher
                <input class="form-control admin-input" name="code" value="{{ old('code') }}" placeholder="Contoh: BUMALO20" maxlength="40" required>
            </label>
            <label class="product-field">Nama promo
                <input class="form-control admin-input" name="name" value="{{ old('name') }}" placeholder="Contoh: Diskon Akhir Pekan 20%" maxlength="120" required>
            </label>
            <label class="product-field">Tipe diskon
                <select class="form-control admin-input" name="type">
                    <option value="percentage" @selected(old('type') === 'percentage')>Persentase (%)</option>
                    <option value="fixed" @selected(old('type') === 'fixed')>Nominal Tetap (Rp)</option>
                </select>
            </label>
            <label class="product-field">Nilai diskon
                <input class="form-control admin-input" type="number" name="value" value="{{ old('value', 10) }}" min="1" required>
            </label>
            <label class="product-field">Minimal belanja (Rp)
                <input class="form-control admin-input" type="number" name="min_purchase" value="{{ old('min_purchase', 0) }}" min="0">
            </label>
            <label class="product-field">Maksimal diskon (opsional, Rp)
                <input class="form-control admin-input" type="number" name="max_discount" value="{{ old('max_discount') }}" min="0" placeholder="Kosongkan jika tanpa batas">
            </label>
            <label class="product-field">Batas kuota pemakaian (opsional)
                <input class="form-control admin-input" type="number" name="usage_limit" value="{{ old('usage_limit') }}" min="1" placeholder="Tak terbatas">
            </label>
            <label class="product-field">Tanggal berakhir (opsional)
                <input class="form-control admin-input" type="date" name="expires_at" value="{{ old('expires_at') }}">
            </label>
            <div class="field-wide flex justify-end">
                <button class="btn btn-primary" type="submit">+ Tambah Voucher</button>
            </div>
        </div>
    </form>

    <section class="card admin-section">
        <div class="table-summary"><h3>{{ $vouchers->total() }} voucher terdaftar</h3></div>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Promo</th>
                        <th>Nilai</th>
                        <th>Min. Belanja</th>
                        <th>Pemakaian</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($vouchers as $voucher)
                        <tr>
                            <td><strong>{{ $voucher->code }}</strong></td>
                            <td>
                                {{ $voucher->name }}
                                @if ($voucher->expires_at)
                                    <span class="block text-xs text-subtle">Berlaku s/d {{ $voucher->expires_at->format('d M Y') }}</span>
                                @endif
                            </td>
                            <td>
                                {{ $voucher->type === 'percentage' ? number_format((float) $voucher->value, 0).'%' : 'Rp '.number_format((float) $voucher->value, 0, ',', '.') }}
                                @if ($voucher->max_discount)
                                    <span class="block text-xs text-subtle">Maks Rp {{ number_format((float) $voucher->max_discount, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td>Rp {{ number_format((float) $voucher->min_purchase, 0, ',', '.') }}</td>
                            <td>{{ $voucher->used_count }} / {{ $voucher->usage_limit ?? '∞' }}</td>
                            <td>
                                <span class="badge {{ $voucher->is_active ? 'badge-subtle-success' : 'badge-subtle-warning' }}">
                                    {{ $voucher->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="product-actions">
                                    <form method="POST" action="{{ route('admin.vouchers.toggle', $voucher) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn btn-subtle-neutral">{{ $voucher->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.vouchers.destroy', $voucher) }}" onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-subtle-neutral text-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-state">Belum ada voucher promo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($vouchers->hasPages())<div class="admin-pagination">{{ $vouchers->links() }}</div>@endif
    </section>
@endsection
