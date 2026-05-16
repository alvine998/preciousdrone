@extends('admin.layout')

@section('title', 'Layanan')
@section('page_title', 'Layanan')
@section('breadcrumb', 'Kelola paket layanan drone')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Layanan ({{ $services->count() }})</div>
        <a href="{{ route('admin.services.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Layanan</a>
    </div>

    @if($services->isEmpty())
        <p style="color:#5a7a9a;font-size:.875rem;text-align:center;padding:2rem 0">Belum ada layanan. <a href="{{ route('admin.services.create') }}" style="color:#3b8fd4">Tambah sekarang</a>.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Judul</th>
                        <th>Harga</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                    <tr>
                        <td><i class="{{ $service->icon }} td-icon"></i></td>
                        <td>
                            <div style="font-weight:600">{{ $service->title }}</div>
                            <div style="font-size:.78rem;color:#5a7a9a;margin-top:.1rem">{{ Str::limit($service->description, 60) }}</div>
                        </td>
                        <td>{{ $service->price ?? '—' }}</td>
                        <td>{{ $service->sort_order }}</td>
                        <td>
                            @if($service->is_active)
                                <span class="badge badge-green"><i class="fas fa-circle" style="font-size:.5rem"></i> Aktif</span>
                            @else
                                <span class="badge badge-red"><i class="fas fa-circle" style="font-size:.5rem"></i> Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.services.edit', $service) }}" class="btn btn-secondary btn-sm"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Hapus layanan ini?')">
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
