@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Kelola Info Loker</h2>
    <a href="{{ route('admin.lokers.create') }}" style="background-color: var(--primary-color); color: white; padding: 0.5rem 1rem; text-decoration: none; border-radius: 5px;">+ Tambah Loker</a>
</div>

<div style="background: white; padding: 1.5rem; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; text-align: left;">
                <th style="padding: 1rem;">ID</th>
                <th style="padding: 1rem;">Posisi</th>
                <th style="padding: 1rem;">Perusahaan</th>
                <th style="padding: 1rem;">Tipe</th>
                <th style="padding: 1rem;">Status</th>
                <th style="padding: 1rem;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($lokers as $loker)
            <tr style="border-bottom: 1px solid #eee;" @if($loker->created_at && $loker->created_at->diffInMinutes(now()) < 5) class="new-row" @endif>
                <td style="padding: 1rem;">{{ $loker->id }}</td>
                <td style="padding: 1rem;">
                    {{ $loker->title }}
                    @if($loker->created_at && $loker->created_at->diffInMinutes(now()) < 5)
                        <span class="new-badge">BARU</span>
                    @endif
                </td>
                <td style="padding: 1rem;">{{ $loker->company ?? '-' }}</td>
                <td style="padding: 1rem;">{{ $loker->type }}</td>
                <td style="padding: 1rem;">
                    @if($loker->is_active)
                        <span style="background-color: #22c55e; color: white; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Aktif</span>
                    @else
                        <span style="background-color: #ef4444; color: white; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Tidak Aktif</span>
                    @endif
                </td>
                <td style="padding: 1rem;">
                    <div style="display: flex; gap: 0.5rem;">
                        <a href="{{ route('admin.lokers.edit', $loker->id) }}" style="background-color: #f59e0b; color: white; padding: 0.3rem 0.8rem; text-decoration: none; border-radius: 4px; font-size: 0.9rem;">Edit</a>
                        <form action="{{ route('admin.lokers.destroy', $loker->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus loker ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background-color: #ef4444; color: white; border: none; padding: 0.3rem 0.8rem; border-radius: 4px; font-size: 0.9rem; cursor: pointer;">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="padding: 2rem; text-align: center; color: #666;">Belum ada info loker yang ditambahkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
<div style="margin-top: 2rem;">{{ $lokers->links() }}</div>
</div>
@endsection


