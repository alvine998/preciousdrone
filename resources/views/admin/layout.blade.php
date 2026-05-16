<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Precious Drone CMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;background:#f0f4f8;color:#0d2a45;min-height:100vh;display:flex}

        /* SIDEBAR */
        .sidebar{width:250px;min-height:100vh;background:#0d2a45;display:flex;flex-direction:column;position:fixed;left:0;top:0;bottom:0;z-index:100}
        .sidebar-logo{padding:1.5rem;border-bottom:1px solid rgba(255,255,255,.08);display:flex;align-items:center;gap:.75rem}
        .sidebar-logo-icon{width:36px;height:36px;background:#3b8fd4;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem}
        .sidebar-logo-text{font-weight:800;font-size:1rem;color:#fff;line-height:1.2}
        .sidebar-logo-text small{display:block;font-size:.65rem;font-weight:500;color:rgba(255,255,255,.45);text-transform:uppercase;letter-spacing:1px}
        .sidebar-nav{flex:1;padding:1rem 0;overflow-y:auto}
        .sidebar-section{padding:.5rem 1.5rem .25rem;font-size:.65rem;font-weight:700;color:rgba(255,255,255,.3);text-transform:uppercase;letter-spacing:1.5px;margin-top:.5rem}
        .sidebar-nav a{display:flex;align-items:center;gap:.75rem;padding:.7rem 1.5rem;color:rgba(255,255,255,.55);text-decoration:none;font-size:.875rem;font-weight:500;transition:all .2s;border-left:3px solid transparent}
        .sidebar-nav a i{width:16px;text-align:center;font-size:.875rem}
        .sidebar-nav a:hover{color:#fff;background:rgba(255,255,255,.06);border-left-color:rgba(59,143,212,.5)}
        .sidebar-nav a.active{color:#fff;background:rgba(59,143,212,.15);border-left-color:#3b8fd4}
        .sidebar-footer{padding:1rem 1.5rem;border-top:1px solid rgba(255,255,255,.08)}
        .sidebar-footer a{display:flex;align-items:center;gap:.75rem;color:rgba(255,255,255,.45);text-decoration:none;font-size:.8rem;transition:color .2s}
        .sidebar-footer a:hover{color:#fff}

        /* MAIN */
        .main{margin-left:250px;flex:1;display:flex;flex-direction:column;min-height:100vh}
        .topbar{background:#fff;padding:1rem 2rem;border-bottom:1px solid #e2ecf5;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:50}
        .topbar-title{font-size:1rem;font-weight:700;color:#0d2a45}
        .topbar-breadcrumb{font-size:.78rem;color:#5a7a9a;margin-top:.1rem}
        .topbar-user{display:flex;align-items:center;gap:.75rem}
        .topbar-user-avatar{width:34px;height:34px;background:#3b8fd4;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.8rem;font-weight:700}
        .topbar-user-name{font-size:.85rem;font-weight:600;color:#0d2a45}
        .content{padding:2rem;flex:1}

        /* ALERTS */
        .alert{padding:.875rem 1.1rem;border-radius:8px;margin-bottom:1.5rem;font-size:.875rem;font-weight:500;display:flex;align-items:center;gap:.6rem}
        .alert-success{background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d}
        .alert-error{background:#fef2f2;border:1px solid #fecaca;color:#dc2626}

        /* CARDS */
        .card{background:#fff;border-radius:12px;border:1px solid #e2ecf5;padding:1.5rem;margin-bottom:1.5rem}
        .card-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem}
        .card-title{font-size:1rem;font-weight:700;color:#0d2a45}

        /* STATS */
        .stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:1.25rem;margin-bottom:2rem}
        .stat-card{background:#fff;border-radius:12px;border:1px solid #e2ecf5;padding:1.5rem;display:flex;align-items:center;gap:1.25rem}
        .stat-icon{width:52px;height:52px;border-radius:12px;background:#deeef9;display:flex;align-items:center;justify-content:center;color:#3b8fd4;font-size:1.3rem;flex-shrink:0}
        .stat-number{font-size:2rem;font-weight:800;color:#0d2a45;line-height:1}
        .stat-label{font-size:.78rem;color:#5a7a9a;margin-top:.25rem}

        /* TABLE */
        .table-wrap{overflow-x:auto}
        table{width:100%;border-collapse:collapse}
        thead{background:#f0f7fc}
        th{padding:.75rem 1rem;text-align:left;font-size:.75rem;color:#5a7a9a;font-weight:700;text-transform:uppercase;letter-spacing:.5px;white-space:nowrap}
        td{padding:.875rem 1rem;border-bottom:1px solid #f0f7fc;font-size:.875rem;color:#0d2a45;vertical-align:middle}
        tr:last-child td{border-bottom:none}
        tr:hover td{background:#f8fbfe}
        .td-icon{font-size:1.1rem;color:#3b8fd4}

        /* BUTTONS */
        .btn{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.2rem;border-radius:8px;font-size:.85rem;font-weight:600;text-decoration:none;cursor:pointer;border:none;transition:all .2s;font-family:'Inter',sans-serif}
        .btn-primary{background:#3b8fd4;color:#fff}
        .btn-primary:hover{background:#2675b5}
        .btn-danger{background:#dc2626;color:#fff}
        .btn-danger:hover{background:#b91c1c}
        .btn-secondary{background:#f0f7fc;color:#5a7a9a;border:1px solid #d6e8f5}
        .btn-secondary:hover{background:#deeef9;color:#0d2a45}
        .btn-sm{padding:.35rem .75rem;font-size:.78rem}

        /* BADGE */
        .badge{display:inline-flex;align-items:center;padding:.2rem .65rem;border-radius:999px;font-size:.72rem;font-weight:600}
        .badge-green{background:#f0fdf4;color:#15803d}
        .badge-red{background:#fef2f2;color:#dc2626}
        .badge-blue{background:#deeef9;color:#1a568f}

        /* FORMS */
        .form-group{margin-bottom:1.25rem}
        .form-label{display:block;font-size:.82rem;font-weight:600;color:#5a7a9a;margin-bottom:.4rem}
        .form-input,.form-select,.form-textarea{width:100%;background:#fff;border:1.5px solid #c8dff0;border-radius:8px;padding:.65rem .9rem;color:#0d2a45;font-family:'Inter',sans-serif;font-size:.9rem;outline:none;transition:border-color .2s,box-shadow .2s}
        .form-input:focus,.form-select:focus,.form-textarea:focus{border-color:#3b8fd4;box-shadow:0 0 0 3px rgba(59,143,212,.1)}
        .form-textarea{min-height:100px;resize:vertical}
        .form-grid{display:grid;grid-template-columns:1fr 1fr;gap:1rem}
        .form-grid-3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:1rem}
        .form-hint{font-size:.75rem;color:#5a7a9a;margin-top:.3rem}
        .form-check{display:flex;align-items:center;gap:.5rem}
        .form-check input[type=checkbox]{width:18px;height:18px;accent-color:#3b8fd4;cursor:pointer}
        .form-check label{font-size:.875rem;font-weight:500;color:#0d2a45;cursor:pointer}
        .icon-preview{display:inline-flex;align-items:center;justify-content:center;width:44px;height:44px;background:#deeef9;border-radius:8px;color:#3b8fd4;font-size:1.2rem;margin-top:.5rem}
        .section-divider{border:none;border-top:1px solid #e2ecf5;margin:2rem 0}

        /* ACTIONS */
        .action-btns{display:flex;gap:.4rem}

        /* QUICK ACTIONS */
        .quick-actions{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:2rem}
        .quick-action-card{background:#fff;border:1px solid #e2ecf5;border-radius:12px;padding:1.25rem;text-decoration:none;display:flex;align-items:center;gap:1rem;transition:border-color .2s,box-shadow .2s}
        .quick-action-card:hover{border-color:#3b8fd4;box-shadow:0 4px 20px rgba(59,143,212,.1)}
        .quick-action-icon{width:40px;height:40px;border-radius:10px;background:#deeef9;display:flex;align-items:center;justify-content:center;color:#3b8fd4;font-size:1rem;flex-shrink:0}
        .quick-action-text{font-size:.875rem;font-weight:600;color:#0d2a45}
        .quick-action-sub{font-size:.75rem;color:#5a7a9a}

        /* SETTINGS SECTIONS */
        .settings-section{margin-bottom:2rem}
        .settings-section-title{font-size:.9rem;font-weight:700;color:#3b8fd4;margin-bottom:1rem;padding-bottom:.5rem;border-bottom:2px solid #deeef9;display:flex;align-items:center;gap:.5rem}
    </style>
    @stack('styles')
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="sidebar-logo-icon"><i class="fas fa-helicopter"></i></div>
        <div class="sidebar-logo-text">
            Precious Drone
            <small>CMS Admin</small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-section">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="fas fa-chart-pie"></i> Dashboard
        </a>
        <div class="sidebar-section">Konten</div>
        <a href="{{ route('admin.services.index') }}" class="{{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
            <i class="fas fa-concierge-bell"></i> Layanan
        </a>
        <a href="{{ route('admin.portfolio.index') }}" class="{{ request()->routeIs('admin.portfolio.*') ? 'active' : '' }}">
            <i class="fas fa-images"></i> Portofolio
        </a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" style="padding-left:2.5rem;font-size:.82rem">
            <i class="fas fa-tags"></i> Kategori
        </a>
        <a href="{{ route('admin.licenses.index') }}" class="{{ request()->routeIs('admin.licenses.*') ? 'active' : '' }}">
            <i class="fas fa-certificate"></i> Lisensi
        </a>
        <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings') ? 'active' : '' }}">
            <i class="fas fa-sliders"></i> Pengaturan Situs
        </a>
        <div class="sidebar-section">Lainnya</div>
        <a href="{{ url('/') }}" target="_blank">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
    </nav>
    <div class="sidebar-footer">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" style="background:none;border:none;cursor:pointer;display:flex;align-items:center;gap:.75rem;color:rgba(255,255,255,.45);font-size:.8rem;font-family:'Inter',sans-serif;transition:color .2s;width:100%;padding:0" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.45)'">
                <i class="fas fa-sign-out-alt"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<div class="main">
    <header class="topbar">
        <div>
            <div class="topbar-title">@yield('page_title', 'Admin')</div>
            <div class="topbar-breadcrumb">@yield('breadcrumb', 'Precious Drone CMS')</div>
        </div>
        <div class="topbar-user">
            <div class="topbar-user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
            <div class="topbar-user-name">{{ auth()->user()->name }}</div>
        </div>
    </header>

    <main class="content">
        @if(session('success'))
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif

        @yield('content')
    </main>
</div>

@stack('scripts')
</body>
</html>
