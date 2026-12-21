@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Pengaturan Beranda</h1>
            <p class="text-muted mb-0">Kelola konten yang tampil pada halaman utama Lahangan Sweet.</p>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary">Lihat Website ↗</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><strong>Periksa kembali input:</strong><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    @forelse ($sections as $section)
        <div class="card shadow-sm mb-4" id="{{ $section->section_key }}">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>{{ $section->label }}</strong>
                <span class="badge {{ $section->is_active ? 'bg-success' : 'bg-secondary' }}">
                    {{ $section->is_active ? 'Aktif' : 'Disembunyikan' }}
                </span>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.homepage.update', $section) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Label kecil / Eyebrow</label>
                            <input name="eyebrow" class="form-control" value="{{ old('eyebrow', $section->eyebrow) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Urutan tampil</label>
                            <input type="number" min="0" name="sort_order" class="form-control" required value="{{ old('sort_order', $section->sort_order) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Judul</label>
                            <input name="title" class="form-control" value="{{ old('title', $section->title) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Subjudul</label>
                            <input name="subtitle" class="form-control" value="{{ old('subtitle', $section->subtitle) }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Deskripsi / Isi</label>
                            <textarea name="body" rows="3" class="form-control">{{ old('body', $section->body) }}</textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Teks tombol</label>
                            <input name="button_label" class="form-control" value="{{ old('button_label', $section->button_label) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Link tombol</label>
                            <input name="button_url" class="form-control" value="{{ old('button_url', $section->button_url) }}" placeholder="/reservasi atau #reservasi">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Konten tambahan (JSON, untuk kartu pengalaman)</label>
                            <textarea name="extra_json" rows="5" class="form-control font-monospace" placeholder='{"cards":[{"title":"Camping","body":"Deskripsi"}]}'>{{ old('extra_json', $section->extra ? json_encode($section->extra, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
                            <small class="text-muted">Gunakan JSON valid. Untuk bagian Pengalaman Wisata, ubah judul dan deskripsi kartu di sini.</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gambar (JPG, PNG, WEBP maks. 5 MB)</label>
                            <input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
                            @if ($section->image_url)
                                <img src="{{ $section->image_url }}" alt="Gambar {{ $section->label }}" class="img-fluid rounded mt-2" style="max-height:150px">
                            @endif
                        </div>
                        <div class="col-md-6 d-flex flex-column justify-content-center">
                            <div class="form-check form-switch mb-3">
                                <input type="checkbox" class="form-check-input" role="switch" id="active-{{ $section->id }}" name="is_active" value="1" {{ $section->is_active ? 'checked' : '' }}>
                                <label class="form-check-label" for="active-{{ $section->id }}">Tampilkan bagian ini di beranda</label>
                            </div>
                            <button class="btn btn-success align-self-start">Simpan {{ $section->label }}</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    @empty
        <div class="alert alert-info">Belum ada bagian beranda. Jalankan HomepageSectionSeeder terlebih dahulu.</div>
    @endforelse
</div>
@endsection
