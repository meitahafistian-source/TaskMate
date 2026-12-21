<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - TaskMate</title>
    <style>
        * { box-sizing: border-box; }
        body { margin:0; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; font-family:Arial, sans-serif; background:#f1f5f9; }
        .container { width:100%; max-width:420px; background:white; padding:35px; border-radius:18px; box-shadow:0 10px 30px #00000012; }
        h1 { text-align:center; color:#4f46e5; margin-bottom:8px; }
        .subtitle { text-align:center; color:#64748b; margin-bottom:28px; line-height:1.5; }
        label { display:block; margin:15px 0 8px; color:#334155; }
        input[type="email"], input[type="password"], input[type="text"] { width:100%; padding:13px; border:1px solid #cbd5e1; border-radius:8px; font-size:15px; outline:none; }
        input:focus { border-color:#4f46e5; box-shadow:0 0 0 3px #4f46e51a; }
        .password-wrap { position:relative; }
        .password-wrap input { padding-right:45px; }
        .show-btn { position:absolute; right:10px; top:50%; transform:translateY(-50%); border:0; background:none; color:#4f46e5; cursor:pointer; display:flex; align-items:center; justify-content:center; padding:5px; }
        .show-btn svg { width:22px; height:22px; }
        .submit { width:100%; padding:14px; margin-top:25px; border:0; border-radius:8px; background:#4f46e5; color:white; font-size:16px; font-weight:bold; cursor:pointer; }
        .submit:hover { background:#4338ca; }
        .message { padding:12px; border-radius:8px; margin-bottom:15px; font-size:14px; }
        .error { background:#fee2e2; color:#991b1b; }
        .success { background:#dcfce7; color:#166534; }
        .footer { text-align:center; margin-top:22px; font-size:14px; color:#64748b; }
        a { color:#4f46e5; text-decoration:none; } a:hover { text-decoration:underline; }
        .step { display:inline-block; margin-bottom:12px; font-size:12px; background:#eef2ff; color:#4f46e5; padding:6px 10px; border-radius:999px; font-weight:600; }
    </style>
</head>
<body>
    <div class="container">
        <h1>TaskMate</h1>
        <p class="subtitle">
            <span class="step">Langkah 1 dari 2</span><br>
            Masukkan email dan PIN pemulihan untuk verifikasi akun.
        </p>

        @if(session('status'))
            <div class="message success">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="message error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.verify') }}" method="POST">
            @csrf

            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="username" required>

            <label for="recovery_pin">PIN Pemulihan</label>
            <div class="password-wrap">
                <input type="password" name="recovery_pin" id="recovery_pin" maxlength="6" minlength="6" pattern="[0-9]{6}" inputmode="numeric" placeholder="Masukkan 6 angka PIN" autocomplete="off" required>
                <button type="button" class="show-btn" onclick="togglePassword('recovery_pin', 'eyeIcon1')" aria-label="Tampilkan PIN">
                    <svg id="eyeIcon1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 002.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0112 5c6.4 0 10 7 10 7a15.5 15.5 0 01-3 3.8"/>
                        <path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7a10.8 10.8 0 004.1-.8"/>
                    </svg>
                </button>
            </div>

            <button type="submit" class="submit">Verifikasi PIN</button>
        </form>

        <div class="footer">
            <a href="{{ route('login') }}">← Kembali ke Login</a>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.innerHTML = `<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/>`;
            } else {
                input.type = 'password';
                icon.innerHTML = `<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 002.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0112 5c6.4 0 10 7 10 7a15.5 15.5 0 01-3 3.8"/><path d="M6.6 6.6C3.7 8.5 2 12 2 12s3.6 7 10 7a10.8 10.8 0 004.1-.8"/>`;
            }
        }
    </script>
</body>
</html>