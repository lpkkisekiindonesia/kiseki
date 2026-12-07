@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 2.5rem; border-radius: 10px; box-shadow: var(--shadow); max-width: 680px;">
    <h2 style="margin-bottom: 2rem; color: var(--dark-bg); font-size: 1.5rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 0.8rem;">
        Tambah Pencapaian Baru
    </h2>
    
    <form action="{{ route('admin.achievements.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Judul Pencapaian *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required placeholder="Contoh: Juara 1 Lomba Bahasa Jepang Nasional">
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Tahun (Opsional)</label>
            <input type="text" name="year" class="form-control" value="{{ old('year') }}" placeholder="Contoh: 2024">
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Foto / Gambar (Bisa pilih lebih dari 1 foto)</label>
            <input type="file" name="images[]" id="achievement-images" class="form-control" multiple accept="image/*">
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem; font-size: 0.85rem;">
                Format yang didukung: JPG, JPEG, PNG, WEBP (Maksimal 5MB per file). Tahan tombol <strong>Ctrl</strong> (atau <strong>Cmd</strong> di Mac) untuk memilih beberapa foto sekaligus. Foto pertama akan dijadikan foto utama/sampul.
            </small>

            <div id="new-images-preview-container" style="display: none; margin-top: 1rem; padding: 1rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px;">
                <p id="new-images-count" style="font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.75rem;"></p>
                <div id="new-images-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); gap: 0.75rem;"></div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Deskripsi (Opsional)</label>
            <textarea name="description" rows="4" class="form-control" placeholder="Tuliskan keterangan detail mengenai pencapaian ini...">{{ old('description') }}</textarea>
        </div>

        <div style="margin-top: 2rem; display: flex; align-items: center; gap: 1rem;">
            <button type="submit" class="btn">Simpan Pencapaian</button>
            <a href="{{ route('admin.achievements.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.95rem;">Batal</a>
        </div>
    </form>
</div>

<script>
    document.getElementById('achievement-images').addEventListener('change', function(e) {
        const files = e.target.files;
        const container = document.getElementById('new-images-preview-container');
        const grid = document.getElementById('new-images-grid');
        const countEl = document.getElementById('new-images-count');

        grid.innerHTML = '';

        if (files && files.length > 0) {
            countEl.textContent = files.length + ' foto dipilih:';
            container.style.display = 'block';

            Array.from(files).forEach((file, index) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        const card = document.createElement('div');
                        card.style.position = 'relative';
                        card.style.borderRadius = '6px';
                        card.style.overflow = 'hidden';
                        card.style.border = '1px solid #e2e8f0';
                        card.style.background = '#fff';
                        card.style.height = '80px';

                        const img = document.createElement('img');
                        img.src = evt.target.result;
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';

                        if (index === 0) {
                            const badge = document.createElement('span');
                            badge.textContent = 'Sampul';
                            badge.style.position = 'absolute';
                            badge.style.bottom = '2px';
                            badge.style.left = '2px';
                            badge.style.background = 'rgba(0,0,0,0.7)';
                            badge.style.color = '#fff';
                            badge.style.fontSize = '0.65rem';
                            badge.style.padding = '1px 4px';
                            badge.style.borderRadius = '3px';
                            card.appendChild(badge);
                        }

                        card.appendChild(img);
                        grid.appendChild(card);
                    };
                    reader.readAsDataURL(file);
                }
            });
        } else {
            container.style.display = 'none';
        }
    });
</script>
@endsection

