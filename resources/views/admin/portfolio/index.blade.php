@extends('admin.layout')

@section('title', 'Portofolio')
@section('page_title', 'Portofolio')
@section('breadcrumb', 'Kelola item portofolio drone')

@section('content')

<div class="card">
    <div class="card-header">
        <div class="card-title">Daftar Portofolio ({{ $items->count() }})</div>
        <a href="{{ route('admin.portfolio.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Item</a>
    </div>

    @if($items->isEmpty())
        <p style="color:#5a7a9a;font-size:.875rem;text-align:center;padding:2rem 0">Belum ada item portofolio. <a href="{{ route('admin.portfolio.create') }}" style="color:#3b8fd4">Tambah sekarang</a>.</p>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Icon</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Gradient</th>
                        <th>Video</th>
                        <th>Featured</th>
                        <th>Urutan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td>
                            <div style="width:36px;height:36px;border-radius:8px;background:linear-gradient(135deg,{{ $item->bg_from }},{{ $item->bg_to }});display:flex;align-items:center;justify-content:center;color:#fff">
                                <i class="{{ $item->icon }}" style="font-size:.9rem"></i>
                            </div>
                        </td>
                        <td style="font-weight:600">{{ $item->name }}</td>
                        <td><span class="badge badge-blue">{{ $item->category?->name ?? $item->category ?? '—' }}</span></td>
                        <td>
                            <div style="display:flex;align-items:center;gap:.4rem;font-size:.75rem;color:#5a7a9a">
                                <span style="display:inline-block;width:14px;height:14px;background:{{ $item->bg_from }};border-radius:3px;border:1px solid #e2ecf5"></span>
                                {{ $item->bg_from }}
                                &rarr;
                                <span style="display:inline-block;width:14px;height:14px;background:{{ $item->bg_to }};border-radius:3px;border:1px solid #e2ecf5"></span>
                                {{ $item->bg_to }}
                            </div>
                        </td>
                        <td>
                            @if($item->youtube_url)
                                @php
                                    preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $item->youtube_url, $m);
                                    $ytId = $m[1] ?? null;
                                @endphp
                                <a href="{{ $item->youtube_url }}" target="_blank" rel="noopener"
                                   style="display:inline-flex;align-items:center;gap:.3rem;color:#ff0000;font-size:.8rem;font-weight:600;text-decoration:none">
                                    <i class="fab fa-youtube" style="font-size:1rem"></i>
                                    @if($ytId)<img src="https://img.youtube.com/vi/{{ $ytId }}/hqdefault.jpg" style="height:28px;border-radius:4px;margin-left:.25rem">@endif
                                </a>
                            @else
                                <span style="color:#aaa;font-size:.8rem">—</span>
                            @endif
                        </td>
                        <td>
                            @if($item->is_featured)
                                <span class="badge badge-blue"><i class="fas fa-star" style="font-size:.65rem"></i> Featured</span>
                            @else
                                <span style="color:#aaa;font-size:.8rem">—</span>
                            @endif
                        </td>
                        <td>{{ $item->sort_order }}</td>
                        <td>
                            @if($item->is_active)
                                <span class="badge badge-green"><i class="fas fa-circle" style="font-size:.5rem"></i> Aktif</span>
                            @else
                                <span class="badge badge-red"><i class="fas fa-circle" style="font-size:.5rem"></i> Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-btns">
                                <a href="{{ route('admin.portfolio.edit', $item) }}" class="btn btn-secondary btn-sm"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('admin.portfolio.destroy', $item) }}" onsubmit="return confirm('Hapus item ini?')">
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
