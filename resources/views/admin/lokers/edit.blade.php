@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Edit Info Loker</h2>
    <a href="{{ route('admin.lokers.index') }}" style="background-color: #64748b; color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 5px;">Kembali</a>
</div>

<div style="background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <form action="{{ route('admin.lokers.update', $loker->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Judul Posisi Pekerjaan *</label>
            <input type="text" name="title" value="{{ old('title', $loker->title) }}" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Nama Perusahaan</label>
            <input type="text" name="company" value="{{ old('company', $loker->company) }}" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Lokasi (Contoh: Tokyo, Jepang)</label>
            <input type="text" name="location" value="{{ old('location', $loker->location) }}" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Tipe Pekerjaan *</label>
            <select name="type" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
                <option value="Tokutei Ginou (SSW)" {{ old('type', $loker->type) == 'Tokutei Ginou (SSW)' ? 'selected' : '' }}>Tokutei Ginou (SSW)</option>
                <option value="Pemagangan (Ginou Jisshu)" {{ old('type', $loker->type) == 'Pemagangan (Ginou Jisshu)' ? 'selected' : '' }}>Pemagangan (Ginou Jisshu)</option>
                <option value="Engineering" {{ old('type', $loker->type) == 'Engineering' ? 'selected' : '' }}>Engineering / Profesional</option>
                <option value="Lainnya" {{ old('type', $loker->type) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Gaji / Remunerasi (Bisa Nominal Tunggal atau Kisaran Gaji)</label>
            <input type="text" name="salary" value="{{ old('salary', $loker->salary) }}" onblur="formatSalary(this)" placeholder="Contoh: 180000 atau 250000 - 450000" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">
            <small style="color: #666;">Bisa ketik angka tunggal (contoh: <code>180000</code>) atau kisaran gaji (contoh: <code>250000 - 450000</code>). Format Yen akan otomatis dirapikan.</small>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Deskripsi Pekerjaan *</label>
            <textarea name="description" rows="5" required style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">{{ old('description', $loker->description) }}</textarea>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Persyaratan / Syarat Khusus</label>
            <textarea name="requirements" rows="5" style="width: 100%; padding: 0.8rem; border: 1px solid #ccc; border-radius: 4px;">{{ old('requirements', $loker->requirements) }}</textarea>
        </div>

        <!-- Opsi Terjemahan Bahasa Jepang -->
        <details style="margin-bottom: 1.5rem; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 6px; padding: 1rem;">
            <summary style="font-weight: 600; color: #1e293b; cursor: pointer;">
                🇯🇵 Terjemahan Bahasa Jepang (Opsional — Otomatis Diterjemahkan jika Dikosongkan)
            </summary>
            <div style="margin-top: 1rem;">
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.9rem;">Judul Posisi (Jepang)</label>
                    <input type="text" name="title_ja" value="{{ old('title_ja', $loker->title_ja) }}" placeholder="Otomatis diterjemahkan jika dikosongkan" style="width: 100%; padding: 0.7rem; border: 1px solid #ccc; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.9rem;">Lokasi (Jepang)</label>
                    <input type="text" name="location_ja" value="{{ old('location_ja', $loker->location_ja) }}" placeholder="Contoh: 東京都 (Otomatis diterjemahkan jika dikosongkan)" style="width: 100%; padding: 0.7rem; border: 1px solid #ccc; border-radius: 4px;">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.9rem;">Deskripsi Pekerjaan (Jepang)</label>
                    <textarea name="description_ja" rows="4" placeholder="Otomatis diterjemahkan jika dikosongkan" style="width: 100%; padding: 0.7rem; border: 1px solid #ccc; border-radius: 4px;">{{ old('description_ja', $loker->description_ja) }}</textarea>
                </div>
                <div>
                    <label style="display: block; margin-bottom: 0.4rem; font-weight: 500; font-size: 0.9rem;">Persyaratan (Jepang)</label>
                    <textarea name="requirements_ja" rows="4" placeholder="Otomatis diterjemahkan jika dikosongkan" style="width: 100%; padding: 0.7rem; border: 1px solid #ccc; border-radius: 4px;">{{ old('requirements_ja', $loker->requirements_ja) }}</textarea>
                </div>
            </div>
        </details>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: flex; align-items: center; gap: 0.5rem; font-weight: 500; cursor: pointer;">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $loker->is_active) ? 'checked' : '' }}>
                Tampilkan loker ini di halaman utama (Aktif)
            </label>
        </div>

        <div>
            <button type="submit" style="background-color: #f59e0b; color: white; border: none; padding: 1rem 2rem; border-radius: 4px; font-weight: bold; cursor: pointer;">Perbarui Info Loker</button>
        </div>
    </form>
</div>

<script>
function formatSalary(input) {
    let val = input.value.trim();
    if (!val) return;

    if (val.includes('-') || val.includes('~')) {
        let sep = val.includes('-') ? '-' : '~';
        let parts = val.split(sep);
        let num1 = parts[0].replace(/[^0-9]/g, '');
        let num2 = parts[1] ? parts[1].replace(/[^0-9]/g, '') : '';

        if (num1 && num2) {
            input.value = '¥ ' + parseInt(num1, 10).toLocaleString('ja-JP') + ' - ¥ ' + parseInt(num2, 10).toLocaleString('ja-JP');
        } else if (num1) {
            input.value = '¥ ' + parseInt(num1, 10).toLocaleString('ja-JP') + ' - ';
        }
    } else {
        let num = val.replace(/[^0-9]/g, '');
        if (num) {
            input.value = '¥ ' + parseInt(num, 10).toLocaleString('ja-JP');
        }
    }
}
</script>
@endsection
