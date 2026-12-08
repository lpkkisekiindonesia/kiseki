@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem;">
    <div>
        <h1 style="color: var(--dark-bg); font-size: 1.8rem; margin: 0 0 0.25rem 0;">Kelola Testimoni Alumni</h1>
        <p style="color: var(--text-muted); margin: 0; font-size: 0.95rem;">
            Tambahkan kisah sukses dan testimoni alumni yang telah berangkat ke Jepang agar tampil di halaman beranda.
        </p>
    </div>
    <a href="{{ route('admin.testimonials.create') }}" class="btn" style="background-color: var(--primary-color); color: white; padding: 0.7rem 1.35rem; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
        <i class="fas fa-plus"></i> Tambah Testimoni Alumni
    </a>
</div>

<div style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow-x: auto;">
    <table class="admin-table" style="margin: 0;">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Nama & Periode</th>
                <th>Penempatan / Status</th>
                <th>Kutipan Testimoni</th>
                <th>Status</th>
                <th style="min-width: 160px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($testimonials as $item)
            <tr>
                <td>
                    <img src="{{ $item->photo_url }}" alt="{{ $item->name }}"
                        style="width: 58px; height: 58px; border-radius: 50%; object-fit: cover; object-position: center top; border: 2px solid #e2e8f0;">
                </td>
                <td>
                    <strong>{{ $item->name }}</strong>
                    @if($item->period)
                        <div style="font-size: 0.82rem; color: var(--text-muted); margin-top: 0.2rem;">
                            <i class="far fa-calendar-alt"></i> {{ $item->period }}
                        </div>
                    @endif
                    <div style="color: #f59e0b; font-size: 0.8rem; margin-top: 0.2rem;">
                        @for($s = 1; $s <= 5; $s++)
                            <i class="fas fa-star" style="opacity: {{ $s <= $item->rating ? '1' : '0.25' }};"></i>
                        @endfor
                    </div>
                </td>
                <td style="max-width: 240px;">{{ $item->role }}</td>
                <td style="max-width: 300px; font-size: 0.9rem; color: #475569;">
                    "{{ Str::limit($item->quote, 110) }}"
                </td>
                <td>
                    @if($item->is_active)
                        <span style="display: inline-block; padding: 0.25rem 0.7rem; background: #dcfce7; color: #166534; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Aktif</span>
                    @else
                        <span style="display: inline-block; padding: 0.25rem 0.7rem; background: #f1f5f9; color: #64748b; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">Disembunyikan</span>
                    @endif
                </td>
                <td style="white-space: nowrap;">
                    <a href="{{ route('admin.testimonials.edit', $item->id) }}">Edit</a>
                    <form action="{{ route('admin.testimonials.destroy', $item->id) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Hapus testimoni dari {{ addslashes($item->name) }}?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 2.5rem; color: var(--text-muted);">
                    Belum ada data testimoni alumni. Klik tombol <strong>Tambah Testimoni Alumni</strong> di atas untuk menambahkan.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div style="margin-top: 1.5rem;">{{ $testimonials->links() }}</div>
@endsection
