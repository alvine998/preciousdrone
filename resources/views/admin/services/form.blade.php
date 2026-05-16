@extends('admin.layout')

@section('title', $mode === 'create' ? 'Tambah Layanan' : 'Edit Layanan')
@section('page_title', $mode === 'create' ? 'Tambah Layanan' : 'Edit Layanan')
@section('breadcrumb', 'Layanan › ' . ($mode === 'create' ? 'Baru' : $service->title))

@section('content')

<div style="max-width:700px">
    <div class="card">
        <form method="POST" action="{{ $mode === 'create' ? route('admin.services.store') : route('admin.services.update', $service) }}">
            @csrf
            @if($mode === 'edit') @method('PUT') @endif

            <div class="form-group">
                <label class="form-label">Icon (Font Awesome class)</label>
                <input type="text" name="icon" class="form-input" id="icon-input"
                    value="{{ old('icon', $service->icon ?? 'fas fa-drone') }}"
                    placeholder="fas fa-drone" required>
                <div class="form-hint">Contoh: <code>fas fa-camera</code>, <code>fas fa-drone</code>, <code>fas fa-mountain</code></div>
                <div class="icon-preview" id="icon-preview"><i id="icon-el" class="{{ old('icon', $service->icon ?? 'fas fa-drone') }}"></i></div>
            </div>

            <div class="form-group">
                <label class="form-label">Judul Layanan</label>
                <input type="text" name="title" class="form-input"
                    value="{{ old('title', $service->title ?? '') }}" required placeholder="Misal: Aerial Photography">
            </div>

            <div class="form-group">
                <label class="form-label">Deskripsi</label>
                <textarea name="description" class="form-textarea" required placeholder="Deskripsikan layanan ini...">{{ old('description', $service->description ?? '') }}</textarea>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Harga <span style="font-weight:400;color:#aaa">(opsional)</span></label>
                    <input type="text" name="price" class="form-input"
                        value="{{ old('price', $service->price ?? '') }}" placeholder="Misal: Mulai dari Rp 500.000">
                </div>
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-input" min="0"
                        value="{{ old('sort_order', $service->sort_order ?? 0) }}">
                </div>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" name="is_active" id="is_active" value="1"
                        {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
                    <label for="is_active">Aktifkan (tampil di website)</label>
                </div>
            </div>

            <div style="display:flex;gap:.75rem;margin-top:1rem">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ $mode === 'create' ? 'Simpan Layanan' : 'Perbarui Layanan' }}
                </button>
                <a href="{{ route('admin.services.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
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
