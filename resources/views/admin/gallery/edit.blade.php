@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); max-width: 600px;">
    <h2 style="margin-bottom: 2rem;">Edit Galeri</h2>
    
    <form action="{{ route('admin.gallery.update', $gallery->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Judul / Nama Kegiatan</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $gallery->title) }}" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Tanggal</label>
            <input type="date" name="date" class="form-control" value="{{ old('date', $gallery->date) }}" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: bold;">Ganti Gambar Utama (Opsional)</label>
            <input type="file" name="image" class="form-control" accept="image/*" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
            <small style="color: #666; display: block; margin-top: 0.5rem;">Biarkan kosong jika tidak ingin mengganti gambar utama.</small>
            
            @if($gallery->image_path)
                <div style="margin-top: 1rem;">
                    <p style="font-size: 0.9rem; color: #555;">Gambar Saat Ini:</p>
                    @php
                        $extension = strtolower(pathinfo($gallery->image_path, PATHINFO_EXTENSION));
                        $isVideo = in_array($extension, ['mp4', 'mov', 'avi']);
                    @endphp
                    @if($isVideo)
                        <video src="{{ asset('storage/' . $gallery->image_path) }}" width="150" style="border-radius: 8px; margin-top: 0.5rem;" muted controls></video>
                    @else
                        <img src="{{ asset('storage/' . $gallery->image_path) }}" width="150" style="border-radius: 8px; margin-top: 0.5rem; object-fit: cover;">
                    @endif
                </div>
            @endif
        </div>

        <div style="margin-top: 2rem; display: flex; gap: 1rem;">
            <button type="submit" style="padding: 0.8rem 1.5rem; background: #2ecc71; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold;">Simpan Perubahan</button>
            <a href="{{ route('admin.gallery.index') }}" style="padding: 0.8rem 1.5rem; background: #e74c3c; color: white; text-decoration: none; border-radius: 4px; font-weight: bold;">Batal</a>
        </div>
    </form>
</div>
@endsection

