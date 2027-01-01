@extends('admin.layouts.app')

@section('title', 'Permintaan restock')
@section('heading', 'Permintaan restock')

@section('content')
    <div class="admin-page-head">
        <div>
            <h2>Permintaan pemberitahuan stok</h2>
            <p>Kelola permintaan pelanggan untuk ukuran yang sedang habis.</p>
        </div>
    </div>

    <section class="card admin-section">
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Ukuran</th>
                        <th>Email pelanggan</th>
                        <th>Status</th>
                        <th>Permintaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($stockAlerts as $stockAlert)
                        <tr>
                            <td>{{ $stockAlert->product?->name ?? 'Produk dihapus' }}</td>
                            <td>{{ $stockAlert->size }}</td>
                            <td>{{ $stockAlert->email }} @if($stockAlert->notified_at)<br><small>Notifikasi diproses {{ $stockAlert->notified_at->format('d/m H:i') }}</small>@endif</td>
                            <td>
                                @if ($stockAlert->handled_at)
                                    Ditindaklanjuti{{ $stockAlert->handledBy ? ' oleh '.$stockAlert->handledBy->name : '' }}
                                @else
                                    Menunggu
                                @endif
                            </td>
                            <td>{{ $stockAlert->created_at->format('d M Y, H:i') }}</td>
                            <td>
                                @if (! $stockAlert->handled_at)
                                    <form method="POST" action="{{ route('admin.stock-alerts.handle', $stockAlert) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-primary" type="submit">Tandai selesai</button>
                                    </form>
                                @else
                                    {{ $stockAlert->handled_at->format('d M Y, H:i') }}
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty-state" colspan="6">Belum ada permintaan pemberitahuan stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($stockAlerts->hasPages())
            <div class="px-4 pb-4">{{ $stockAlerts->links() }}</div>
        @endif
    </section>
@endsection
