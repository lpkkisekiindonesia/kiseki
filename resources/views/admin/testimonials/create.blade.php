@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
    <h2 style="margin: 0; color: var(--dark-bg);">Tambah Testimoni Alumni Baru</h2>
    <a href="{{ route('admin.testimonials.index') }}" style="background-color: #64748b; color: white; padding: 0.55rem 1.1rem; text-decoration: none; border-radius: 6px; font-weight: 600;">Kembali</a>
</div>

@if($errors->any())
    <div class="alert alert-danger" style="margin: 0 0 1.5rem 0;">
        <ul style="margin: 0; padding-left: 1.25rem;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div style="background: white; padding: 2rem; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); max-width: 780px;">
    <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.45rem;">Nama Alumni *</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Fikri Padilah" class="form-control">
        </div>

        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.45rem;">Periode Belajar di LPK (Opsional)</label>
            <input type="text" name="period" value="{{ old('period') }}" placeholder="Contoh: Maret 2023 - April 2024" class="form-control">
        </div>

        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.45rem;">Status / Penempatan di Jepang *</label>
            <input type="text" name="role" value="{{ old('role') }}" required placeholder="Contoh: Pekerja Building Cleaning — Prefektur Nagano" class="form-control">
        </div>

        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.45rem;">Isi Testimoni / Cerita Alumni *</label>
            <textarea name="quote" rows="5" required placeholder="Tuliskan cerita dan kesan alumni selama belajar di LPK Kiseki Indonesia..." class="form-control">{{ old('quote') }}</textarea>
        </div>

        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.45rem;">Foto Alumni (Opsional)</label>
            <input type="file" name="photo" id="photoInput" accept="image/*" class="form-control">
            <small style="color: var(--text-muted); display: block; margin-top: 0.4rem;">Format JPG/PNG/WEBP, maksimal 5MB. Jika dikosongkan, sistem otomatis memakai avatar inisial nama.</small>
            <div id="photoPreviewWrap" style="display: none; margin-top: 0.85rem;">
                <img id="photoPreview" src="" alt="Preview" style="width: 110px; height: 110px; border-radius: 50%; object-fit: cover; object-position: center top; border: 3px solid #f59e0b;">
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.25rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.45rem;">Rating Bintang</label>
            <select name="rating" class="form-control" style="max-width: 220px;">
                <option value="5" {{ old('rating', 5) == 5 ? 'selected' : '' }}>★★★★★ (5 Bintang)</option>
                <option value="4" {{ old('rating') == 4 ? 'selected' : '' }}>★★★★☆ (4 Bintang)</option>
                <option value="3" {{ old('rating') == 3 ? 'selected' : '' }}>★★★☆☆ (3 Bintang)</option>
            </select>
        </div>

        <details style="margin-bottom: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 1rem;">
            <summary style="font-weight: 600; color: #1e293b; cursor: pointer;">
                🇯🇵 Terjemahan Bahasa Jepang (Opsional — Otomatis Diterjemahkan jika Dikosongkan)
            </summary>
            <div style="margin-top: 1rem;">
                <div class="form-group" style="margin-bottom: 1rem;">
                    <label style="font-weight: 500; font-size: 0.9rem;">Status / Penempatan (Bahasa Jepang)</label>
                    <input type="text" name="role_ja" value="{{ old('role_ja') }}" placeholder="Otomatis diterjemahkan jika dikosongkan" class="form-control">
                </div>
                <div class="form-group" style="margin-bottom: 0;">
                    <label style="font-weight: 500; font-size: 0.9rem;">Isi Testimoni (Bahasa Jepang)</label>
                    <textarea name="quote_ja" rows="4" placeholder="Otomatis diterjemahkan jika dikosongkan" class="form-control">{{ old('quote_ja') }}</textarea>
                </div>
            </div>
        </details>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 600; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                Tampilkan testimoni ini di halaman Beranda (Aktif)
            </label>
        </div>

        <div style="display: flex; align-items: center; gap: 1rem;">
            <button type="submit" class="btn" style="background-color: var(--primary-color); color: white; border: none; padding: 0.85rem 2rem; border-radius: 8px; font-weight: 700; cursor: pointer;">Simpan Testimoni</button>
            <a href="{{ route('admin.testimonials.index') }}" style="color: var(--text-muted); text-decoration: none;">Batal</a>
        </div>
    </form>
</div>

<script>
document.getElementById('photoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const wrap = document.getElementById('photoPreviewWrap');
    const img = document.getElementById('photoPreview');
    if (file) {
        const reader = new FileReader();
        reader.onload = function(evt) {
            img.src = evt.target.result;
            wrap.style.display = 'block';
        };
        reader.readAsDataURL(file);
    } else {
        wrap.style.display = 'none';
    }
});
</script>
@endsection
