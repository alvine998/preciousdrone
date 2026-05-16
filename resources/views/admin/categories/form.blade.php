@extends('admin.layout')

@section('title', $mode === 'create' ? 'Tambah Kategori' : 'Edit Kategori')
@section('page_title', $mode === 'create' ? 'Tambah Kategori' : 'Edit Kategori')
@section('breadcrumb', 'Kategori › ' . ($mode === 'create' ? 'Baru' : $category->name))

@section('content')

<div style="max-width:520px">
    <div class="card">
        <form method="POST" action="{{ $mode === 'create' ? route('admin.categories.store') : route('admin.categories.update', $category) }}">
            @csrf
            @if($mode === 'edit') @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Nama Kategori</label>
                <input type="text" name="name" id="cat-name" class="form-input"
                    value="{{ old('name', $category->name ?? '') }}" required
                    placeholder="Misal: Landscape, Wedding, Urban"
                    oninput="autoSlug()">
            </div>

            <div class="form-group">
                <label class="form-label">Slug <span style="font-weight:400;color:#aaa">(URL-friendly, otomatis terisi)</span></label>
                <input type="text" name="slug" id="cat-slug" class="form-input"
                    value="{{ old('slug', $category->slug ?? '') }}"
                    placeholder="misal: landscape">
                <div class="form-hint">Digunakan untuk filter URL. Hanya huruf kecil, angka, dan tanda hubung.</div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-input" min="0"
                        value="{{ old('sort_order', $category->sort_order ?? 0) }}">
                </div>
                <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:.2rem">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }}>
                        <label for="is_active">Aktif</label>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:.75rem;margin-top:1rem">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ $mode === 'create' ? 'Simpan Kategori' : 'Perbarui Kategori' }}
                </button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let slugEdited = {{ $mode === 'edit' ? 'true' : 'false' }};
    const slugInput = document.getElementById('cat-slug');
    slugInput.addEventListener('input', () => slugEdited = true);

    function autoSlug() {
        if (slugEdited) return;
        const name = document.getElementById('cat-name').value;
        slugInput.value = name
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .trim()
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-');
    }
</script>
@endpush

@endsection
