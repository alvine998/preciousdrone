@extends('admin.layout')

@section('title', 'Lisensi')
@section('page_title', 'Lisensi & Sertifikasi')
@section('breadcrumb', 'Kelola lisensi dan sertifikasi')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Lisensi ({{ $licenses->count() }})</div>
        <a href="{{ route('admin.licenses.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Lisensi</a>
    </div>

    @if($licenses->isEmpty())
        <p style="color:#5a7a9a;font-size:.875rem;text-align:center;padding:2rem 0">Belum ada lisensi. <a href="{{ route('admin.licenses.create') }}" style="color:#3b8fd4">Tambah sekarang</a>.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($licenses as $license)
                    <tr>
                        <td><i class="{{ $license->icon }} td-icon"></i></td>
                        <td style="font-weight:600">{{ $license->title }}</td>
                        <td style="font-size:.82rem;color:#5a7a9a">{{ Str::limit($license->description, 70) }}</td>
                        <td>{{ $license->sort_order }}</td>
                        <td>
                            @if($license->is_active)
                                <span class="badge badge-green"><i class="fas fa-circle" style="font-size:.5rem"></i> Aktif</span>
                            @else
                                <span class="badge badge-red"><i class="fas fa-circle" style="font-size:.5rem"></i> Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.licenses.edit', $license) }}" class="btn btn-secondary btn-sm"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.licenses.destroy', $license) }}" onsubmit="return confirm('Hapus lisensi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

@endsection
