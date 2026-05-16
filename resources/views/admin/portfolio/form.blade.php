@extends('admin.layout')

@section('title', $mode === 'create' ? 'Tambah Portofolio' : 'Edit Portofolio')
@section('page_title', $mode === 'create' ? 'Tambah Item Portofolio' : 'Edit Item Portofolio')
@section('breadcrumb', 'Portofolio › ' . ($mode === 'create' ? 'Baru' : $item->name))

@section('content')

<div style="max-width:700px">
    <div class="card">
        <form method="POST" action="{{ $mode === 'create' ? route('admin.portfolio.store') : route('admin.portfolio.update', $item) }}">
            @csrf
            @if($mode === 'edit') @method('PUT') @endif

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Item</label>
                    <input type="text" name="name" class="form-input"
                        value="{{ old('name', $item->name ?? '') }}" required placeholder="Misal: Bromo Sunrise">
                </div>
                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">— Pilih Kategori —</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}"
                            {{ old('category_id', $item->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                        @endforeach
                    </select>
                    @if($categories->isEmpty())
                        <div class="form-hint" style="color:#dc2626">
                            Belum ada kategori. <a href="{{ route('admin.categories.create') }}" target="_blank">Tambah kategori dulu</a>.
                        </div>
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Icon (Font Awesome class)</label>
                <input type="text" name="icon" class="form-input" id="icon-input"
                    value="{{ old('icon', $item->icon ?? 'fas fa-mountain') }}"
                    placeholder="fas fa-mountain" required>
                <div class="form-hint">Contoh: <code>fas fa-mountain</code>, <code>fas fa-city</code>, <code>fas fa-tree</code></div>
                <div class="icon-preview" id="icon-preview">
                    <i id="icon-el" class="{{ old('icon', $item->icon ?? 'fas fa-mountain') }}"></i>
                </div>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Warna Gradient Awal (bg_from)</label>
                    <div style="display:flex;gap:.5rem;align-items:center">
                        <input type="color" id="color-from-picker" value="{{ old('bg_from', $item->bg_from ?? '#1a4a7a') }}"
                            style="width:44px;height:38px;border-radius:6px;border:1.5px solid #c8dff0;cursor:pointer;padding:2px"
                            oninput="document.getElementById('bg_from').value=this.value;updatePreview()">
                        <input type="text" name="bg_from" id="bg_from" class="form-input"
                            value="{{ old('bg_from', $item->bg_from ?? '#1a4a7a') }}" required placeholder="#1a4a7a"
                            oninput="document.getElementById('color-from-picker').value=this.value;updatePreview()">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">Warna Gradient Akhir (bg_to)</label>
                    <div style="display:flex;gap:.5rem;align-items:center">
                        <input type="color" id="color-to-picker" value="{{ old('bg_to', $item->bg_to ?? '#0d2a45') }}"
                            style="width:44px;height:38px;border-radius:6px;border:1.5px solid #c8dff0;cursor:pointer;padding:2px"
                            oninput="document.getElementById('bg_to').value=this.value;updatePreview()">
                        <input type="text" name="bg_to" id="bg_to" class="form-input"
                            value="{{ old('bg_to', $item->bg_to ?? '#0d2a45') }}" required placeholder="#0d2a45"
                            oninput="document.getElementById('color-to-picker').value=this.value;updatePreview()">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Pratinjau Gradient</label>
                <div id="gradient-preview" style="height:60px;border-radius:10px;background:linear-gradient(135deg,{{ old('bg_from',$item->bg_from??'#1a4a7a') }},{{ old('bg_to',$item->bg_to??'#0d2a45') }});display:flex;align-items:center;justify-content:center;color:#fff;font-size:1.5rem">
                    <i id="grad-icon" class="{{ old('icon', $item->icon ?? 'fas fa-mountain') }}"></i>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">
                    <i class="fab fa-youtube" style="color:#ff0000"></i>
                    URL Video YouTube <span style="font-weight:400;color:#aaa">(opsional)</span>
                </label>
                <input type="url" name="youtube_url" class="form-input" id="youtube-input"
                    value="{{ old('youtube_url', $item->youtube_url ?? '') }}"
                    placeholder="https://www.youtube.com/watch?v=...">
                <div class="form-hint">Tempel URL YouTube lengkap. Akan tampil sebagai tombol play di landing page.</div>
                @if(!empty(old('youtube_url', $item->youtube_url ?? '')))
                <div id="yt-preview" style="margin-top:.75rem">
                    @php
                        $ytUrl = old('youtube_url', $item->youtube_url ?? '');
                        preg_match('/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $ytUrl, $ytMatch);
                        $ytId = $ytMatch[1] ?? null;
                    @endphp
                    @if($ytId)
                    <img src="https://img.youtube.com/vi/{{ $ytId }}/hqdefault.jpg"
                        style="border-radius:8px;max-width:240px;border:2px solid #d6e8f5" alt="YouTube thumbnail">
                    @endif
                </div>
                @endif
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Urutan Tampil</label>
                    <input type="number" name="sort_order" class="form-input" min="0"
                        value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                </div>
                <div class="form-group" style="display:flex;align-items:flex-end;padding-bottom:.2rem">
                    <div>
                        <div class="form-check" style="margin-bottom:.5rem">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1"
                                {{ old('is_featured', $item->is_featured ?? false) ? 'checked' : '' }}>
                            <label for="is_featured">Tampilkan sebagai Featured</label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                {{ old('is_active', $item->is_active ?? true) ? 'checked' : '' }}>
                            <label for="is_active">Aktif (tampil di website)</label>
                        </div>
                    </div>
                </div>
            </div>

            <div style="display:flex;gap:.75rem;margin-top:1rem">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> {{ $mode === 'create' ? 'Simpan Item' : 'Perbarui Item' }}
                </button>
                <a href="{{ route('admin.portfolio.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i> Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const iconInput = document.getElementById('icon-input');
    const iconEl = document.getElementById('icon-el');
    const gradIcon = document.getElementById('grad-icon');
    const gradPreview = document.getElementById('gradient-preview');
    iconInput.addEventListener('input', () => {
        const cls = iconInput.value.trim() || 'fas fa-question';
        iconEl.className = cls;
        gradIcon.className = cls;
    });
    function updatePreview() {
        const from = document.getElementById('bg_from').value;
        const to = document.getElementById('bg_to').value;
        gradPreview.style.background = `linear-gradient(135deg,${from},${to})`;
    }

    // YouTube thumbnail live preview
    const ytInput = document.getElementById('youtube-input');
    if (ytInput) {
        ytInput.addEventListener('input', () => {
            const val = ytInput.value;
            const m = val.match(/(?:v=|youtu\.be\/)([a-zA-Z0-9_-]{11})/);
            let preview = document.getElementById('yt-preview');
            if (!preview) {
                preview = document.createElement('div');
                preview.id = 'yt-preview';
                preview.style.marginTop = '.75rem';
                ytInput.parentNode.appendChild(preview);
            }
            if (m) {
                preview.innerHTML = `<img src="https://img.youtube.com/vi/${m[1]}/hqdefault.jpg"
                    style="border-radius:8px;max-width:240px;border:2px solid #d6e8f5" alt="YouTube thumbnail">`;
            } else {
                preview.innerHTML = '';
            }
        });
    }
</script>
@endpush

@endsection
