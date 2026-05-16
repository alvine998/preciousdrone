@extends('admin.layout')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('breadcrumb', 'Selamat datang di Precious Drone CMS')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-concierge-bell"></i></div>
        <div>
            <div class="stat-number">{{ $stats['services'] }}</div>
            <div class="stat-label">Total Layanan</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-images"></i></div>
        <div>
            <div class="stat-number">{{ $stats['portfolio'] }}</div>
            <div class="stat-label">Item Portofolio</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-certificate"></i></div>
        <div>
            <div class="stat-number">{{ $stats['licenses'] }}</div>
            <div class="stat-label">Lisensi &amp; Sertifikasi</div>
        </div>
    </div>
</div>

<div class="quick-actions">
    <a href="{{ route('admin.services.create') }}" class="quick-action-card">
        <div class="quick-action-icon"><i class="fas fa-plus"></i></div>
        <div>
            <div class="quick-action-text">Tambah Layanan</div>
            <div class="quick-action-sub">Tambah paket baru</div>
        </div>
    </a>
    <a href="{{ route('admin.portfolio.create') }}" class="quick-action-card">
        <div class="quick-action-icon"><i class="fas fa-plus"></i></div>
        <div>
            <div class="quick-action-text">Tambah Portofolio</div>
            <div class="quick-action-sub">Tambah karya baru</div>
        </div>
    </a>
    <a href="{{ route('admin.settings') }}" class="quick-action-card">
        <div class="quick-action-icon"><i class="fas fa-sliders"></i></div>
        <div>
            <div class="quick-action-text">Pengaturan Situs</div>
            <div class="quick-action-sub">Ubah teks & konten</div>
        </div>
    </a>
</div>

<div class="card">
    <div class="card-header">
        <div class="card-title">Navigasi Cepat</div>
    </div>
    <p style="font-size:.875rem;color:#5a7a9a;line-height:1.7">
        Gunakan menu di sidebar kiri untuk mengelola semua konten landing page. Setiap perubahan akan langsung terlihat di website.
    </p>
    <div style="margin-top:1.25rem;display:flex;gap:.75rem;flex-wrap:wrap">
        <a href="{{ route('admin.services.index') }}" class="btn btn-secondary"><i class="fas fa-concierge-bell"></i> Kelola Layanan</a>
        <a href="{{ route('admin.portfolio.index') }}" class="btn btn-secondary"><i class="fas fa-images"></i> Kelola Portofolio</a>
        <a href="{{ route('admin.licenses.index') }}" class="btn btn-secondary"><i class="fas fa-certificate"></i> Kelola Lisensi</a>
        <a href="{{ route('admin.settings') }}" class="btn btn-secondary"><i class="fas fa-sliders"></i> Pengaturan</a>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-primary"><i class="fas fa-external-link-alt"></i> Lihat Website</a>
    </div>
</div>

@endsection
