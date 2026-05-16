@extends('admin.layout')

@section('title', 'Kategori')
@section('page_title', 'Kategori Portofolio')
@section('breadcrumb', 'Kelola kategori item portofolio')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Kategori ({{ $categories->count() }})</div>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</a>
    </div>

    @if($categories->isEmpty())
        <p style="color:#5a7a9a;font-size:.875rem;text-align:center;padding:2rem 0">Belum ada kategori. <a href="{{ route('admin.categories.create') }}" style="color:#3b8fd4">Tambah sekarang</a>.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Slug</th>
                        <th>Jumlah Portofolio</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td style="font-weight:600">{{ $category->name }}</td>
                        <td><code style="font-size:.78rem;background:#f0f7fc;padding:.2rem .5rem;border-radius:4px;color:#5a7a9a">{{ $category->slug }}</code></td>
                        <td>
                            <span class="badge badge-blue">{{ $category->portfolio_items_count }} item</span>
                        </td>
                        <td>{{ $category->sort_order }}</td>
                        <td>
                            @if($category->is_active)
                                <span class="badge badge-green"><i class="fas fa-circle" style="font-size:.5rem"></i> Aktif</span>
                            @else
                                <span class="badge badge-red"><i class="fas fa-circle" style="font-size:.5rem"></i> Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary btn-sm"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                    onsubmit="return confirm('Hapus kategori ini? Portofolio yang menggunakan kategori ini akan kehilangan kategorinya.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" {{ $category->portfolio_items_count > 0 ? 'title="Ada portofolio yang menggunakan kategori ini"' : '' }}>
                                        <i class="fas fa-trash"></i>
                                    </button>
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
