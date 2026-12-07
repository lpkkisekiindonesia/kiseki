@extends('layouts.admin')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.25rem;">
        <div>
            <h1 style="color: var(--dark-bg); font-size: 1.8rem; margin: 0 0 0.25rem 0;">Data Calon Siswa Terdaftar</h1>
            <p style="color: var(--text-muted); margin: 0; font-size: 0.95rem;">
                Total Pendaftar: <strong>{{ $registrations->total() }}</strong> calon siswa
                @if(request('q') || request('program'))
                    <span style="color: #2563eb; font-weight: 600;">(Hasil Filter)</span>
                @endif
            </p>
        </div>

        <a href="{{ route('admin.registrations.export', request()->only(['q', 'program'])) }}" class="btn" style="background-color: #16a34a; border-color: #16a34a; color: white; padding: 0.65rem 1.25rem; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; box-shadow: 0 2px 6px rgba(22, 163, 74, 0.25);">
            <i class="fas fa-file-excel"></i> Export ke Excel (.XLSX)
        </a>
    </div>

    <!-- Search & Program Filter Bar -->
    <form method="GET" action="{{ route('admin.registrations.index') }}" style="background: white; padding: 1rem 1.25rem; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.04); margin-bottom: 1.25rem; display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center;">
        <div style="flex: 1; min-width: 220px; position: relative;">
            <i class="fas fa-search" style="position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.9rem;"></i>
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama, email, atau nomor WA..."
                style="width: 100%; padding: 0.6rem 0.85rem 0.6rem 2.2rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.92rem; font-family: inherit;">
        </div>
        <div style="min-width: 240px;">
            <select name="program" style="width: 100%; padding: 0.6rem 0.85rem; border: 1px solid #cbd5e1; border-radius: 6px; font-size: 0.92rem; font-family: inherit; background: white; cursor: pointer;">
                <option value="">-- Semua Program --</option>
                @foreach($programs ?? [] as $prog)
                    <option value="{{ $prog }}" {{ request('program') == $prog ? 'selected' : '' }}>{{ $prog }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" style="background-color: var(--primary-color); color: white; border: none; padding: 0.62rem 1.2rem; border-radius: 6px; font-weight: 600; cursor: pointer; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 0.4rem;">
            <i class="fas fa-filter"></i> Filter
        </button>
        @if(request('q') || request('program'))
            <a href="{{ route('admin.registrations.index') }}" style="background-color: #f1f5f9; color: #475569; padding: 0.62rem 1rem; border-radius: 6px; font-weight: 600; text-decoration: none; font-size: 0.9rem;">
                Reset
            </a>
        @endif
    </form>

    <div style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow-x: auto;">
        <table class="admin-table" style="margin: 0;">
            <thead>
                <tr>
                    <th>Waktu Daftar</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon / WA</th>
                    <th>Program</th>
                    <th>Pesan</th>
                    <th style="min-width: 210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($registrations as $reg)
                @php
                    $rawPhone = preg_replace('/[^0-9]/', '', $reg->phone ?? '');
                    if (str_starts_with($rawPhone, '0')) {
                        $waPhone = '62' . substr($rawPhone, 1);
                    } elseif (str_starts_with($rawPhone, '8')) {
                        $waPhone = '62' . $rawPhone;
                    } else {
                        $waPhone = $rawPhone;
                    }
                    $waMessage = "Halo {$reg->name}, terima kasih telah mendaftar program {$reg->program} di LPK Kiseki Indonesia. Kami dari Tim Admin LPK Kiseki ingin mengonfirmasi pendaftaran Anda dan menginformasikan tahapan selanjutnya.";
                    $waUrl = "https://wa.me/{$waPhone}?text=" . urlencode($waMessage);
                @endphp
                <tr>
                    <td style="white-space: nowrap;">{{ $reg->created_at ? $reg->created_at->format('d M Y H:i') : '-' }}</td>
                    <td><strong>{{ $reg->name }}</strong></td>
                    <td><a href="mailto:{{ $reg->email }}" style="color: #2563eb; text-decoration: none;">{{ $reg->email }}</a></td>
                    <td style="white-space: nowrap;">{{ $reg->phone }}</td>
                    <td>
                        <span style="display: inline-block; padding: 0.25rem 0.65rem; background: #eff6ff; color: #1d4ed8; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                            {{ $reg->program }}
                        </span>
                    </td>
                    <td>{{ $reg->message ?: '-' }}</td>
                    <td>
                        <div style="display: flex; align-items: center; gap: 0.5rem; flex-wrap: wrap;">
                            @if($waPhone)
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer" class="btn" style="padding: 0.45rem 0.85rem; font-size: 0.8rem; background-color: #25D366; border-color: #25D366; color: white; text-decoration: none; border-radius: 5px; display: inline-flex; align-items: center; gap: 0.35rem; font-weight: 600;" title="Hubungi {{ $reg->name }} via WhatsApp">
                                <i class="fab fa-whatsapp" style="font-size: 0.95rem;"></i> Follow-Up WA
                            </a>
                            @endif

                            <form action="{{ route('admin.registrations.destroy', $reg->id) }}" method="POST" style="display:inline-block; margin: 0;" onsubmit="return confirm('Hapus data pendaftaran {{ addslashes($reg->name) }}?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="padding: 0.45rem 0.85rem; font-size: 0.8rem; background-color: #ef4444; border-color: #ef4444; color: white; border-radius: 5px; cursor: pointer;" title="Hapus Data">
                                    <i class="fas fa-trash-alt"></i> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
                @if(count($registrations) == 0)
                <tr>
                    <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 2.5rem;">Belum ada data pendaftaran.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div style="margin-top: 2rem;">{{ $registrations->links() }}</div>
@endsection
