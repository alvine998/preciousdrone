<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Precious Drone CMS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Inter',sans-serif;background:linear-gradient(145deg,#1a568f 0%,#2b85c8 60%,#5cb3e8 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem}
        .login-card{background:#fff;border-radius:20px;padding:3rem;width:100%;max-width:420px;box-shadow:0 20px 60px rgba(0,0,0,.2)}
        .login-logo{text-align:center;margin-bottom:2rem}
        .login-logo-icon{width:64px;height:64px;background:#3b8fd4;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:1.75rem;margin-bottom:1rem}
        .login-title{font-size:1.3rem;font-weight:800;color:#0d2a45;margin-bottom:.25rem}
        .login-sub{font-size:.85rem;color:#5a7a9a}
        .form-group{margin-bottom:1.25rem}
        .form-label{display:block;font-size:.82rem;font-weight:600;color:#5a7a9a;margin-bottom:.4rem}
        .input-wrap{position:relative}
        .input-icon{position:absolute;left:.9rem;top:50%;transform:translateY(-50%);color:#a0b8cc;font-size:.875rem}
        .form-input{width:100%;background:#f8fbfe;border:1.5px solid #c8dff0;border-radius:8px;padding:.7rem .9rem .7rem 2.5rem;color:#0d2a45;font-family:'Inter',sans-serif;font-size:.9rem;outline:none;transition:border-color .2s,box-shadow .2s}
        .form-input:focus{border-color:#3b8fd4;box-shadow:0 0 0 3px rgba(59,143,212,.1);background:#fff}
        .btn-login{width:100%;background:#3b8fd4;color:#fff;border:none;padding:.85rem;border-radius:8px;font-family:'Inter',sans-serif;font-weight:700;font-size:.95rem;cursor:pointer;transition:background .2s;margin-top:.5rem}
        .btn-login:hover{background:#2675b5}
        .error-msg{background:#fef2f2;border:1px solid #fecaca;color:#dc2626;padding:.75rem 1rem;border-radius:8px;font-size:.82rem;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem}
        .back-link{display:block;text-align:center;margin-top:1.5rem;font-size:.82rem;color:#5a7a9a;text-decoration:none}
        .back-link:hover{color:#3b8fd4}
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <div class="login-logo-icon"><i class="fas fa-helicopter"></i></div>
            <div class="login-title">Precious Drone CMS</div>
            <div class="login-sub">Masuk ke panel admin</div>
        </div>

        @if($errors->any())
            <div class="error-msg"><i class="fas fa-exclamation-circle"></i> {{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">Email Admin</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" name="email" class="form-input" placeholder="admin@preciousdrone.id" value="{{ old('email') }}" required autofocus>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" name="password" class="form-input" placeholder="••••••••" required>
                </div>
            </div>
            <button type="submit" class="btn-login"><i class="fas fa-sign-in-alt"></i> &nbsp;Masuk</button>
        </form>

        <a href="{{ url('/') }}" class="back-link"><i class="fas fa-arrow-left"></i> Kembali ke website</a>
    </div>
</body>
</html>
