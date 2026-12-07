@extends('layouts.admin')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
    <h2>Kelola Pencapaian</h2>
    <a href="{{ route('admin.achievements.create') }}" class="btn">+ Tambah Pencapaian</a>
</div>

<table class="admin-table">
    <thead>
        <tr>
            <th>Gambar</th>
            <th>Judul</th>
            <th>Tahun</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($achievements as $item)
        <tr @if($item->created_at && $item->created_at->diffInMinutes(now()) < 5) class="new-row" @endif>
            <td>
                @php
                    $imgs = $item->all_images;
                @endphp
                @if(count($imgs) > 0)
                    <div style="position: relative; display: inline-block;">
                        <img src="{{ asset('storage/' . $imgs[0]) }}" alt="Gambar" width="80" height="55" style="border-radius: 6px; object-fit: cover; display: block;">
                        @if(count($imgs) > 1)
                            <span style="position: absolute; bottom: 3px; right: 3px; background: rgba(0,0,0,0.75); color: #fff; font-size: 0.65rem; padding: 1px 5px; border-radius: 3px; font-weight: bold;">
                                {{ count($imgs) }} foto
                            </span>
                        @endif
                    </div>
                @else
                    <span style="color: #94a3b8;">-</span>
                @endif
            </td>
            <td>
                <strong>{{ $item->title }}</strong>
                @if($item->created_at && $item->created_at->diffInMinutes(now()) < 5)
                    <span class="new-badge">BARU</span>
                @endif
            </td>
            <td>{{ $item->year ?? '-' }}</td>
            <td>{{ Str::limit($item->description, 50) }}</td>
            <td>
                <a href="{{ route('admin.achievements.edit', $item->id) }}" style="color: blue; text-decoration: underline; margin-right: 1rem;">Edit</a>
                <form action="{{ route('admin.achievements.destroy', $item->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus pencapaian ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="background: none; border: none; color: red; cursor: pointer; text-decoration: underline; padding: 0;">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" style="text-align: center;">Belum ada data pencapaian.</td>
        </tr>
        @endforelse
    </tbody>
</table>
<div style="margin-top: 2rem;">{{ $achievements->links() }}</div>
@endsection


