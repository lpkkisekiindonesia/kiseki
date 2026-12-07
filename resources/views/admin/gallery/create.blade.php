@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: var(--shadow); max-width: 600px;">
    <h2 style="margin-bottom: 2rem;">Tambah Foto Galeri</h2>
    
    <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Judul Event (Opsional)</label>
            <input type="text" name="title" class="form-control" placeholder="Kosongkan jika semua gambar memiliki judul yang sama, atau tidak perlu judul">
        </div>
        <div class="form-group">
            <label>Penjelasan / Deskripsi (Opsional)</label>
            <textarea name="description" class="form-control" rows="4" placeholder="Tuliskan penjelasan kegiatan di sini..."></textarea>
        </div>
        <div class="form-group">
            <label>Tanggal Event (Opsional)</label>
            <input type="date" name="date" class="form-control">
        </div>
        <div class="form-group">
            <label>Pilih File (Bisa pilih banyak foto/video sekaligus) *</label>
            <input type="file" name="images[]" class="form-control" required multiple accept="image/*,video/mp4,video/quicktime,video/x-msvideo">
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Maksimal ukuran file: 20MB per file. Anda dapat memilih beberapa file dengan cara memblok atau menahan tombol CTRL saat memilih file.</small>
        </div>
        <div style="margin-top: 2rem;">
            <button type="submit" class="btn">Simpan</button>
            <a href="{{ route('admin.gallery.index') }}" style="margin-left: 1rem; color: var(--text-muted);">Batal</a>
        </div>
    </form>
</div>
@endsection

