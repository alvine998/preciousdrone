@extends('admin.layout')

@section('title', $mode === 'create' ? 'Tambah Lisensi' : 'Edit Lisensi')
@section('page_title', $mode === 'create' ? 'Tambah Lisensi' : 'Edit Lisensi')
@section('breadcrumb', 'Lisensi › ' . ($mode === 'create' ? 'Baru' : $license->title))

@section('content')

<div style="max-width:700px">
    <div class="card">
        <form method="POST" action="{{ $mode === 'create' ? route('admin.licenses.store') : route('admin.licenses.update', $license) }}">
            @csrf
            @if($mode === 'edit') @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Icon (Font Awesome class)</label>
                <input type="text" name="icon" class="form-input" id="icon-input"
                    value="{{ old('icon', $license->icon ?? 'fas fa-certificate') }}"
                    placeholder="fas fa-certificate" required>
                <div class="form-hint">Contoh: <code>fas fa-certificate</code>, <code>fas fa-shield-alt</code>, <code>fas fa-check-circle</code></div>
                <div class="icon-preview" id="icon-preview">
                    <i id="icon-el" class="{{ old('icon', $license->icon ?? 'fas fa-certificate') }}"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Judul Lisensi</label>
                <input type="text" name="title" class="form-input"
                    value="{{ old('title', $license->title ?? '') }}" required placeholder="Misal: KNPU Certified Pilot">
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-textarea" required placeholder="Jelaskan lisensi atau sertifikasi ini...">{{ old('description', $license->description ?? '') }}</textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-input" min="0"
                        value="{{ old('sort_order', $license->sort_order ?? 0) }}">
                </div>
                <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:.2rem">
                    <div class="form-check">
                        <input type="checkbox" name="is_active" id="is_active" value="1"
                            {{ old('is_active', $license->is_active ?? true) ? 'checked' : '' }}>
                        <label for="is_active">Aktif (tampil di website)</label>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:.75rem;margin-top:1rem">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ $mode === 'create' ? 'Simpan Lisensi' : 'Perbarui Lisensi' }}
                </button>
                <a href="{{ route('admin.licenses.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const iconInput = document.getElementById('icon-input');
    const iconEl = document.getElementById('icon-el');
    iconInput.addEventListener('input', () => {
        iconEl.className = iconInput.value.trim() || 'fas fa-question';
    });
</script>
@endpush

@endsection
