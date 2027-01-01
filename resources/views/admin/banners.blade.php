@extends('admin.layouts.app')
@section('title','Banner utama')
@section('heading','Banner utama')
@section('content')
<section class="ops">
    <h2>Banner beranda</h2>
    <p>Urutan terkecil tampil pertama. Gunakan foto lebar dengan subjek di kanan. Jadwal memakai WIB.</p>
    @if ($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
    @foreach($banners->prepend(null) as $banner)
        @php($editing = (string)old('editor','') === (string)($banner->id ?? 'new'))
        <details style="border-top:1px solid #475569;padding:18px 0" @if($editing) open @endif>
            <summary style="cursor:pointer">{{ $banner ? $banner->position.' · '.$banner->label.($banner->active?'':' (nonaktif)') : '+ Tambah banner' }}</summary>
            @if($banner)<img style="max-width:520px;width:100%;margin-top:16px" src="{{ asset($banner->image) }}" alt="{{ $banner->label }}">@endif
            <form class="tools" method="post" enctype="multipart/form-data" action="{{ route('admin.banners.save',$banner->id ?? []) }}">
                @csrf
                <input type="hidden" name="editor" value="{{ $banner->id ?? 'new' }}">
                @foreach(['label'=>'Label','headline'=>'Judul baris 1','second_line'=>'Judul baris 2','button'=>'Teks tombol','target'=>'Tautan internal','position'=>'Urutan'] as $key=>$label)
                    <label>{{ $label }}<input name="{{ $key }}" value="{{ $editing ? old($key) : ($banner->$key ?? (['position'=>1,'target'=>'/products'][$key] ?? '')) }}" maxlength="{{ in_array($key,['headline','second_line'])?14:255 }}" required></label>
                @endforeach
                @foreach(['starts_at'=>'Mulai','ends_at'=>'Selesai'] as $key=>$label)
                    <label>{{ $label }}<input type="datetime-local" name="{{ $key }}" value="{{ $editing ? old($key) : (empty($banner->$key)?'':\Illuminate\Support\Carbon::parse($banner->$key)->setTimezone('Asia/Jakarta')->format('Y-m-d\TH:i')) }}"></label>
                @endforeach
                <label>Gambar (maks. 5 MB)<input type="file" name="image" accept="image/jpeg,image/png,image/webp" @required(!$banner)></label>
                <label><input type="checkbox" style="width:auto" name="active" value="1" @checked($editing ? old('active') : ($banner->active ?? true))> Aktif</label>
                <button>Simpan banner</button>
            </form>
            @if($banner)
                <form method="post" action="{{ route('admin.banners.destroy',$banner->id) }}" onsubmit="return confirm('Hapus banner ini?')">@csrf @method('DELETE')<button>Hapus banner</button></form>
            @endif
        </details>
    @endforeach
</section>
@endsection
