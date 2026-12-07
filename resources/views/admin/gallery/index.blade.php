@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Kelola Galeri Event</h2>
    <a href="{{ route('admin.gallery.create') }}" class="btn">+ Tambah Foto</a>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Tanggal</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($galleries as $item)
        <tr @if($item->created_at && $item->created_at->diffInMinutes(now()) < 5) class="new-row" @endif>
            <td>
                @php
                    $extension = strtolower(pathinfo($item->image_path, PATHINFO_EXTENSION));
                    $isVideo = in_array($extension, ['mp4', 'mov', 'avi']);
                @endphp
                @if($isVideo)
                    <video src="{{ asset('storage/' . $item->image_path) }}" width="80" style="border-radius: 4px;" muted></video>
                @else
                    <img src="{{ asset('storage/' . $item->image_path) }}" width="80" style="border-radius: 4px;">
                @endif
            </td>
            <td>
                {{ $item->title ?? '-' }}
                @if($item->created_at && $item->created_at->diffInMinutes(now()) < 5)
                    <span class="new-badge">BARU</span>
                @endif
            </td>
            <td>{{ $item->date ? date('d M Y', strtotime($item->date)) : '-' }}</td>
            <td>
                <a href="{{ route('admin.gallery.edit', $item->id) }}" style="color: blue; text-decoration: underline; margin-right: 1rem;">Edit</a>
                <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus foto ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: red; cursor: pointer; text-decoration: underline; padding: 0;">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="4" style="text-align: center;">Belum ada data galeri.</td>
        </tr>
        @endforelse
    </tbody>
</table>
<div style="margin-top: 2rem;">{{ $galleries->links() }}</div>
@endsection


