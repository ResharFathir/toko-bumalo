@extends('admin.layouts.app')

@section('title', 'Pesan pelanggan')
@section('heading', 'Pesan pelanggan')

@section('content')
    <div class="rail">
        <a href="{{ route('admin.messages.index') }}">Semua pesan</a>
        <a href="{{ route('admin.messages.index',['unread'=>1]) }}">Belum dibaca</a>
    </div>
    <div class="admin-page-head">
        <div>
            <h2>{{ request()->boolean('unread')?'Pesan belum dibaca':'Kotak masuk pelanggan' }}</h2>
            <p>Pertanyaan dan masukan yang dikirim dari halaman Kontak.</p>
        </div>
    </div>

    @forelse ($messages as $msg)
        <section class="card mb-4" style="padding: 22px;">
            <div class="flex flex-wrap items-start justify-between gap-4 pb-3" style="border-bottom: 1px solid rgba(169,187,236,.14);">
                <div>
                    <h3 class="mb-1" style="font-size: 16px;">{{ $msg->subject }}</h3>
                    <p class="mb-0 text-xs text-subtle">
                        {{ $msg->name }} · {{ $msg->email }} @if ($msg->phone)· {{ $msg->phone }}@endif · {{ $msg->created_at->format('d M Y, H:i') }}
                    </p>
                </div>
                <span class="badge {{ $msg->is_read ? 'badge-subtle-success' : 'badge-subtle-warning' }}">
                    {{ $msg->is_read ? 'Sudah dibaca' : 'Baru' }}
                </span>
            </div>

            <p class="my-4 text-sm" style="color: #d6def8; line-height: 1.7; white-space: pre-line;">{{ $msg->message }}</p>

            <div class="flex flex-wrap gap-2">
                <form method="POST" action="{{ route('admin.messages.read', $msg) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-subtle-neutral">
                        {{ $msg->is_read ? 'Tandai belum dibaca' : 'Tandai sudah dibaca' }}
                    </button>
                </form>
                <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}" onsubmit="return confirm('Hapus pesan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-subtle-neutral text-danger">Hapus</button>
                </form>
            </div>
        </section>
    @empty
        <section class="card empty-state"><strong>Belum ada pesan masuk</strong><br><span>Pesan pelanggan dari formulir kontak akan muncul di sini.</span></section>
    @endforelse

    @if ($messages->hasPages())<div class="admin-pagination">{{ $messages->links() }}</div>@endif
@endsection
