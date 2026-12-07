@extends('layouts.admin')

@section('content')
<div style="background: white; padding: 2.5rem; border-radius: 10px; box-shadow: var(--shadow); max-width: 720px;">
    <h2 style="margin-bottom: 2rem; color: var(--dark-bg); font-size: 1.5rem; border-bottom: 2px solid #f0f0f0; padding-bottom: 0.8rem;">
        Edit Pencapaian
    </h2>
    
    <form action="{{ route('admin.achievements.update', $achievement->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Judul Pencapaian *</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $achievement->title) }}" required>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Tahun (Opsional)</label>
            <input type="text" name="year" class="form-control" value="{{ old('year', $achievement->year) }}" placeholder="Contoh: 2024">
        </div>

        <!-- Kelola Gambar Saat Ini -->
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Foto Saat Ini</label>
            @php
                $existingImages = $achievement->all_images;
            @endphp

            @if(count($existingImages) > 0)
                <p style="font-size: 0.85rem; color: #64748b; margin-bottom: 0.75rem;">
                    Terdapat <strong>{{ count($existingImages) }} foto</strong> tersimpan. Klik tombol <em>Hapus</em> pada foto yang ingin dibuang.
                </p>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
                    @foreach($existingImages as $idx => $img)
                        <div class="existing-img-card" id="img-card-{{ $idx }}" style="position: relative; border: 1px solid #e2e8f0; border-radius: 8px; overflow: hidden; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: 0.2s;">
                            <!-- Hidden input to keep this image -->
                            <input type="hidden" name="existing_images[]" value="{{ $img }}" id="input-keep-{{ $idx }}">

                            <div style="height: 100px; width: 100%; position: relative; background: #000;">
                                <img src="{{ asset('storage/' . $img) }}" style="width: 100%; height: 100%; object-fit: cover; display: block;" id="thumb-img-{{ $idx }}">
                                @if($idx === 0)
                                    <span style="position: absolute; top: 4px; left: 4px; background: rgba(0,0,0,0.7); color: #fff; font-size: 0.65rem; padding: 2px 5px; border-radius: 4px;">Sampul</span>
                                @endif
                                <div id="delete-overlay-{{ $idx }}" style="display: none; position: absolute; inset: 0; background: rgba(220, 38, 38, 0.8); color: white; flex-direction: column; align-items: center; justify-content: center; font-size: 0.8rem; font-weight: bold;">
                                    <span>Akan Dihapus</span>
                                </div>
                            </div>
                            
                            <div style="padding: 0.5rem; text-align: center; background: #f8fafc;">
                                <button type="button" class="btn-toggle-del" onclick="toggleDeleteExisting({{ $idx }}, '{{ $img }}')" id="btn-del-{{ $idx }}" style="background: #fee2e2; color: #dc2626; border: 1px solid #fca5a5; border-radius: 4px; padding: 0.3rem 0.6rem; font-size: 0.75rem; cursor: pointer; width: 100%; font-weight: 600;">
                                    Hapus
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div style="padding: 0.75rem 1rem; background: #f8fafc; border-radius: 6px; color: #64748b; font-size: 0.9rem; margin-bottom: 1rem;">
                    Belum ada foto yang tersimpan untuk pencapaian ini.
                </div>
            @endif
        </div>

        <!-- Tambah Foto Baru -->
        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Tambah Foto Baru (Opsional, bisa lebih dari 1 foto)</label>
            <input type="file" name="images[]" id="achievement-new-images" class="form-control" multiple accept="image/*">
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem; font-size: 0.85rem;">
                Format yang didukung: JPG, JPEG, PNG, WEBP (Maksimal 5MB per file). Tahan tombol <strong>Ctrl</strong> (atau <strong>Cmd</strong> di Mac) untuk memilih beberapa foto sekaligus. Foto baru akan ditambahkan ke koleksi foto pencapaian ini.
            </small>

            <div id="new-images-preview-container" style="display: none; margin-top: 1rem; padding: 1rem; background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px;">
                <p id="new-images-count" style="font-size: 0.85rem; font-weight: 600; color: #475569; margin-bottom: 0.75rem;"></p>
                <div id="new-images-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(90px, 1fr)); gap: 0.75rem;"></div>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 1.5rem;">
            <label style="font-weight: 600; display: block; margin-bottom: 0.5rem;">Deskripsi (Opsional)</label>
            <textarea name="description" rows="4" class="form-control" placeholder="Tuliskan keterangan detail mengenai pencapaian ini...">{{ old('description', $achievement->description) }}</textarea>
        </div>

        <div style="margin-top: 2rem; display: flex; align-items: center; gap: 1rem;">
            <button type="submit" class="btn">Simpan Perubahan</button>
            <a href="{{ route('admin.achievements.index') }}" style="color: var(--text-muted); text-decoration: none; font-size: 0.95rem;">Batal</a>
        </div>
    </form>
</div>

<script>
    function toggleDeleteExisting(idx, imgPath) {
        const inputKeep = document.getElementById('input-keep-' + idx);
        const overlay = document.getElementById('delete-overlay-' + idx);
        const btn = document.getElementById('btn-del-' + idx);
        const card = document.getElementById('img-card-' + idx);

        if (inputKeep.disabled) {
            // Restore
            inputKeep.disabled = false;
            overlay.style.display = 'none';
            btn.textContent = 'Hapus';
            btn.style.background = '#fee2e2';
            btn.style.color = '#dc2626';
            btn.style.borderColor = '#fca5a5';
            card.style.opacity = '1';
        } else {
            // Mark as deleted
            inputKeep.disabled = true;
            overlay.style.display = 'flex';
            btn.textContent = 'Batal Hapus';
            btn.style.background = '#f1f5f9';
            btn.style.color = '#475569';
            btn.style.borderColor = '#cbd5e1';
            card.style.opacity = '0.75';
        }
    }

    document.getElementById('achievement-new-images').addEventListener('change', function(e) {
        const files = e.target.files;
        const container = document.getElementById('new-images-preview-container');
        const grid = document.getElementById('new-images-grid');
        const countEl = document.getElementById('new-images-count');

        grid.innerHTML = '';

        if (files && files.length > 0) {
            countEl.textContent = files.length + ' foto baru dipilih:';
            container.style.display = 'block';

            Array.from(files).forEach((file) => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(evt) {
                        const card = document.createElement('div');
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

