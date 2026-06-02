<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login Admin — PT Hongfeng</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body style="margin:0;font-family:'Inter',sans-serif;background:linear-gradient(135deg,#111827,#7f1d1d);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:16px;">

<div style="width:100%;max-width:420px;">

    {{-- Logo --}}
    <div style="text-align:center;margin-bottom:32px;">
        <div style="width:64px;height:64px;background:#b91c1c;border-radius:16px;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
            <span style="color:white;font-weight:bold;font-size:24px;">HF</span>
        </div>
        <h1 style="color:white;font-weight:700;font-size:22px;margin:0 0 6px;">PT Hongfeng</h1>
        <p style="color:#9ca3af;font-size:13px;margin:0;">Administrator Panel</p>
    </div>

    {{-- Card --}}
    <div style="background:white;border-radius:16px;padding:32px;box-shadow:0 20px 60px rgba(0,0,0,0.3);">
        <h2 style="margin:0 0 24px;font-size:17px;font-weight:600;color:#111827;">Masuk ke Akun</h2>

        @if($errors->any())
        <div style="background:#fef2f2;border:1px solid #fecaca;color:#dc2626;font-size:13px;padding:12px 16px;border-radius:8px;margin-bottom:16px;">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('admin.login.post') }}" method="POST">
            @csrf

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;font-weight:500;color:#374151;margin-bottom:6px;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       placeholder="admin@hongfeng.com"
                       style="width:100%;border:1px solid #d1d5db;border-radius:10px;padding:11px 14px;font-size:14px;font-family:'Inter',sans-serif;box-sizing:border-box;outline:none;">
            </div>

            <div style="margin-bottom:16px;">
                <label style="display:block;font-size:13px;font-weight:500;color:#374151;margin-bottom:6px;">Password</label>
                <input type="password" name="password" required
                       placeholder="••••••••"
                       style="width:100%;border:1px solid #d1d5db;border-radius:10px;padding:11px 14px;font-size:14px;font-family:'Inter',sans-serif;box-sizing:border-box;outline:none;">
            </div>

            <div style="margin-bottom:24px;display:flex;align-items:center;gap:8px;">
                <input type="checkbox" id="remember" name="remember" style="width:15px;height:15px;">
                <label for="remember" style="font-size:13px;color:#6b7280;">Ingat saya</label>
            </div>

            <button type="submit"
                    style="width:100%;background:#b91c1c;color:white;border:none;padding:12px;border-radius:10px;font-size:14px;font-weight:600;cursor:pointer;font-family:'Inter',sans-serif;">
                Masuk
            </button>
        </form>
    </div>
</div>

</body>
</html>